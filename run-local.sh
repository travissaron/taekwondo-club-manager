#!/usr/bin/env bash
# Quick local preview for Taekwondo Club Manager (Whitelabel)
cd "$(dirname "$BASH_SOURCE")"
PORT="${1:-8080}"

echo "🥋 Starting Taekwondo Club Manager on http://localhost:$PORT ..."
echo "Press Ctrl+C to stop the server."
echo ""

# Open default browser after 1 second
(sleep 1 && open "http://localhost:$PORT") &

# Start PHP built-in web server
php -S "localhost:$PORT"
