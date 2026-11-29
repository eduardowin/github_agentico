#!/usr/bin/env bash
# =============================================================================
# Preparación inicial de un servidor Hetzner (Ubuntu 24.04) — ejecutar UNA vez.
#
#   scp scripts/setup-server.sh root@IP_DEL_SERVIDOR:/root/
#   ssh root@IP_DEL_SERVIDOR "bash /root/setup-server.sh deploy"
#
# Qué hace:
#   1. Actualiza el sistema y activa actualizaciones de seguridad automáticas.
#   2. Crea el usuario de despliegue (por defecto "deploy") con tu clave SSH.
#   3. Endurece SSH: sin contraseña y sin login de root.
#   4. Firewall (ufw): solo 22, 80 y 443. Fail2ban contra fuerza bruta.
#   5. Instala Docker + Docker Compose y crea /opt/app.
#
# IMPORTANTE: antes de ejecutarlo, añade tu clave SSH al crear el servidor
# en Hetzner Cloud, porque este script desactiva el acceso por contraseña.
# =============================================================================
set -euo pipefail

DEPLOY_USER="${1:-deploy}"
APP_DIR="/opt/app"

if [ "$(id -u)" -ne 0 ]; then
  echo "Ejecuta este script como root." >&2
  exit 1
fi

if [ ! -s /root/.ssh/authorized_keys ]; then
  echo "No hay claves en /root/.ssh/authorized_keys. Añade tu clave SSH antes de continuar." >&2
  exit 1
fi

echo "==> Actualizando el sistema"
export DEBIAN_FRONTEND=noninteractive
apt-get update -y
apt-get upgrade -y
apt-get install -y ca-certificates curl git ufw fail2ban unattended-upgrades
dpkg-reconfigure -f noninteractive unattended-upgrades

echo "==> Creando usuario ${DEPLOY_USER}"
if ! id "$DEPLOY_USER" >/dev/null 2>&1; then
  adduser --disabled-password --gecos "" "$DEPLOY_USER"
fi
mkdir -p "/home/${DEPLOY_USER}/.ssh"
cp /root/.ssh/authorized_keys "/home/${DEPLOY_USER}/.ssh/authorized_keys"
chown -R "${DEPLOY_USER}:${DEPLOY_USER}" "/home/${DEPLOY_USER}/.ssh"
chmod 700 "/home/${DEPLOY_USER}/.ssh"
chmod 600 "/home/${DEPLOY_USER}/.ssh/authorized_keys"

echo "==> Instalando Docker"
if ! command -v docker >/dev/null 2>&1; then
  curl -fsSL https://get.docker.com | sh
fi
usermod -aG docker "$DEPLOY_USER"
systemctl enable --now docker

echo "==> Endureciendo SSH"
cat > /etc/ssh/sshd_config.d/99-hardening.conf <<'EOF'
PasswordAuthentication no
KbdInteractiveAuthentication no
PermitRootLogin no
EOF
systemctl reload ssh || systemctl reload sshd

echo "==> Configurando firewall"
ufw default deny incoming
ufw default allow outgoing
ufw allow OpenSSH
ufw allow 80/tcp
ufw allow 443/tcp
ufw allow 443/udp
ufw --force enable
systemctl enable --now fail2ban

echo "==> Preparando ${APP_DIR}"
mkdir -p "$APP_DIR"
chown "${DEPLOY_USER}:${DEPLOY_USER}" "$APP_DIR"

echo
echo "Servidor listo. A partir de ahora entra con:  ssh ${DEPLOY_USER}@$(hostname -I | awk '{print $1}')"
echo "(El acceso como root por SSH queda desactivado.)"
