#!/usr/bin/env bash
# build-release.sh — Generates a clean Taekwondo Club Manager (Whitelabel) release zip
# excluding sensitive files, local databases, .env files, dev seeders, backups, and user uploads.
set -euo pipefail

ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
cd "$ROOT_DIR"

VER="dev"
if [[ -f "$ROOT_DIR/VERSION" ]]; then
  VER="$(tr -d '[:space:]' < "$ROOT_DIR/VERSION")"
fi

OUT_DIR="$ROOT_DIR/dist"
mkdir -p "$OUT_DIR"
OUT_ZIP="$OUT_DIR/taekwondo-club-manager-v${VER}.zip"
rm -f "$OUT_ZIP"

echo "🔍 Checking PHP syntax..."
find "$ROOT_DIR/portal" -name "*.php" -print0 | xargs -0 -n1 php -l >/dev/null

echo "📦 Building clean release archive: $OUT_ZIP"
TMP_STAGE="$(mktemp -d)"
trap 'rm -rf "$TMP_STAGE"' EXIT

STAGE_SUB="$TMP_STAGE/taekwondo-club-manager-v${VER}"
mkdir -p "$STAGE_SUB"

rsync -a \
  --exclude='.git/' \
  --exclude='.DS_Store' \
  --exclude='.ftp-env' \
  --exclude='.env' \
  --exclude='portal/.env' \
  --exclude='portal/data/' \
  --exclude='portal/assets/img/uploads/*' \
  --exclude='portal/assets/uploads/' \
  --exclude='portal/videos/' \
  --exclude='portal/posters/' \
  --exclude='backups/' \
  --exclude='seed-dev.php' \
  --exclude='*.bak.json' \
  --exclude='security/' \
  --exclude='audit/' \
  --exclude='dist/' \
  "$ROOT_DIR"/ "$STAGE_SUB"/

mkdir -p "$STAGE_SUB/portal/data" "$STAGE_SUB/portal/assets/img/uploads"
cp "$ROOT_DIR/portal/assets/img/uploads/.htaccess" "$STAGE_SUB/portal/assets/img/uploads/.htaccess" 2>/dev/null || true

(cd "$TMP_STAGE" && zip -rq "$OUT_ZIP" "taekwondo-club-manager-v${VER}")
echo "✅ Release archive created: dist/taekwondo-club-manager-v${VER}.zip"
