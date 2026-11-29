# Orbita — Landing + Login + Home (PHP 8.3 + PostgreSQL)

Plantilla base para lanzar un producto web: página de presentación pública,
acceso de usuarios y área privada. Sin frameworks: PHP puro, PDO y PostgreSQL.
Todo corre en Docker, igual en local que en el servidor de Hetzner.

## Estructura

```
├── public/              ← único directorio expuesto a Internet
│   ├── index.php        ← front controller (rutas)
│   ├── .htaccess
│   └── assets/          ← css, js, img
├── src/                 ← lógica PHP: Auth, Database, Csrf, helpers
├── views/               ← plantillas: landing, login, home, 404, layouts
├── bin/create-user.php  ← alta de usuarios por consola
├── database/
│   ├── init/            ← esquema (se aplica al crear la BD)
│   └── dev/             ← datos de prueba (solo local)
├── docker/php/          ← php.ini de la app
├── scripts/             ← setup-server, deploy, backup-db
├── Dockerfile
├── docker-compose.yml        ← local
├── docker-compose.prod.yml   ← producción (con Caddy + HTTPS)
└── Caddyfile
```

## Rutas

| Método | Ruta      | Descripción                              |
|--------|-----------|------------------------------------------|
| GET    | `/`       | Landing pública                          |
| GET    | `/login`  | Formulario de acceso                     |
| POST   | `/login`  | Procesa el acceso                        |
| GET    | `/home`   | Página privada (requiere sesión)         |
| POST   | `/logout` | Cierra sesión                            |
| GET    | `/health` | Estado de la app y la BD (monitorización)|

## Seguridad incluida

- Contraseñas con `password_hash` (bcrypt) y re-hash automático.
- Token CSRF en todos los formularios POST.
- Sesión con cookies `HttpOnly`, `SameSite=Lax` y `Secure` en producción; regeneración de ID al entrar.
- Límite de intentos: 5 fallos por email+IP o 20 por IP en 15 minutos.
- Consultas preparadas (PDO) y escapado de salida en las vistas.
- En producción la BD no se expone a Internet y Caddy añade cabeceras de seguridad y HTTPS.

---

## 1. Desarrollo local

Requisitos: Docker Desktop.

```bash
cp .env.example .env          # y cambia DB_PASSWORD
docker compose up -d --build
```

| Servicio | URL / acceso |
|---|---|
| App | http://localhost:8080 |
| Adminer (gestor de BD) | http://localhost:8082 · servidor `db` |
| PostgreSQL desde tu PC | `localhost:5433` |

Usuario de prueba: **demo@orbita.local / demo1234**

Los puertos se cambian en `.env` con `APP_PORT`, `ADMINER_PORT` y `DB_HOST_PORT`.

Comandos útiles:

```bash
docker compose logs -f app                                   # ver logs
docker compose exec app php bin/create-user.php "Nombre" email@x.com "contraseña"
docker compose down                                          # parar
docker compose down -v                                       # parar y BORRAR la BD (se recrea al arrancar)
```

> El esquema de `database/init/` solo se aplica cuando el volumen de la BD está vacío.
> Si cambias el esquema en local, haz `docker compose down -v` o aplica el SQL a mano.

---

## 2. Despliegue en Hetzner

### 2.1 Crear el servidor
1. En [Hetzner Cloud](https://console.hetzner.cloud) crea un servidor:
   - Imagen **Ubuntu 24.04**, ubicación en la UE (Falkenstein, Núremberg o Helsinki).
   - Tipo: un **CX22** (2 vCPU, 4 GB) sobra para empezar.
   - **Añade tu clave SSH** (obligatorio: el script desactiva el acceso por contraseña).
2. En tu proveedor de dominio, crea un registro **A** apuntando `midominio.com` a la IP del servidor.

### 2.2 Preparar el servidor (una sola vez)
```bash
scp scripts/setup-server.sh root@IP_SERVIDOR:/root/
ssh root@IP_SERVIDOR "bash /root/setup-server.sh deploy"
```
Instala Docker, crea el usuario `deploy`, activa el firewall (22/80/443), fail2ban
y las actualizaciones de seguridad automáticas.

### 2.3 Subir el proyecto
Sube este proyecto a un repositorio de GitHub (privado) y en el servidor:

```bash
ssh deploy@IP_SERVIDOR
git clone git@github.com:TU_USUARIO/TU_REPO.git /opt/app
# (repositorio privado: añade antes una "Deploy key" de solo lectura en GitHub)

cd /opt/app
cp .env.example .env
nano .env        # DB_PASSWORD fuerte, DOMAIN, ACME_EMAIL, APP_URL=https://midominio.com
bash scripts/deploy.sh
```

Caddy obtiene el certificado HTTPS automáticamente. Crea tu primer usuario:

```bash
docker compose -f docker-compose.prod.yml exec app php bin/create-user.php "Tu Nombre" tu@email.com "contraseña-segura"
```

### 2.4 Copias de seguridad diarias
```bash
crontab -e
# añade:
0 3 * * * cd /opt/app && bash scripts/backup-db.sh >> backups/backup.log 2>&1
```
Recomendado además: activar los **Backups** de Hetzner en el panel (+20 % del precio del servidor)
o copiar `backups/` a un almacenamiento externo.

### 2.5 Actualizar la aplicación
Opción A, en el servidor: `cd /opt/app && bash scripts/deploy.sh`
(hace una copia de la BD, `git pull`, reconstruye y comprueba `/health`).

Opción B, desde GitHub → **Actions → Desplegar en Hetzner → Run workflow**. Antes configura en
*Settings → Secrets and variables → Actions*:

| Tipo | Nombre | Valor |
|---|---|---|
| Variable | `SSH_HOST` | IP del servidor |
| Variable | `SSH_USER` | `deploy` |
| Secret | `SSH_PRIVATE_KEY` | clave privada creada solo para desplegar (su pública en `~/.ssh/authorized_keys` del usuario deploy) |
| Secret | `SSH_KNOWN_HOSTS` | salida de `ssh-keyscan -t ed25519 IP_SERVIDOR` |

---

## Siguientes pasos sugeridos
- Registro de usuarios y recuperación de contraseña (requiere un servicio SMTP: Brevo, Resend, Mailgun…).
- Sustituir los datos de ejemplo de `views/home.php` por los módulos reales del negocio.
- Migraciones de BD versionadas (por ejemplo, numerar nuevos `.sql` y aplicarlos en `deploy.sh`).
- Archivos subidos por usuarios → almacenamiento de objetos (Cloudflare R2 / Hetzner Object Storage).
