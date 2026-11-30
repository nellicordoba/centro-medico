# 🏥 MEDCARE – Sistema de Gestión de un Centro Médico

## 1. Descripción del proyecto

MEDCARE es una aplicación web desarrollada con el framework Laravel, orientada a la administración y gestión de los procesos de un centro médico.

El sistema permite administrar pacientes, médicos, citas médicas, horarios de atención e historiales médicos, mediante una plataforma que organiza la información y facilita el control de las actividades del centro médico.

La aplicación implementa una arquitectura Modelo-Vista-Controlador (MVC), conexión con una base de datos relacional MySQL y mecanismos de autenticación y control de acceso según el rol del usuario.

## 2. Objetivos del proyecto

- Desarrollar una aplicación web utilizando Laravel.
- Implementar la arquitectura Modelo-Vista-Controlador (MVC).
- Gestionar la información de pacientes y médicos.
- Administrar y controlar las citas médicas.
- Configurar horarios y disponibilidades de los médicos.
- Implementar autenticación de usuarios.
- Establecer permisos de acceso según los roles.
- Administrar la información mediante operaciones CRUD.
- Gestionar la información médica de los pacientes.

## 3. Tecnologías utilizadas

| Tecnología | Función |
|---|---|
| Laravel | Framework de desarrollo backend |
| PHP | Lenguaje de programación |
| MySQL | Sistema gestor de bases de datos |
| HTML5 | Estructura de las interfaces |
| CSS3 | Diseño de las interfaces |
| JavaScript | Interactividad |
| Tailwind CSS | Estilos y diseño de componentes |
| Composer | Gestor de dependencias PHP |
| Node.js | Entorno de ejecución JavaScript |
| npm | Gestor de paquetes JavaScript |
| Vite | Compilación de recursos frontend |
| Git | Control de versiones |
| GitHub | Alojamiento del repositorio |

## 4. Roles del sistema

MEDCARE cuenta con diferentes tipos de usuarios, cada uno con funciones específicas:

| Rol | Funciones principales |
|---|---|
| Administrador | Gestionar pacientes, médicos, usuarios, citas, disponibilidades y Reportes. |
| Recepcionista | Registrar pacientes y gestionar las citas médicas. |
| Médico | Consultar sus citas y la información correspondiente a su atención. |
| Paciente | Consultar sus citas, solicitar y gestionar citas e ingresar a su historial médico. |

## 5. Funcionalidades principales

### Administración
- Gestión de pacientes.
- Gestión de médicos.
- Gestión de usuarios.
- Gestión de citas médicas.
- Administración de disponibilidades.
- Consulta de reportes.

### Recepción
- Registro de pacientes.
- Consulta de médicos.
- Consulta de disponibilidad de los médicos.
- Registro y administración de citas.
- Confirmación y cancelación de citas.
- Visualización del calendario de citas.

### Médico
- Consulta de citas asignadas.
- Visualización de información relacionada con sus pacientes.

### Paciente
- Consulta de citas.
- Solicitud de citas médicas.
- Reagendamiento de citas.
- Cancelación de citas.
- Consulta del historial médico.

## 6. Requisitos previos

Antes de instalar el proyecto se deben tener las siguientes herramientas:

- PHP compatible con la versión de Laravel del proyecto.
- Composer.
- MySQL o MariaDB.
- Node.js.
- npm.
- Git.
- Visual Studio Code o cualquier editor de código.

Para comprobar las instalaciones, ejecutar:

```bash
php -v
composer -V
node -v
npm -v
git --version
mysql --version
```

## 7. Instalación del proyecto

### 7.1. Clonar el repositorio

```bash
git clone https://github.com/nellicordoba/centro-medico.git
```

Ingresar a la carpeta:

```bash
cd centro-medico
```

### 7.2. Instalar dependencias de PHP

```bash
composer install
```

### 7.3. Instalar dependencias de JavaScript

```bash
npm install
```

## 8. Configuración del entorno

Crear el archivo `.env` a partir del archivo de ejemplo.

En Windows CMD:

```bash
copy .env.example .env
```

Generar la clave de seguridad:

```bash
php artisan key:generate
```

## 9. Configuración de la base de datos

Crear una base de datos en MySQL con el siguiente nombre:

```sql
CREATE DATABASE centro_medico;
```

Configurar los parámetros de conexión en el archivo `.env`:

```env
APP_NAME=MEDCARE
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=centro_medico
DB_USERNAME=root
DB_PASSWORD=
```

Los datos de conexión deben ajustarse de acuerdo con la configuración local de MySQL.

## 10. Migraciones de la base de datos

Para crear las tablas:

```bash
php artisan migrate
```

Consultar el estado de las migraciones:

```bash
php artisan migrate:status
```

**Importante:** El comando `php artisan migrate:fresh` elimina las tablas existentes y sus datos. No debe ejecutarse en una base de datos con información que se quiera conservar.

## 11. Ejecución de la aplicación

Iniciar el servidor de Laravel:

```bash
php artisan serve
```

En otra terminal, iniciar Vite:

```bash
npm run dev
```

Abrir el navegador e ingresar a:

http://127.0.0.1:8000

Para compilar los recursos frontend:

```bash
npm run build
```

## 12. Arquitectura de la aplicación

El proyecto utiliza el patrón Modelo-Vista-Controlador (MVC).

- **Modelo:** administra los datos y la comunicación con la base de datos.
- **Vista:** presenta las interfaces que utiliza el usuario.
- **Controlador:** procesa las solicitudes, ejecuta la lógica del sistema y comunica los modelos con las vistas.

## 13. Diseño de la base de datos

La base de datos `centro_medico` almacena la información necesaria para el funcionamiento de la aplicación.

Entre sus principales tablas se encuentran:

| Tabla | Descripción |
|---|---|
| users | Almacena las cuentas de usuario y sus roles. |
| pacientes | Contiene los datos personales de los pacientes y su relación con una cuenta de usuario. |
| medicos | Almacena la información de los profesionales médicos. |
| citas | Registra las citas, fechas, horas, pacientes, médicos y estados. |
| disponibilidades_medicos | Almacena los días y horarios de atención de cada médico. |
| historial_medicos | Almacena la información correspondiente al historial médico. |

### Relaciones principales

- Un usuario puede estar relacionado con un registro de paciente.
- Un paciente puede tener varias citas médicas.
- Un médico puede tener varias citas médicas.
- Un médico puede registrar varias disponibilidades.
- Cada cita relaciona un paciente con un médico.

## 14. Estructura del proyecto

centro-medico/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   └── Middleware/
│   └── Models/
├── bootstrap/
├── config/
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
├── public/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
├── routes/
│   ├── console.php
│   └── web.php
├── storage/
├── tests/
├── .env.example
├── artisan
├── composer.json
├── package.json
└── README.md

## 15. Comandos adicionales

| Comando | Descripción |
|---|---|
| `php artisan serve` | Inicia el servidor de Laravel. |
| `php artisan migrate` | Ejecuta las migraciones. |
| `php artisan migrate:status` | Consulta el estado de las migraciones. |
| `php artisan route:list` | Muestra las rutas registradas. |
| `php artisan cache:clear` | Limpia la caché. |
| `php artisan config:clear` | Limpia la configuración almacenada en caché. |
| `php artisan optimize:clear` | Limpia los archivos de optimización. |
| `php artisan storage:link` | Crea el enlace de almacenamiento público. |
| `php artisan test` | Ejecuta las pruebas automatizadas. |
| `npm run dev` | Inicia Vite en desarrollo. |
| `npm run build` | Compila los recursos frontend. |

## 16. Seguridad de la aplicación

MEDCARE contempla mecanismos de seguridad como:

- Autenticación de usuarios.
- Almacenamiento de contraseñas mediante hash.
- Validación de datos de entrada.
- Protección contra solicitudes CSRF.
- Control de acceso basado en roles.
- Protección de rutas mediante middleware.
- Uso de variables de entorno para la configuración.
- Protección del archivo `.env`.

**Nota:** El archivo `.env` contiene información privada de configuración y no debe publicarse en GitHub.

## 17. Control de versiones

El proyecto utiliza Git y GitHub para administrar sus versiones y conservar los cambios realizados durante el desarrollo.

Repositorio:

https://github.com/nellicordoba/centro-medico

Para enviar nuevas modificaciones:

```bash
git add .
git commit -m "Descripción de los cambios"
git push origin main
```

## 18. Resultados del proyecto

MEDCARE permite centralizar los procesos administrativos y de atención de un centro médico mediante una aplicación web. Su implementación facilita la organización de pacientes, médicos, citas y horarios, además de proporcionar diferentes funcionalidades según el rol de cada usuario.

## 19. Referencias

- Laravel: https://laravel.com/docs
- PHP: https://www.php.net/docs.php
- MySQL: https://dev.mysql.com/doc/
- Composer: https://getcomposer.org/doc/
- Node.js: https://nodejs.org/
- Git: https://git-scm.com/doc
- GitHub: https://docs.github.com/

## 20. Propósito académico

El proyecto MEDCARE fue desarrollado con fines educativos y académicos, como parte de un proceso de aprendizaje en el área de desarrollo de software.

Su elaboración permitió poner en práctica conocimientos sobre programación web, bases de datos, arquitectura MVC, gestión de usuarios, autenticación y desarrollo de aplicaciones utilizando Laravel.

La aplicación tiene como finalidad demostrar los conocimientos adquiridos durante el proceso de formación y no constituye un sistema médico certificado para su implementación en entornos clínicos reales.