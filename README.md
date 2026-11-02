# Bienes Raíces MVC

Proyecto de gestión de propiedades inmobiliarias desarrollado en PHP con arquitectura MVC. Permite administrar propiedades y vendedores desde un panel privado, y ofrece una página pública con listado de propiedades, blog y formulario de contacto.

## Tecnologías

- **PHP 8** con arquitectura MVC propia (Router + Active Record)
- **MySQL** para la base de datos
- **Composer** con `phpmailer/phpmailer` (envío de emails via Mailtrap) e `intervention/image` (manipulación de imágenes)
- **Frontend:** Sass, Gulp, JavaScript vanilla
- **Cypress** para testing E2E

## Características

- Panel de administración con autenticación
- CRUD de propiedades y vendedores
- Subida y redimensionamiento de imágenes
- Página pública con listado, blog y contacto
- Envío de formularios por email (SMTP)
- Diseño responsivo

## Instalación

```bash
git clone <repo>
composer install
npm install
cp .env.example .env   # configurar credenciales
```

Configurar el `.env` con los datos de tu base de datos y SMTP. Luego crear la base y importar los dumps en este orden:

```sql
CREATE DATABASE bienes_raices CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

```bash
mysql -u root -p bienes_raices < sql/bienes_raices/vendedores.sql
mysql -u root -p bienes_raices < sql/bienes_raices/propiedades.sql
mysql -u root -p bienes_raices < sql/bienes_raices/usuario.sql
```

Si ya tenías la base creada, aplicá la migración de `sql/migraciones/001_seguridad_utf8mb4.sql` una sola vez.

Para levantar el sitio en desarrollo:

```bash
npm run serve
```

El sitio queda disponible en `http://localhost:8000`. Los assets ya están compilados; si modificás Sass, ejecutá `npx sass src/scss/app.scss public/build/css/app.css --no-source-map --style=compressed`.

## Seguridad

- Todas las rutas privadas verifican la sesión antes de ejecutarse.
- Las consultas a MySQL usan sentencias preparadas (`mysqli` con `prepare`/`bind_param`).
- Todos los formularios POST incluyen y validan un token CSRF.
- Las salidas dinámicas se escapan con `htmlspecialchars`.
- Las imágenes subidas se validan por MIME real, tamaño y contenido, y se renombran antes de guardarse.
- Las cookies de sesión son `HttpOnly` y `SameSite=Lax` (y `Secure` con `APP_ENV=production`).
- En producción configurá `APP_ENV=production` y `APP_DEBUG=false`.

## Panel de administración

El acceso al panel está protegido con autenticación. Las contraseñas se almacenan como hashes de bcrypt (PHP `password_hash`) en la tabla `usuario`.

El usuario de prueba de los dumps es `correo@gmail.com` con contraseña `1234`.

### Crear un usuario administrador en producción

1. Subí este script temporal al servidor y ejecutalo una vez:

   ```php
   <?php
   echo password_hash('TuContraseña', PASSWORD_DEFAULT);
   ```

2. Copiá el hash generado y ejecutá:

   ```sql
   INSERT INTO usuario (email, password) VALUES ('admin@tudominio.com', 'hash_generado');
   ```

3. **Borrá el script temporal** del servidor.

> Los dumps incluyen un usuario de prueba. No lo uses en producción, creá uno nuevo con una contraseña segura.
