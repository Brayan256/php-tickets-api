# Sistema de Tickets (API PHP Nativo + Laravel Frontend)

Este proyecto implementa una arquitectura desacoplada consistente en una **REST API** construida con PHP Puro (sin frameworks) y un **Cliente Frontend** desarrollado en Laravel 11 utilizando Blade y Guzzle HTTP.

## Tecnologías

* **Backend:** PHP 8.3 (Nativo), MySQL, JWT (JSON Web Tokens).
* **Frontend:** Laravel 11, Blade, Bootstrap 5.
* **Seguridad:** Encriptación de contraseñas (Bcrypt), autenticación vía Bearer Token y variables de entorno (`.env`).

---

## Instalación y Configuración

### 1. Base de Datos
Crea una base de datos en MySQL llamada `tickets_db` y ejecuta el siguiente script SQL.
**Nota:** La tabla `tickets` incluye columnas para `priority` y `status`.

```sql
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE tickets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    priority ENUM('Baja', 'Media', 'Alta') DEFAULT 'Baja',
    status ENUM('pendiente', 'proceso', 'terminado') DEFAULT 'pendiente',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
```
### 2. Configuración del Backend (API)
Navega a la carpeta raíz de la API.

Crea un archivo `.env` y configura las credenciales de tu base:

```env
JWT_SECRET=TuClave
DB_HOST=host
DB_USER=tuUser
DB_PASS=
DB_NAME=nombre_base
```
Inicia el servidor:

```bash
php -S localhost:8000
```

### 3. Configuración del Frontend (Laravel)
Navega a la carpeta del proyecto Laravel.

Copia el archivo de ejemplo: `cp .env.example .env`

Configura la URL de tu API en el archivo `.env` de Laravel:

```
API_URL=http://localhost/tester/app
```
### 4. Instala dependencias y corre el servidor:

```bash
composer install
php artisan key:generate
php artisan serve
```
### Autenticación y Seguridad
El sistema utiliza JSON Web Tokens (JWT) con algoritmo HS256 para asegurar los endpoints.

**1. Protección de Variables:** Las credenciales de base de datos y la clave secreta NO están en el código fuente; se cargan dinámicamente desde el archivo .env usando config.php.

**2.Validación de Token:** Cada petición a rutas protegidas pasa por el middleware o función de autenticación que verifica:

- La existencia del header `Authorization: Bearer <token>`.

- La validez de la firma digital usando `JWT_SECRET`.

- Que el token no haya expirado.

## Documentación de Endpoints
### Rutas Públicas
`POST /register.php`

Registra un nuevo usuario en la base de datos.

- Seguridad: Aplica `password_hash()` antes de guardar.

- **Body (JSON):**

```JSON
{ "username": "admin", "password": "123" }
```
`POST /login.php`

Verifica credenciales y devuelve el token de acceso.

- **Body (JSON):**

```JSON
{ "username": "admin", "password": "123" }
```
- **Response:**

```JSON
{ "ok": true, "token": "eyJ0eXAi...", "expires_at": 1735689000 }
```
### Rutas Protegidas (Requieren Header Authorization)
**Importante:** Todas las siguientes rutas requieren el header: `Authorization: Bearer TU_TOKEN_JWT`

`POST /createTicket.php`

Crear una tarea asignada al usuario autenticado. El estatus por defecto es `pendiente`.

- **Body (JSON):**

```JSON
{
  "title": "Error en login",
  "description": "El usuario no puede entrar...",
  "priority": "Alta"
}
```
`GET /getTickets.php`

Lista los tickets pertenecientes únicamente al usuario logueado.

- **Parámetros URL (Opcional):** `?limit=10&offset=0`

`GET /listTicket.php/{id}`

Obtiene los detalles de un ticket específico (valida propiedad del ticket).

`PUT /editTicket.php/{id}`
Actualiza la información de un ticket existente, incluyendo su estatus.

- **Body (JSON):**

```JSON
{
  "title": "Título Actualizado",
  "description": "Nueva descripción detallada...",
  "priority": "Media",
  "status": "proceso"
}
```
Valores de status: `pendiente`, `proceso`, `terminado`.

`DELETE /deleteTicket.php/{id}`

Elimina un ticket de la base de datos permanentemente.