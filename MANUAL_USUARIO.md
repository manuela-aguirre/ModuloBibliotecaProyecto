# Manual de usuario

## Sistema de gestión bibliotecaria

**Versión:** documento de uso y puesta en marcha  
**Tecnologías:** Laravel, Laravel Sail, Docker, MySQL, Blade, Tailwind CSS y Vite

\---

## 1\. Presentación

El Sistema de Gestión Bibliotecaria permite consultar el catálogo y gestionar las operaciones de una biblioteca desde una aplicación web. Los usuarios pueden buscar libros, revisar su disponibilidad y consultar sus préstamos y reservas. El personal bibliotecario puede administrar el catálogo, los ejemplares, los préstamos, el inventario, las adquisiciones y los reportes.

Este manual describe cómo iniciar la aplicación con Docker, acceder con cuentas de demostración y utilizar sus principales funciones. Las cuentas y contraseñas indicadas son exclusivamente para pruebas locales.

## 2\. Requisitos

* Docker Desktop o Docker Engine con Docker Compose.
* Git.
* En Windows se recomienda WSL2; ejecutar el proyecto desde el sistema de archivos de Linux evita demoras.
* PHP 8.3 y Composer si se instalarán las dependencias de PHP en el equipo. También se puede instalar Composer usando Docker, como se explica más adelante.

## 3\. Instalación e inicio con Docker

### 3.1 Descargar el proyecto

Abre una terminal y ejecuta:

```bash
git clone https://github.com/manuela-aguirre/ModuloBibliotecaProyecto.git
cd ModuloBibliotecaProyecto
```

### 3.2 Crear el archivo de entorno

```bash
cp .env.example .env
```

Edita `.env` y configura la aplicación para conectarse al contenedor MySQL. Confirma que las variables principales tengan estos valores:

```dotenv
APP\_NAME="Biblioteca"
APP\_ENV=local
APP\_DEBUG=true
APP\_URL=http://localhost
APP\_PORT=80

DB\_CONNECTION=mysql
DB\_HOST=mysql
DB\_PORT=3306
DB\_DATABASE=laravel
DB\_USERNAME=sail
DB\_PASSWORD=password
```

El archivo `.env.example` usa SQLite de forma predeterminada. Para usar la base de datos de Docker hay que establecer `DB\_CONNECTION=mysql` y los valores de conexión mostrados arriba. En este ejemplo, `password` es una contraseña de desarrollo; no debe reutilizarse en un servidor público. En producción, también se debe desactivar el modo de depuración y proteger las credenciales.

### 3.3 Instalar dependencias de PHP

Si Composer está instalado en el equipo:

```bash
composer install
```

Si no tienes Composer, utiliza el contenedor Composer desde la carpeta del proyecto:

```bash
docker run --rm \\
  -u "$(id -u):$(id -g)" \\
  -v "$(pwd):/var/www/html" \\
  -w /var/www/html \\
  laravelsail/php83-composer:latest \\
  composer install --ignore-platform-reqs
```

### 3.4 Levantar los servicios y preparar la base

```bash
./vendor/bin/sail up -d
./vendor/bin/sail artisan key:generate
./vendor/bin/sail artisan migrate:fresh --seed
```

El comando `migrate:fresh --seed` crea las tablas y carga las cuentas y los datos de demostración. **También elimina todos los datos de la base configurada.** Úsalo solamente al instalar por primera vez o cuando realmente quieras reiniciar los datos de prueba.

### 3.5 Compilar la interfaz

```bash
./vendor/bin/sail npm install
./vendor/bin/sail npm run build
```

Al finalizar, abre [http://localhost](http://localhost) en el navegador. phpMyAdmin, la herramienta de administración de MySQL, está disponible en [http://localhost:8080](http://localhost:8080). Para iniciar sesión allí se usan el usuario y la contraseña de MySQL configurados en `.env`; en el ejemplo son `sail` y `password`.

### 3.6 Cambiar un puerto ocupado

Si el puerto 80 está ocupado, cambia `APP\_PORT` a un puerto libre, por ejemplo `8081`, en `.env`. En ese caso, abre [http://localhost:8081](http://localhost:8081).

Si el puerto 3306 está ocupado, cambia `FORWARD\_DB\_PORT` en `.env`. Si el puerto 8080 está ocupado, cambia el puerto publicado por el servicio `phpmyadmin` en `compose.yaml`. Luego reinicia los contenedores:

```bash
./vendor/bin/sail down
./vendor/bin/sail up -d
```

## 4\. Iniciar sesión y cuentas de demostración

En la página `/login`, ingresa el correo y la contraseña de una de estas cuentas después de ejecutar la carga de datos de demostración:

|Perfil|Correo electrónico|Contraseña inicial|
|-|-|-|
|Personal bibliotecario (administrador)|`test@example.com`|`password`|
|Usuario (estudiante)|`estudiante@example.com`|`password`|

Estas credenciales son conocidas y están destinadas solo a pruebas locales. Cámbialas antes de utilizar información real y no expongas la aplicación con estas cuentas en Internet. Si ejecutas `migrate:fresh --seed`, las cuentas se crean nuevamente con las contraseñas iniciales de la tabla.

## 5\. Cuentas, roles y contraseñas

### 5.1 Registro de usuario

Una persona puede crear una cuenta desde `/register`. El formulario solicita datos de identificación, nombre, correo electrónico, carrera, semestre y contraseña confirmada; también requiere aceptar la política de tratamiento de datos.

Las cuentas nuevas se crean con el rol **Usuario** y el límite de préstamos predeterminado. El correo electrónico y la contraseña se utilizan para iniciar sesión.

### 5.2 Roles del sistema

**Usuario**

* Consultar el catálogo y la disponibilidad.
* Gestionar sus reservas y solicitudes de lista de espera.
* Consultar sus préstamos.

**Administrador / personal bibliotecario**

Además de las opciones de usuario, puede acceder a la administración del catálogo, ejemplares, préstamos, usuarios, inventario, adquisiciones, importaciones, reportes y auditoría. El rol y el límite de préstamos se gestionan desde la sección **Usuarios**. El límite configurable está entre 1 y 10; el valor predeterminado es 3. Un administrador no puede quitarse su propio rol administrativo.

Para acceder a las herramientas administrativas, la cuenta debe tener rol de administrador y correo verificado.

### 5.3 Cambiar la contraseña

Con la sesión iniciada, abre el menú de usuario, entra a **Perfil** y utiliza la opción para actualizar la contraseña.

### 5.4 Recuperar una contraseña

En `/login`, elige la opción para restablecer la contraseña e introduce el correo asociado a la cuenta. El entorno de desarrollo registra los mensajes de correo en `storage/logs/laravel.log` en vez de enviarlos. Allí se puede encontrar el enlace de recuperación.

Para enviar correos reales, el administrador de la instalación debe configurar un servicio de correo en `.env`. Las contraseñas se almacenan cifradas y no se pueden consultar en texto legible.

## 6\. Uso del sistema

### 6.1 Catálogo público

Entra a `/catalogo` para buscar libros y consultar su información y disponibilidad. La ficha de un libro puede incluir enlaces a recursos digitales autorizados.

Al iniciar sesión, las opciones disponibles pueden incluir:

* Solicitar una reserva cuando corresponda.
* Inscribirse en la lista de espera cuando no haya ejemplares disponibles.
* Consultar y gestionar las solicitudes propias en **Mis reservas**.
* Consultar los préstamos propios en **Mis préstamos**.

La lista de espera se organiza por orden de llegada. Cuando vuelve a estar disponible un ejemplar, el sistema puede asignar automáticamente una reserva a la siguiente persona elegible. Las asignaciones se consultan desde **Mis reservas**.

### 6.2 Panel administrativo

El panel presenta indicadores de la biblioteca, incluidos datos del catálogo, actividad de préstamos, préstamos vencidos y títulos con lista de espera. Está disponible para el personal bibliotecario autorizado.

### 6.3 Libros y ejemplares

El personal administra la información bibliográfica y sus copias físicas: libros, autores, editoriales, géneros, ubicación, código de barras y estado del ejemplar. El historial de cada ejemplar registra eventos como altas, préstamos, devoluciones, reservas, cambios de estado o ubicación, reparaciones, pérdidas y eliminaciones.

### 6.4 Préstamos, devoluciones y multas

El personal registra préstamos, entrega reservas, registra devoluciones y actualiza el estado de multas. El usuario puede consultar sus propios préstamos desde **Mis préstamos**.

La duración predeterminada de un préstamo es de 8 días de servicio. El cálculo de multas excluye domingos, festivos nacionales de Colombia y fechas locales de cierre. La colección General aplica el 1 % del SMDLV por día de servicio; las colecciones Reserva y Otras aplican el 2 %.

### 6.5 Inventario y kardex

El módulo de inventario permite consultar el kardex y registrar ajustes. El kardex registra ejemplares disponibles y movimientos de reservas, préstamos, devoluciones y ajustes.

En una base de datos existente, después de aplicar las migraciones, el personal técnico debe inicializar el kardex con:

```bash
./vendor/bin/sail artisan kardex:inicializar
```

El comando es idempotente y no reconstruye movimientos históricos anteriores.

### 6.6 Adquisiciones

El módulo de adquisiciones permite registrar proveedores reutilizables y solicitudes por título, costo, cantidad, colección y ubicación. Al recibir una solicitud aprobada, se crean los ejemplares correspondientes con códigos de barras generados para la adquisición.

### 6.7 Importación de inventario

El personal puede importar inventario en CSV, XLSX o PDF digital usando las plantillas disponibles en la pantalla de importación. Cada fila representa una copia física. Los PDF escaneados no se procesan. Los códigos de barras duplicados se omiten y se reportan; si el libro ya existe, la nueva copia puede asociarse a ese registro.

### 6.8 Reportes y auditoría

El sistema ofrece reportes de préstamos, inventario y reservas, descargables en CSV, PDF o Excel. La sección de auditoría permite consultar actividad registrada en el sistema.

## 7\. Configuración de la biblioteca

Las siguientes variables opcionales se ajustan en `.env`:

|Variable|Descripción|
|-|-|
|`BIBLIOTECA\_DIAS\_PRESTAMO`|Días de servicio permitidos para un préstamo. Predeterminado: 8.|
|`BIBLIOTECA\_DIAS\_MAX\_RESERVA`|Máximo de días para retirar una reserva. Predeterminado: 3.|
|`BIBLIOTECA\_DIAS\_RETIRO\_LISTA\_ESPERA`|Días para retirar una reserva asignada desde la lista de espera. Predeterminado: 2.|
|`BIBLIOTECA\_SMLMV`|Valor del salario mínimo mensual utilizado para calcular multas.|
|`BIBLIOTECA\_DIAS\_CIERRE`|Fechas locales de cierre separadas por comas, en formato `YYYY-MM-DD`.|

Después de cambiar variables de entorno, limpia la caché de configuración:

```bash
./vendor/bin/sail artisan config:clear
```

## 8\. Comandos de referencia

Ejecuta estos comandos desde la carpeta del proyecto:

|Comando|Función|
|-|-|
|`./vendor/bin/sail up -d`|Iniciar los contenedores.|
|`./vendor/bin/sail ps`|Revisar el estado de los servicios.|
|`./vendor/bin/sail down`|Detener los contenedores sin borrar la base de datos persistente.|
|`./vendor/bin/sail artisan migrate`|Aplicar migraciones pendientes en una base existente.|
|`./vendor/bin/sail artisan migrate:status`|Consultar el estado de las migraciones.|
|`./vendor/bin/sail artisan route:list`|Listar las rutas registradas.|
|`./vendor/bin/sail artisan test`|Ejecutar las pruebas del proyecto.|
|`./vendor/bin/sail artisan kardex:inicializar`|Inicializar el kardex de una base existente.|

Los datos de MySQL se conservan en un volumen de Docker al ejecutar `sail down`. No uses `docker compose down -v` para detener el proyecto, porque esa opción también elimina los volúmenes y puede borrar la base de datos.

## 9\. Solución de problemas

**La aplicación no se conecta a MySQL**

Verifica en `.env` que `DB\_CONNECTION=mysql`, `DB\_HOST=mysql` y las credenciales coincidan con el servicio MySQL de Docker. Comprueba los servicios con `./vendor/bin/sail ps`.

**Un puerto está ocupado**

Cambia `APP\_PORT` para la aplicación o `FORWARD\_DB\_PORT` para el puerto de MySQL. Reinicia los servicios con `./vendor/bin/sail down` y `./vendor/bin/sail up -d`.

**La configuración no se actualiza al cambiar `.env`**

Ejecuta `./vendor/bin/sail artisan config:clear`.

**No aparecen los estilos o scripts**

Vuelve a ejecutar `./vendor/bin/sail npm install` y `./vendor/bin/sail npm run build`.

**No llega el correo de recuperación**

En desarrollo, el correo no se envía. Revisa `storage/logs/laravel.log` para encontrar el enlace. Para un entorno real se requiere configurar un servicio de correo.

**Se necesita volver a cargar los datos de demostración**

`./vendor/bin/sail artisan migrate:fresh --seed` reconstruye la base y borra todo su contenido. Asegúrate de no necesitar los datos existentes antes de ejecutarlo.

