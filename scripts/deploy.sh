#!/usr/bin/env bash
# =============================================================================
# Despliegue / actualización en el servidor. Se ejecuta EN el servidor,
# dentro de /opt/app (lo lanza también el workflow de GitHub Actions).
#
#   cd /opt/app && bash scripts/deploy.sh
# =============================================================================
set -euo pipefail

cd "$(dirname "$0")/.."
COMPOSE="docker compose -f docker-compose.prod.yml"

if [ ! -f .env ]; then
  echo "Falta el archivo .env. Cópialo desde .env.example y rellénalo." >&2
  exit 1
fi

echo "==> Copia de seguridad de la base de datos antes de desplegar"
if $COMPOSE ps --status running db | grep -q db; then
  bash scripts/backup-db.sh
fi

echo "==> Descargando la última versión"
git pull --ff-only

echo "==> Construyendo y arrancando contenedores"
$COMPOSE up -d --build --remove-orphans

echo "==> Comprobando estado"
for i in $(seq 1 20); do
  if $COMPOSE exec -T app php -r 'exit(@file_get_contents("http://localhost/health") === false ? 1 : 0);'; then
    echo "La aplicación responde correctamente."
    docker image prune -f >/dev/null
    exit 0
  fi
  sleep 3
done

echo "La aplicación no responde en /health. Revisa: $COMPOSE logs app" >&2
exit 1
