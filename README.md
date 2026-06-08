# Galería de Arte

Sistema web de gestión de galería de arte desarrollado con **Laravel 12**. Incluye autenticación manual, control de acceso por roles (Administrador / Usuario registrado), CRUD de artistas y obras con imágenes, carrito de compras y perfil de usuario.

## Requisitos

- PHP 8.2+
- Composer
- Extensiones PHP: `pdo`, `mbstring`, `openssl`, `gd` (recomendado para imágenes de prueba)

## Instalación

```bash
git clone <url-del-repositorio>
cd galeria_arte
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan storage:link
php artisan serve
```

Abrir en el navegador: `http://127.0.0.1:8000`

> **Nota:** No subir el archivo `.env` al repositorio. Las credenciales reales deben configurarse localmente.

## Usuarios de prueba (seeders)

| Rol | Correo | Contraseña |
|-----|--------|------------|
| Administrador | admin@admin.com | 12345678 |
| Usuario registrado | user@user.com | 12345678 |

## Estructura del proyecto

| Tabla principal | Artistas |
| Tabla secundaria | Obras (con imagen y FK a artistas) |
| Roles | `admin`, `usuario` (default al registrar) |

## Funcionalidades por rol

- **Administrador:** CRUD de artistas y obras, subida de imágenes, ver listados y detalle.
- **Usuario registrado:** Ver artistas y obras, carrito de compras, editar perfil.
- **Ambos:** Iniciar/cerrar sesión, editar nombre y contraseña.

## Demostración sugerida

1. Iniciar sesión como administrador → crear artista → crear obra con imagen.
2. Cerrar sesión → iniciar como usuario → agregar obras al carrito → ver carrito.
3. Editar perfil (nombre y contraseña).
4. Intentar acceder a rutas prohibidas (ej. `/artistas/create` como usuario) → mensaje **Acceso denegado**.

## Licencia

Proyecto académico.
