# Users & Posts — **Laravel API** + **React Frontend**

Prueba técnica: **API en Laravel 11** con **JWT** y **roles** (`user`/`admin`) + **frontend en React (Vite + MUI)**.  
CRUD de **usuarios** y **posts** (post = título, descripción, imagen).


---

## Requisitos

- **PHP 8.x**, **Composer**
- **MySQL 8.x** (o compatible)  
  > Si usás XAMPP/MySQL 5.7, usa collation `utf8mb4_unicode_ci` para evitar el error `utf8mb4_0900_ai_ci`.
- **Node 18+**, **npm** (Vite)
- (Windows) PowerShell o Git Bash recomendado


---

## Estructura sugerida del repo

```
/api-laravel
/frontend
```


---

# 1) Backend — Laravel

### 1.1. Clonar e instalar

```bash
git clone <URL_DEL_REPO>.git
cd api-laravel
composer install
```

### 1.2. Configurar `.env`

Copia `.env.example` a `.env` y actualizá:

```dotenv
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=api_laravel
DB_USERNAME=root
DB_PASSWORD=

FILESYSTEM_DISK=public

# CORS (frontend en Vite)
FRONTEND_URL=http://localhost:5173

# JWT
JWT_SECRET=
```

Generá claves:

```bash
php artisan key:generate
php artisan jwt:secret
```

> **MySQL/XAMPP**: creá la base `api_laravel`. Si tu server no soporta `utf8mb4_0900_ai_ci`, seteá el **collation por defecto** a `utf8mb4_unicode_ci` y, si ya existe, migrá la DB a ese collation.

### 1.3. Migraciones + seed

```bash
php artisan migrate --seed
```
Seed crea un **admin**: `admin@test.com / secret123`.

### 1.4. Storage para imágenes

```bash
php artisan storage:link
```
Las imágenes van a `storage/app/public` y se sirven como `/storage/...`.

### 1.5. CORS

Asegurate de permitir el origen del frontend. En `config/cors.php`:

```php
'paths' => ['api/*', 'sanctum/csrf-cookie'],
'allowed_origins' => ['http://localhost:5173','http://127.0.0.1:5173'],
'allowed_methods' => ['*'],
'allowed_headers' => ['*'],
```

Luego limpiá cachés (importante en Laravel 11):

```bash
php artisan optimize:clear
```

### 1.6. Levantar Laravel

```bash
php artisan serve
# => http://127.0.0.1:8000
```

### 1.7. Endpoints clave (resumen)

```
POST   /api/auth/register
POST   /api/auth/login
GET    /api/auth/me

GET    /api/users
GET    /api/users/{id}
PUT    /api/users/{id}
DELETE /api/users/{id}

GET    /api/posts
GET    /api/posts/{id}
POST   /api/posts          (multipart: title, description, image)
PUT    /api/posts/{id}     (multipart opcional)
DELETE /api/posts/{id}
```

> Reglas: **autenticado** para leer; **editar/borrar**: dueño o **admin** (Policies).


---

# 2) Frontend — React (Vite + MUI)

> Si el frontend está en `/frontend`, seguí estos pasos. Si no existe, crealo con Vite.

### 2.1. Variables de entorno

En `/frontend/.env` elegí **Laravel** como API:

```dotenv
VITE_API_BASE_URL=http://127.0.0.1:8000/api
```

### 2.2. Instalar y correr

```bash
cd ../frontend
npm install
npm run dev
# => http://localhost:5173
```

### 2.3. Conexión (Axios)

El cliente Axios debe apuntar a `VITE_API_BASE_URL` y enviar `Authorization: Bearer <token>`

### 2.4. Flujo mínimo

1. **Register** (opcional) → **Login** → guardar `access_token` en `localStorage` como `token`.
2. **Navbar** y **rutas privadas** se muestran si hay `token`.
3. **Posts**: listar/crear/editar/borrar (multipart para imagen).
4. **Users**: listar/detalle. **Editar/Borrar** solo visible a **admin** (el backend igual valida).

### 2.5. Cargar imagen (multipart)

Para crear/editar post desde el front, usa `FormData`:
```js
const fd = new FormData();
fd.append("title", title);
fd.append("description", description);
if (file) fd.append("image", file);
await client.post("/posts", fd);
```


---

# 3) Pruebas rápidas (curl)

```bash
BASE=http://127.0.0.1:8000/api

# registro
curl -X POST $BASE/auth/register -H "Content-Type: application/json" \
  -d '{"name":"Davi","email":"davi@test.com","password":"secret123","password_confirmation":"secret123"}'

# login -> guardar token
TOKEN=$(curl -s -X POST $BASE/auth/login -H "Content-Type: application/json" \
  -d '{"email":"davi@test.com","password":"secret123"}' | jq -r .access_token)

# me
curl -H "Authorization: Bearer $TOKEN" $BASE/auth/me

# crear post (multipart)
curl -X POST "$BASE/posts" -H "Authorization: Bearer $TOKEN" \
  -F "title=Hola" -F "description=Mundo" -F "image=@/ruta/a/imagen.jpg"
```


---

# 4) Troubleshooting

- **Unknown database `api_laravel`** → creá la DB o respondé `yes` al prompt de `migrate`.
- **`utf8mb4_0900_ai_ci` unknown collation** → usá `utf8mb4_unicode_ci` (XAMPP/MySQL 5.7).
- **401 desde el front** → token ausente/expirado; logueate y verificá que Axios envíe `Authorization`.
- **Imágenes no se ven** → corré `php artisan storage:link` y confirmá que el front use `image_url` (del modelo) o `asset('storage/...')`.
- **CORS** → agregá `http://localhost:5173` y limpiá caché: `php artisan optimize:clear`.
- **Roles** → el seed crea `admin@test.com / secret123`. Un user común no puede editar/borrar a otros.


---

# 5) Postman/Insomnia (opcional)

- Importá `/docs/postman/api-users-posts.postman_collection.json` (si está en el repo).
- Seteá `{{baseUrl}} = http://127.0.0.1:8000/api` y ejecutá `Auth > Login` para obtener `{{token}}`.


---

## Listo
- Laravel corriendo en `http://127.0.0.1:8000`
- Frontend en `http://localhost:5173`
- `VITE_API_BASE_URL` apuntando a la API de Laravel
