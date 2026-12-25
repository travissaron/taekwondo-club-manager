#!/usr/bin/env bash
# Judo Club Manager (Whitelabel) — Safe Updater
# Backs up SQLite database, pulls latest changes (or applies a release zip),
# preserves portal/data/, .env, uploads, and videos, and verifies PHP syntax.
set -euo pipefail

ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
cd "$ROOT_DIR"

OLD_VER="unknown"
if [[ -f "$ROOT_DIR/VERSION" ]]; then
  OLD_VER="$(cat "$ROOT_DIR/VERSION" | tr -d '[:space:]')"
fi

echo "🥋 Judo Club Manager Updater (current version: v$OLD_VER)"

# 1. Backup SQLite database if it exists
DB_FILE="$ROOT_DIR/portal/data/judo.sqlite"
BACKUP_DIR="$ROOT_DIR/backups"
mkdir -p "$BACKUP_DIR"

if [[ -f "$DB_FILE" ]]; then
  STAMP="$(date +%Y%m%d-%H%M%S)"
  BACKUP_FILE="$BACKUP_DIR/pre-update-$STAMP.sqlite"
  if command -v sqlite3 >/dev/null 2>&1; then
    sqlite3 "$DB_FILE" ".backup '$BACKUP_FILE'"
  else
    cp "$DB_FILE" "$BACKUP_FILE"
  fi
  echo "✅ Database backed up to: backups/pre-update-$STAMP.sqlite"
else
  echo "ℹ️  No existing database found at portal/data/judo.sqlite (skipping backup)."
fi

# 2. Update via Git or Release ZIP argument
if [[ "${1:-}" != "" && -f "${1:-}" ]]; then
  ZIP_PATH="$1"
  echo "📦 Applying release archive: $ZIP_PATH"
  TMP_DIR="$(mktemp -d)"
  trap 'rm -rf "$TMP_DIR"' EXIT
  unzip -q "$ZIP_PATH" -d "$TMP_DIR"
  SRC_DIR="$TMP_DIR"
  # Handle single top-level folder inside zip
  SUBDIRS=("$TMP_DIR"/*)
  if [[ ${#SUBDIRS[@]} -eq 1 && -d "${SUBDIRS[0]}" ]]; then
    SRC_DIR="${SUBDIRS[0]}"
  fi
  rsync -av \
    --exclude='portal/data/' \
    --exclude='portal/.env' \
    --exclude='.env' \
    --exclude='portal/assets/img/uploads/' \
    --exclude='portal/assets/uploads/' \
    --exclude='portal/videos/' \
    --exclude='portal/posters/' \
    --exclude='backups/' \
    --exclude='.git/' \
    "$SRC_DIR"/ "$ROOT_DIR"/
elif [[ -d "$ROOT_DIR/.git" ]]; then
  echo "🔄 Pulling latest changes from git remote..."
  git pull --ff-only
else
  echo "❌ Not a git repository and no .zip release file provided."
  echo "Usage: ./update.sh [path/to/release.zip]"
  exit 1
fi

# 3. Verify PHP syntax across all PHP files
echo "🔍 Verifying PHP syntax..."
find "$ROOT_DIR" -name "*.php" -not -path "*/backups/*" -print0 | xargs -0 -n1 php -l >/dev/null
echo "✅ All PHP files passed syntax check."

# 4. Trigger database migrations on next request (or via CLI)
NEW_VER="unknown"
if [[ -f "$ROOT_DIR/VERSION" ]]; then
  NEW_VER="$(cat "$ROOT_DIR/VERSION" | tr -d '[:space:]')"
fi

echo ""
echo "🎉 Update complete: v$OLD_VER -> v$NEW_VER"
echo "Database migrations run automatically on the next page load."
