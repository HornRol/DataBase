set -euo pipefail

cd "$(dirname "$0")/.."

set -a
[ -f .env ] && source .env
set +a

BACKUP_DIR="${BACKUP_DIR:-./backups}"
DB="${MYSQL_DATABASE:-university}"
VERIFY_DB="${DB}_verify"
ARCHIVE="${1:-}"

if [ -z "$ARCHIVE" ]; then
    ARCHIVE="$(ls -1t "${BACKUP_DIR}/${DB}_"*.sql.gz 2>/dev/null | head -n 1 || true)"
fi

if [ -z "$ARCHIVE" ] || [ ! -f "$ARCHIVE" ]; then
    echo "ERROR: backup archive not found" >&2
    exit 1
fi

gzip -t "$ARCHIVE"

run_sql() {
    local sql="$1"

    docker compose exec -T primary sh -c \
        'MYSQL_PWD="$MYSQL_ROOT_PASSWORD" mysql -uroot -N -B -e "$1"' \
        _ "$sql" </dev/null
}

cleanup() {
    run_sql "DROP DATABASE IF EXISTS \`${VERIFY_DB}\`;"
}

# Створення тимчасової бази даних
run_sql "CREATE DATABASE \`${VERIFY_DB}\`;"
trap cleanup EXIT

# Відновлення резервної копії
gunzip -c "$ARCHIVE" | docker compose exec -T primary sh -c \
    'MYSQL_PWD="$MYSQL_ROOT_PASSWORD" mysql -uroot "$1"' \
    _ "$VERIFY_DB"

# Отримання списку таблиць основної бази
TABLES="$(run_sql "SELECT table_name
    FROM information_schema.tables
    WHERE table_schema='${DB}'
    AND table_type='BASE TABLE'
    ORDER BY table_name;")"

if [ -z "$TABLES" ]; then
    echo "ERROR: tables not found" >&2
    exit 1
fi

MISMATCH=0

printf "%-20s %10s %10s %s\n" TABLE ORIGINAL RESTORED RESULT

while IFS= read -r tbl; do
    [ -z "$tbl" ] && continue

    ORIG_CNT="$(run_sql "SELECT COUNT(*) FROM \`${DB}\`.\`${tbl}\`;")"

    if VERIFY_CNT="$(run_sql "SELECT COUNT(*) FROM \`${VERIFY_DB}\`.\`${tbl}\`;" 2>/dev/null)"; then

        if [ "$ORIG_CNT" = "$VERIFY_CNT" ]; then
            RESULT="OK"
        else
            RESULT="MISMATCH"
            MISMATCH=1
        fi

    else
        VERIFY_CNT="MISSING"
        RESULT="MISMATCH"
        MISMATCH=1
    fi

    printf "%-20s %10s %10s %s\n" \
        "$tbl" "$ORIG_CNT" "$VERIFY_CNT" "$RESULT"

done <<< "$TABLES"

# Видалення тимчасової бази
cleanup
trap - EXIT

# Перевірка результатів
if [ "$MISMATCH" -ne 0 ]; then
    echo "Виявлено розбіжності."
    exit 1
fi

echo "Копія придатна до відновлення."