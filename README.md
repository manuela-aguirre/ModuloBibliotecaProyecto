# Manual de usuario — Biblioteca COTECNOVA (ERP Universitario)

Sistema web para la gestión integral de la **Biblioteca COTECNOVA**. Permite a estudiantes y usuarios consultar el catálogo público, reservar ejemplares, unirse a listas de espera y revisar sus préstamos; y al personal bibliotecario administrar libros, ejemplares físicos, ubicaciones, préstamos, devoluciones, multas, inventario (kardex), adquisiciones, importaciones masivas, reportes y auditoría.

Está desarrollado con **Laravel**, **Blade**, **Tailwind CSS** y **MySQL**, y se ejecuta mediante **Docker** con **Laravel Sail**.

---

## Tabla de contenido

1. [Requisitos](#requisitos)
2. [Instalación y puesta en marcha](#instalación-y-puesta-en-marcha)
3. [Configuración de correo electrónico (Gmail SMTP)](#configuración-de-correo-electrónico-gmail-smtp)
4. [Acceso y cuentas de demostración](#acceso-y-cuentas-de-demostración)
5. [Roles y permisos](#roles-y-permisos)
6. [Guía de uso para usuarios (Estudiantes)](#guía-de-uso-para-usuarios-estudiantes)
7. [Guía de uso para personal bibliotecario (Administradores)](#guía-de-uso-para-personal-bibliotecario-administradores)
8. [Reglas de negocio: préstamos, reservas y multas](#reglas-de-negocio-préstamos-reservas-y-multas)
9. [Variables de configuración de la biblioteca](#variables-de-configuración-de-la-biblioteca)
10. [Comandos habituales](#comandos-habituales)
11. [Prueba de carga (k6)](#prueba-de-carga-k6)
12. [Solución de problemas](#solución-de-problemas)
13. [Tecnologías utilizadas](#tecnologías-utilizadas)

---

## Requisitos

- **Docker Desktop** o **Docker Engine** con **Docker Compose**.
- **Git**.
- En **Windows**, se recomienda usar **WSL2** (Ubuntu) y trabajar dentro del sistema de archivos de Linux.
- *(Opcional)* **PHP 8.3+** y **Composer** instalados localmente (si no los tienes, puedes instalar dependencias usando el contenedor de Composer incluido en el paso de instalación).

---

## Instalación y puesta en marcha

### 1. Clonar el repositorio

```bash
git clone https://github.com/manuela-aguirre/ModuloBibliotecaProyecto.git
cd ModuloBibliotecaProyecto
```

### 2. Crear y configurar el archivo `.env`

```bash
cp .env.example .env
```

Verifica en `.env` la configuración principal de la aplicación y la base de datos MySQL de Docker:

```dotenv
APP_NAME="Biblioteca COTECNOVA"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost
APP_LOCALE=es
APP_PORT=80

DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=cotecnova
DB_USERNAME=sail
DB_PASSWORD=password
```

### 3. Instalar dependencias de PHP

Si tienes PHP y Composer en tu equipo:

```bash
composer install
```

O usando Docker sin necesidad de instalar PHP ni Composer localmente:

```bash
docker run --rm \
  -u "$(id -u):$(id -g)" \
  -v "$(pwd):/var/www/html" \
  -w /var/www/html \
  laravelsail/php83-composer:latest \
  composer install --ignore-platform-reqs
```

### 4. Levantar contenedores, generar clave y migrar la base de datos

```bash
./vendor/bin/sail up -d
./vendor/bin/sail artisan key:generate
./vendor/bin/sail artisan migrate:fresh --seed
```

> **Importante:** `migrate:fresh --seed` borra todas las tablas existentes, las vuelve a crear y carga los datos y cuentas de demostración. Úsalo únicamente en instalaciones nuevas o cuando quieras reiniciar el entorno de pruebas.

### 5. Instalar y compilar los recursos del frontend

```bash
./vendor/bin/sail npm install
./vendor/bin/sail npm run build
```

### 6. Acceder al sistema

- **Aplicación web:** <http://localhost>
- **phpMyAdmin:** <http://localhost:8080> (inicia sesión con `DB_USERNAME` y `DB_PASSWORD`, por defecto `sail` / `password`).

#### Si algún puerto está ocupado
Si el puerto `80` ya está en uso, cambia `APP_PORT=8081` y `APP_URL=http://localhost:8081` en `.env`. Si `3306` o `8080` están ocupados, ajusta `FORWARD_DB_PORT` o el puerto de `phpmyadmin` en `compose.yaml`. Luego recrea los contenedores:

```bash
./vendor/bin/sail down
./vendor/bin/sail up -d
```

---

## Configuración de correo electrónico (Gmail SMTP)

El sistema utiliza correo electrónico para el envío de enlaces de **recuperación de contraseña** (`/forgot-password`) y verificación de cuenta.

En `.env`, configura tus credenciales de Gmail usando una **Contraseña de aplicación**:

```dotenv
MAIL_MAILER=smtp
MAIL_SCHEME=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=tu_correo@gmail.com
MAIL_PASSWORD=tu_contraseña_de_aplicacion
MAIL_FROM_ADDRESS="tu_correo@gmail.com"
MAIL_FROM_NAME="Biblioteca COTECNOVA"
```

### Cómo generar la Contraseña de aplicación en Gmail
1. Ingresa a tu cuenta de Google → **Seguridad**.
2. Activa la **Verificación en 2 pasos** (requisito obligatorio de Google).
3. En el buscador de la cuenta escribe **Contraseñas de aplicaciones**.
4. Crea una nueva clave (por ejemplo, con nombre `COTECNOVA`) y copia los 16 caracteres sin espacios en `MAIL_PASSWORD`.
5. Limpia la caché de configuración de Laravel:

```bash
./vendor/bin/sail artisan config:clear
```

> **Modo solo local (sin SMTP real):** Si prefieres no enviar correos reales durante pruebas, cambia `MAIL_MAILER=log` en `.env`. Los mensajes y enlaces generados quedarán guardados al final de `storage/logs/laravel.log`.

---

## Acceso y cuentas de demostración

Tras ejecutar `migrate:fresh --seed`, puedes iniciar sesión en `/login` con las siguientes cuentas de prueba:

| Tipo de cuenta | Correo | Contraseña |
| --- | --- | --- |
| Personal bibliotecario (Administrador) | `test@example.com` | `password` |
| Usuario (Estudiante) | `estudiante@example.com` | `password` |
| Usuario de prueba para reservas | `rosa.reservas@example.com` | `password` |

> Estas cuentas son únicamente para demostración local. Cambia sus contraseñas antes de usar el sistema con datos reales.

---

## Roles y permisos

| Rol | Alcance y funciones principales |
| --- | --- |
| **Visitante (sin sesión)** | Puede ver la página de inicio (`/`), consultar el catálogo público (`/catalogo`), ver la ficha de cada libro (`/catalogo/{libro}`) y leer la política de tratamiento de datos (`/politica-datos`). |
| **Usuario (Estudiante)** | Además de consultar el catálogo, puede solicitar reservas, anotarse en listas de espera, consultar **Mis reservas** (`/mis-reservas`), consultar **Mis préstamos** (`/mis-prestamos`) y editar su perfil (`/profile`). |
| **Administrador / Bibliotecario** | Acceso completo al panel (`/dashboard`) y a todos los módulos operativos: libros, ejemplares, ubicaciones, préstamos, devoluciones, multas, reservas, usuarios, inventario/kardex, adquisiciones, proveedores, importación masiva, reportes y auditoría. |

- Los administradores pueden cambiar el rol y el **límite de préstamos** (entre 1 y 10 ejemplares; por defecto 3) desde **Usuarios** (`/usuarios`).
- Por seguridad, un administrador no puede quitarse a sí mismo el rol administrativo.

---

## Guía de uso para usuarios (Estudiantes)

### 1. Registro e inicio de sesión
- **Crear cuenta (`/register`):** Completa tu nombre, tipo y número de identificación (`CC` o `TI`), teléfono (opcional), carrera o programa, semestre, correo electrónico y contraseña. Debes aceptar la autorización de tratamiento de datos (Ley 1581 de 2012).
- **Iniciar sesión (`/login`):** Ingresa tu correo y contraseña. Puedes marcar *Recordarme* para mantener la sesión activa.
- **Recuperar contraseña (`/forgot-password`):**
  1. Haz clic en *¿Olvidaste tu contraseña?* desde `/login`.
  2. Ingresa tu correo y presiona **Enviar enlace de recuperación**.
  3. Abre el enlace recibido en tu correo (`/reset-password/{token}`), escribe y confirma tu nueva contraseña.
  4. El sistema te redirigirá al login mostrando el mensaje **"Se ha reestablecido la contraseña"**.

### 2. Consultar el catálogo (`/catalogo`)
- Busca libros por título, autor, ISBN, editorial o categoría.
- Haz clic en un libro para ver su ficha detallada (`/catalogo/{libro}`) y la disponibilidad de sus ejemplares físicos.

### 3. Reservar un libro o entrar a lista de espera
- Si el libro tiene ejemplares disponibles, presiona **Reservar** para apartar un ejemplar.
- Si todos los ejemplares están prestados, puedes unirte a la **Lista de espera**. Cuando un ejemplar sea devuelto, se asignará por orden de llegada.
- En **Mis reservas** (`/mis-reservas`) puedes revisar el estado de tus reservas activas, consultar asignaciones de lista de espera o cancelar una reserva si ya no la necesitas.

### 4. Consultar préstamos y perfil
- En **Mis préstamos** (`/mis-prestamos`) puedes ver tus préstamos activos, fechas límite de devolución, historial y multas asociadas.
- En **Perfil** (`/profile`) puedes actualizar tus datos personales, cambiar tu contraseña o eliminar tu cuenta.

---

## Guía de uso para personal bibliotecario (Administradores)

> Para acceder a las vistas administrativas es necesario iniciar sesión con una cuenta de rol **Administrador** y correo verificado.

### 1. Panel principal (`/dashboard`)
Muestra indicadores generales del estado de la biblioteca: catálogo, disponibilidad de inventario, préstamos activos y movimientos recientes.

### 2. Libros, ejemplares y ubicaciones
- **Libros (`/libros`):** Crea, edita o elimina fichas bibliográficas (título, autor, editorial, ISBN, categoría/género, colección, etc.).
- **Ejemplares (`/libros/{libro}/ejemplares`):** Administra las copias físicas de cada libro, su código de barras, estado y ubicación física.
- **Historial del ejemplar (`/ejemplares/{ejemplar}/historial`):** Consulta la trazabilidad completa de préstamos y movimientos de una copia específica.
- **Ubicaciones (`/ubicaciones`):** Crea y administra estantes, salas o secciones donde se almacenan los ejemplares.

### 3. Préstamos y devoluciones (`/prestamos`)
- **Registrar préstamo (`/prestamos/nuevo`):** Selecciona el usuario y el ejemplar disponible para generar el préstamo.
- **Registrar devolución:** Marca el préstamo como devuelto; si hubo retraso, el sistema calcula automáticamente la multa correspondiente.
- **Gestión de multas:** Desde el listado de préstamos puedes registrar el **pago de una multa** o **condonarla** según criterio administrativo.

### 4. Reservas (`/reservas`)
- Visualiza todas las reservas realizadas por los usuarios.
- Registra observaciones sobre una reserva.
- **Entregar reserva:** Convierte una reserva activa en un préstamo formal cuando el usuario se presenta a retirar el libro.

### 5. Usuarios (`/usuarios`)
- Busca usuarios registrados y revisa su estado de verificación.
- Cambia el rol (Usuario / Administrador) y ajusta el límite máximo de préstamos por usuario (1 a 10).
- Consulta el **historial general de préstamos por usuario** (`/usuarios/historial`).

### 6. Inventario y Kardex
- **Kardex (`/inventario/kardex`):** Consulta las entradas, salidas y saldos históricos de los ejemplares.
- **Ajustes de inventario (`/inventario/ajustes`):** Registra altas, bajas o correcciones manuales de inventario con su respectiva justificación.

### 7. Adquisiciones y Proveedores
- **Proveedores (`/proveedores`):** Administra el directorio de proveedores (crear, editar, eliminar).
- **Solicitudes de adquisición (`/adquisiciones`):** Registra solicitudes de compra, actualiza su estado (aprobada, rechazada, recibida) y da ingreso a los nuevos ejemplares al recibir una solicitud aprobada.

### 8. Importación masiva de catálogo (`/importaciones/catalogo`)
Permite cargar múltiples libros y ejemplares en lote mediante archivos **CSV**, **XLSX** o **PDF digital**:
- Descarga las plantillas oficiales directamente desde la pantalla (`plantilla.csv`, `plantilla.xlsx`, `plantilla.pdf`).
- Los archivos PDF escaneados (imagen sin texto seleccionable) no se procesan.
- Los códigos de barras duplicados se omiten automáticamente y se reportan al finalizar la importación.

### 9. Reportes y Auditoría
- **Reportes (`/reportes`):** Consulta y descarga informes de **Préstamos**, **Inventario** y **Reservas** en formato **CSV**, **PDF** o **Excel**.
- **Auditoría (`/auditoria`):** Revisa el registro detallado de acciones realizadas en el sistema (con soporte para exportar en PDF desde `/auditoria/pdf`).

---

## Reglas de negocio: préstamos, reservas y multas

- **Duración de préstamo:** 8 días de servicio por defecto.
- **Plazo para retirar una reserva:** 3 días por defecto (2 días si la reserva se asignó desde la lista de espera).
- **Cálculo de multas:**
  - Excluye **domingos**, **festivos nacionales de Colombia** y **días locales de cierre** configurados.
  - Colección **General**: 1 % del SMDLV por día de servicio de retraso.
  - Colección **Reserva** y **Otras colecciones**: 2 % del SMDLV por día de servicio de retraso.
- **Lista de espera:** Se atiende estrictamente por orden de llegada. Al devolverse un ejemplar, puede asignarse automáticamente una reserva al siguiente usuario elegible.

---

## Variables de configuración de la biblioteca

Estas variables opcionales se ajustan en `.env`:

| Variable | Descripción | Valor por defecto |
| --- | --- | --- |
| `BIBLIOTECA_DIAS_PRESTAMO` | Días de servicio de cada préstamo. | `8` |
| `BIBLIOTECA_DIAS_MAX_RESERVA` | Días máximos para retirar una reserva normal. | `3` |
| `BIBLIOTECA_DIAS_RETIRO_LISTA_ESPERA` | Días para retirar una reserva asignada desde lista de espera. | `2` |
| `BIBLIOTECA_SMLMV` | Salario mínimo mensual legal vigente usado para calcular multas. | `1750905` |
| `BIBLIOTECA_SMDLV` | Salario mínimo diario (si es `0`, se calcula desde `BIBLIOTECA_SMLMV`). | `0` |
| `BIBLIOTECA_DIAS_CIERRE` | Fechas locales de cierre separadas por comas (`YYYY-MM-DD`). | *(vacío)* |

> Después de modificar cualquier valor en `.env`, ejecuta `./vendor/bin/sail artisan config:clear`.

---

## Comandos habituales

Ejecútalos desde la raíz del proyecto:

```bash
./vendor/bin/sail up -d                       # Iniciar los contenedores
./vendor/bin/sail ps                          # Ver estado de los servicios
./vendor/bin/sail down                        # Detener contenedores (conserva los datos)
./vendor/bin/sail artisan migrate             # Aplicar nuevas migraciones
./vendor/bin/sail artisan migrate:status      # Ver estado de las migraciones
./vendor/bin/sail artisan config:clear        # Limpiar caché de configuración
./vendor/bin/sail artisan route:list          # Listar todas las rutas
./vendor/bin/sail artisan test                # Ejecutar la suite de pruebas
./vendor/bin/sail artisan kardex:inicializar  # Inicializar kardex en una base existente
```

> **Precaución:** No utilices `docker compose down -v`, ya que elimina los volúmenes de Docker y borrará la base de datos MySQL.

---

## Prueba de carga (k6)

El archivo `stress.js` ejecuta una prueba de carga de lectura con **k6** recorriendo rutas públicas, rutas de usuario autenticado y vistas administrativas (10 a 50 usuarios virtuales durante 3 minutos).

```bash
read -rp "Correo del usuario de prueba: " K6_USER_EMAIL
read -rsp "Contraseña del usuario: " K6_USER_PASSWORD; printf '\n'
read -rp "Correo del administrador de prueba: " K6_ADMIN_EMAIL
read -rsp "Contraseña del administrador: " K6_ADMIN_PASSWORD; printf '\n'

k6 run \
  -e BASE_URL=http://localhost \
  -e K6_USER_EMAIL="$K6_USER_EMAIL" \
  -e K6_USER_PASSWORD="$K6_USER_PASSWORD" \
  -e K6_ADMIN_EMAIL="$K6_ADMIN_EMAIL" \
  -e K6_ADMIN_PASSWORD="$K6_ADMIN_PASSWORD" \
  stress.js
```

> Ejecuta esta prueba únicamente en entornos locales o de pruebas autorizados, nunca en producción.

---

## Solución de problemas

- **Los correos de recuperación no llegan a Gmail:**
  - Verifica que `MAIL_MAILER=smtp`, `MAIL_SCHEME=smtp`, `MAIL_HOST=smtp.gmail.com` y `MAIL_PORT=587` estén bien escritos en `.env`.
  - Asegúrate de usar una **Contraseña de aplicación** de Google (no tu contraseña normal de Gmail).
  - Ejecuta `./vendor/bin/sail artisan config:clear`.
- **El enlace del correo apunta a otro puerto (ej. `:8000`):**
  - Actualiza `APP_URL=http://localhost` (o el puerto que uses) en `.env` y ejecuta `./vendor/bin/sail artisan config:clear`.
- **Los cambios visuales o estilos no se reflejan:**
  - Ejecuta `./vendor/bin/sail npm run build` y `./vendor/bin/sail artisan view:clear`.
- **Error de conexión a la base de datos al iniciar:**
  - Verifica que el contenedor `mysql` esté activo con `./vendor/bin/sail ps` y que `DB_HOST=mysql` coincida en `.env`.

---

## Tecnologías utilizadas

- **Backend:** PHP 8.3 · Laravel · Laravel Breeze · Spatie Activitylog
- **Frontend:** Blade · Tailwind CSS · Alpine.js · Vite
- **Base de datos e infraestructura:** MySQL 8.4 · Docker · Laravel Sail · phpMyAdmin
- **Exportación e importación:** DomPDF · PhpSpreadsheet · PDFParser
