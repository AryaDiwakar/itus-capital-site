#!/usr/bin/env bash
set -euo pipefail

# ─────────────────────────────────────────────────────
# ITUS Capital – WordPress Site Setup
# ─────────────────────────────────────────────────────
RED='\033[0;31m'; GREEN='\033[0;32m'; CYAN='\033[0;36m'; NC='\033[0m'
info()  { echo -e "${CYAN}[INFO]${NC}  $*"; }
ok()    { echo -e "${GREEN}[OK]${NC}    $*"; }
err()   { echo -e "${RED}[ERROR]${NC} $*" >&2; }

echo ""
echo "  ╔══════════════════════════════════════════════╗"
echo "  ║      ITUS Capital – Site Setup Wizard        ║"
echo "  ╚══════════════════════════════════════════════╝"
echo ""

# ── Prerequisites ────────────────────────────────────
for cmd in php mysql mysqldump; do
    if ! command -v "$cmd" &>/dev/null; then
        err "'$cmd' is required but not installed."
        err "Install PHP + MySQL first, then re-run this script."
        echo "  macOS: brew install php mysql"
        echo "  Ubuntu: sudo apt install php mysql-server"
        exit 1
    fi
done
ok "PHP, MySQL found"

# ── Database credentials ─────────────────────────────
DB_NAME="${DB_NAME:-itus_capital}"
DB_USER="${DB_USER:-root}"
DB_PASS="${DB_PASS:-}"

# ── Site URL (default localhost:8080) ────────────────
SITE_URL="${SITE_URL:-http://localhost:8080}"

# ── Check MySQL connectivity ─────────────────────────
info "Checking MySQL connection..."
MYSQL_ARGS=(-u "$DB_USER")
[ -n "$DB_PASS" ] && MYSQL_ARGS+=(-p"$DB_PASS")

if ! mysql "${MYSQL_ARGS[@]}" -e "SELECT 1" &>/dev/null; then
    err "Cannot connect to MySQL with user '$DB_USER'."
    info "Make sure MySQL is running. Try: brew services start mysql"
    exit 1
fi
ok "MySQL connected"

# ── Create database ───────────────────────────────────
info "Creating database '${DB_NAME}' if it doesn't exist..."
mysql "${MYSQL_ARGS[@]}" -e "CREATE DATABASE IF NOT EXISTS \`${DB_NAME}\` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;" 2>/dev/null || true
ok "Database ready"

# ── Import SQL ────────────────────────────────────────
SQL_SRC="$(dirname "$0")/itus_capital.sql"
if [ ! -f "$SQL_SRC" ]; then
    err "itus_capital.sql not found alongside this script."
    exit 1
fi

info "Importing database (this may take a moment)..."
# Replace localhost URL with the actual site URL
sed "s|http://localhost:8080|${SITE_URL}|g" "$SQL_SRC" | mysql "${MYSQL_ARGS[@]}" "$DB_NAME"
ok "Database imported"

# ── Configure wp-config.php ──────────────────────────
WP_DIR="$(dirname "$0")/wordpress"
WP_CONFIG="$WP_DIR/wp-config.php"

if [ ! -f "$WP_CONFIG" ]; then
    err "wp-config.php not found at $WP_CONFIG"
    exit 1
fi

info "Updating wp-config.php with your database settings..."
sed -i '' \
    -e "s|define( 'DB_NAME', '.*' )|define( 'DB_NAME', '${DB_NAME}' )|" \
    -e "s|define( 'DB_USER', '.*' )|define( 'DB_USER', '${DB_USER}' )|" \
    -e "s|define( 'DB_PASSWORD', '.*' )|define( 'DB_PASSWORD', '${DB_PASS}' )|" \
    "$WP_CONFIG" 2>/dev/null || \
sed -i \
    -e "s|define( 'DB_NAME', '.*' )|define( 'DB_NAME', '${DB_NAME}' )|" \
    -e "s|define( 'DB_USER', '.*' )|define( 'DB_USER', '${DB_USER}' )|" \
    -e "s|define( 'DB_PASSWORD', '.*' )|define( 'DB_PASSWORD', '${DB_PASS}' )|" \
    "$WP_CONFIG"
ok "wp-config.php configured"

# ── Start PHP dev server ─────────────────────────────
echo ""
info "Starting PHP development server at ${SITE_URL}..."
echo ""
echo "  Press Ctrl+C to stop the server when done."
echo ""

cd "$WP_DIR"
php -S 0.0.0.0:8080 &
PHP_PID=$!
echo "  PHP server PID: $PHP_PID"
echo ""

# ── Done ─────────────────────────────────────────────
echo "  ╔══════════════════════════════════════════════╗"
echo "  ║              ✅  All set!                    ║"
echo "  ║                                              ║"
echo "  ║  Open:  ${SITE_URL}         ║"
echo "  ║  Admin: ${SITE_URL}/wp-admin        ║"
echo "  ║                                              ║"
echo "  ╚══════════════════════════════════════════════╝"
echo ""

wait $PHP_PID
