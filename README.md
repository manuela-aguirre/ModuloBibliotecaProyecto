# Manual de usuario — Sistema de gestión bibliotecaria

Aplicación web para consultar el catálogo y administrar libros, ejemplares, préstamos, reservas e inventario. Está construida con Laravel y se ejecuta en contenedores Docker mediante Laravel Sail.

## Contenido

- [Requisitos](#requisitos)
- [Instalación con Docker](#instalación-con-docker)
- [Acceso y cuentas de demostración](#acceso-y-cuentas-de-demostración)
- [Usuarios, roles y contraseñas](#usuarios-roles-y-contraseñas)
- [Guía de uso](#guía-de-uso)
- [Configuración de la biblioteca](#configuración-de-la-biblioteca)
- [Comandos habituales](#comandos-habituales)
- [Solución de problemas](#solución-de-problemas)

## Requisitos

- Docker Desktop o Docker Engine con Docker Compose.
- Git.
- En Windows, se recomienda usar WSL2 y ejecutar los comandos desde el sistema de archivos de Linux.
- Para instalar las dependencias de PHP fuera de Docker: PHP 8.3 o superior y Composer. Si no los tienes, puedes usar el contenedor Composer del paso de instalación.

## Instalación con Docker

### 1. Descargar el proyecto

```bash
git clone https://github.com/manuela-aguirre/ModuloBibliotecaProyecto.git
cd ModuloBibliotecaProyecto
```

### 2. Crear y configurar el entorno

```bash
cp .env.example .env
```

Abre `.env` y configura la aplicación para usar el servicio MySQL de Docker. En particular, asegúrate de tener estos valores:

```dotenv
APP_NAME="Biblioteca"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost
APP_PORT=80

DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=sail
DB_PASSWORD=password
```

### 3. Instalar dependencias

Con PHP y Composer instalados en el equipo:

```bash
composer install
```

Como alternativa, instala Composer dentro de Docker:

```bash
docker run --rm \
  -u "$(id -u):$(id -g)" \
  -v "$(pwd):/var/www/html" \
  -w /var/www/html \
  laravelsail/php83-composer:latest \
  composer install --ignore-platform-reqs
```

### 4. Iniciar Docker y preparar Laravel

```bash
./vendor/bin/sail up -d
./vendor/bin/sail artisan key:generate
./vendor/bin/sail artisan migrate:fresh --seed
```

`migrate:fresh --seed` crea las tablas desde cero y carga las cuentas y los datos de demostración. **Elimina todos los datos de la base de datos configurada.** Úsalo solo en una instalación nueva o cuando quieras reiniciar deliberadamente el entorno de pruebas.

### 5. Compilar la interfaz

```bash
./vendor/bin/sail npm install
./vendor/bin/sail npm run build
```

Abre la aplicación en <http://localhost>. phpMyAdmin está disponible en <http://localhost:8080>; inicia sesión con el nombre de usuario y la contraseña de MySQL configurados en `.env` (`sail` y `password` en el ejemplo anterior).

### Puertos ocupados

Si el puerto 80 ya está en uso, cambia `APP_PORT` (por ejemplo, a `8081`) y abre `http://localhost:8081`. Si los puertos 3306 o 8080 están ocupados, puedes cambiar `FORWARD_DB_PORT` o el puerto publicado de phpMyAdmin en `compose.yaml`. Después de editar el entorno, recrea los servicios:

```bash
./vendor/bin/sail down
./vendor/bin/sail up -d
```

## Acceso y cuentas de demostración

Después de cargar los datos de prueba, puedes iniciar sesión en `/login` con cualquiera de estas cuentas:

| Tipo de cuenta | Correo | Contraseña inicial |
| --- | --- | --- |
| Personal bibliotecario (administrador) | `test@example.com` | `password` |
| Usuario (estudiante) | `estudiante@example.com` | `password` |
| Usuario de prueba para reservas | `rosa.reservas@example.com` | `password` |

Son cuentas públicas de demostración, no cuentas privadas. Cambia sus contraseñas antes de usarlas para cualquier dato real y nunca las publiques en un entorno accesible desde Internet. Al ejecutar de nuevo `migrate:fresh --seed`, se vuelven a crear con estas contraseñas.

## Usuarios, roles y contraseñas

### Crear una cuenta

Desde `/register`, una persona puede registrarse indicando sus datos de identificación y contacto, correo electrónico, carrera, semestre y una contraseña confirmada. También debe aceptar la política de tratamiento de datos. Los registros nuevos empiezan con el rol **Usuario** y el límite de préstamos predeterminado.

En desarrollo, el correo se configura para guardarse en el registro de Laravel en lugar de enviarse. Si se solicita verificar la dirección o restablecer una contraseña, revisa `storage/logs/laravel.log` para encontrar el mensaje y el enlace generado. Para enviar correos de verdad, configura un servicio de correo en `.env`.

### Roles y permisos

- **Usuario:** consulta el catálogo, gestiona sus reservas y lista de espera, y consulta sus préstamos.
- **Administrador / personal bibliotecario:** además de las funciones de usuario, accede al panel, gestiona catálogo, ejemplares, préstamos, usuarios, inventario, adquisiciones, importaciones, reportes y auditoría.

El personal autorizado puede cambiar el rol y el límite de préstamos desde **Usuarios**. El límite se configura entre 1 y 10; por defecto es de 3 ejemplares. Un administrador no puede quitarse a sí mismo el rol administrativo.

### Cambiar o recuperar una contraseña

- **Cambiarla con la sesión iniciada:** abre el menú de usuario, entra a **Perfil** y actualiza la contraseña.
- **Recuperarla:** en `/login`, selecciona el enlace de recuperación e introduce el correo de la cuenta. En desarrollo, el enlace se registra en `storage/logs/laravel.log` porque el correo está configurado para modo local.
- Las contraseñas se guardan cifradas mediante el mecanismo de Laravel; no se pueden consultar en texto legible. Si no tienes acceso al correo ni una sesión iniciada, pide ayuda al administrador de la instalación.

## Guía de uso

### Consultar el catálogo

El catálogo público está en `/catalogo`. Busca títulos y consulta la información y disponibilidad de cada libro. Si inicias sesión, también puedes solicitar una reserva cuando haya ejemplares disponibles o apuntarte a la lista de espera cuando corresponda. En **Mis reservas** puedes consultar o cancelar tus reservas y revisar las asignaciones de la lista de espera. **Mis préstamos** muestra los préstamos asociados a tu cuenta.

### Operaciones del personal bibliotecario

El personal debe iniciar sesión con una cuenta de rol administrador y una dirección verificada para acceder a las herramientas administrativas.

- **Panel:** muestra indicadores del catálogo, el inventario y los préstamos.
- **Libros y ejemplares:** administra títulos, autores, editoriales, géneros, copias físicas, códigos de barras, estados y ubicaciones.
- **Préstamos y reservas:** registra préstamos, entrega reservas, registra devoluciones y gestiona multas.
- **Usuarios:** busca cuentas, consulta su estado de verificación y ajusta su rol o límite de préstamos.
- **Inventario:** consulta el kardex y registra ajustes.
- **Adquisiciones:** administra proveedores y solicitudes de compra. Al recibir una solicitud aprobada, registra los ejemplares correspondientes.
- **Importaciones:** carga inventario mediante CSV, XLSX o PDF digital usando las plantillas disponibles en la pantalla de importación. Los PDF escaneados no se procesan. Los códigos de barras repetidos se omiten y se informan.
- **Reportes y auditoría:** consulta la actividad y descarga reportes disponibles en CSV, PDF o Excel.

### Reglas generales de préstamos y reservas

La duración predeterminada de un préstamo es de 8 días de servicio. El cálculo de multas excluye domingos, festivos nacionales de Colombia y fechas locales de cierre. La colección General aplica el 1 % del SMDLV por día de servicio; Reserva y Otras colecciones aplican el 2 %. La lista de espera se atiende por orden de llegada y, cuando se libera un ejemplar, puede asignarse automáticamente una reserva a la siguiente persona elegible.

## Configuración de la biblioteca

Estas variables opcionales se configuran en `.env`:

| Variable | Uso |
| --- | --- |
| `BIBLIOTECA_DIAS_PRESTAMO` | Días de servicio del préstamo (por defecto, 8). |
| `BIBLIOTECA_DIAS_MAX_RESERVA` | Máximo de días para retirar una reserva (por defecto, 3). |
| `BIBLIOTECA_DIAS_RETIRO_LISTA_ESPERA` | Días para retirar una reserva originada desde la lista de espera (por defecto, 2). |
| `BIBLIOTECA_SMLMV` | Valor del salario mínimo mensual usado para calcular multas. |
| `BIBLIOTECA_DIAS_CIERRE` | Fechas locales de cierre, separadas por comas y en formato `YYYY-MM-DD`. |

Al cambiar valores de entorno, Laravel puede conservar configuración en caché. Para limpiarla:

```bash
./vendor/bin/sail artisan config:clear
```

## Comandos habituales

Ejecuta estos comandos desde la carpeta del proyecto:

```bash
./vendor/bin/sail up -d                    # iniciar los contenedores
./vendor/bin/sail ps                       # revisar su estado
./vendor/bin/sail down                     # detenerlos; conserva la base de datos
./vendor/bin/sail artisan migrate:status   # consultar el estado de las migraciones
./vendor/bin/sail artisan route:list       # listar las rutas
./vendor/bin/sail artisan test             # ejecutar las pruebas
./vendor/bin/sail artisan kardex:inicializar # inicializar el kardex en una base existente
```

En una base existente, aplica cambios de esquema con `./vendor/bin/sail artisan migrate`. Si la base ya tiene inventario y aún no se ha inicializado el kardex, ejecuta `kardex:inicializar` una vez; el comando es idempotente y no reconstruye movimientos históricos anteriores.

Los datos de MySQL persisten en un volumen de Docker aunque detengas los contenedores con `sail down`. No uses `docker compose down -v` para detener el proyecto: esa opción elimina también los volúmenes y puede borrar la base de datos.

## Solución de problemas

- **No conecta con MySQL:** confirma que `DB_CONNECTION=mysql`, `DB_HOST=mysql` y los datos de `DB_DATABASE`, `DB_USERNAME` y `DB_PASSWORD` coincidan con `.env`; luego revisa `./vendor/bin/sail ps`.
- **El puerto ya está ocupado:** cambia `APP_PORT` o `FORWARD_DB_PORT` en `.env`, según el servicio afectado, y reinicia los contenedores.
- **La página muestra errores después de cambiar `.env`:** ejecuta `./vendor/bin/sail artisan config:clear`.
- **La aplicación no carga estilos o scripts:** vuelve a ejecutar `./vendor/bin/sail npm install` y `./vendor/bin/sail npm run build`.
- **No aparece el correo de recuperación:** en el entorno local no se envía; busca el enlace en `storage/logs/laravel.log`.
- **Necesitas reiniciar la base de demostración:** `./vendor/bin/sail artisan migrate:fresh --seed` la reconstruye y borra todo su contenido. Asegúrate de no tener datos que quieras conservar.

## Prueba de carga de lectura

El script `stress.js` usa k6 para recorrer las pantallas públicas, las páginas del usuario autenticado y las vistas administrativas. Mantiene el perfil de carga gradual de 10 a 50 usuarios virtuales durante tres minutos. Cada usuario inicia sesión una vez y luego consulta una pantalla por iteración. La prueba incluye un inicio de sesión para abrir cada sesión, pero no crea préstamos, reservas, libros ni otros registros del negocio.

Instala k6 en WSL, inicia la aplicación y usa una base local con al menos un libro, un usuario verificado y un administrador verificado. Desde la raíz del proyecto, introduce las credenciales de las cuentas de prueba y ejecuta:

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

Si la aplicación usa otro puerto, reemplaza `http://localhost` en `BASE_URL`, por ejemplo `http://localhost:8081`. El script falla explícitamente si faltan las credenciales, no puede iniciar sesión o el catálogo no tiene libros para probar la ficha. Ejecuta esta carga solo contra tu entorno local o uno de pruebas autorizado; no contra producción.

## Tecnologías

Laravel · Laravel Sail · Docker · MySQL · Blade · Tailwind CSS · Vite
