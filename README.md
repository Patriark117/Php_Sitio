# PHP Auth Project (Simple)
Proyecto básico para prácticas universitarias.

Estructura:
- index.php         -> Página de inicio (muestra si el usuario está logueado)
- login.php         -> Formulario y lógica de inicio de sesión
- register.php      -> Formulario y lógica de registro
- logout.php        -> Cierra sesión
- config.php        -> Configuración de la base de datos y conexión
- styles/style.css  -> CSS simple
- sql/schema.sql    -> SQL para crear la tabla `users`
- .gitignore        -> Ignorar archivos sensibles

**Instrucciones**
1. Edita `config.php` y coloca tus credenciales de MySQL (DB_HOST, DB_USER, DB_PASS, DB_NAME).
2. Importa `sql/schema.sql` en tu base de datos.
3. Sube la carpeta al servidor (o ejecuta con XAMPP, WAMP, LAMP).
4. Accede a `index.php`, `register.php` y `login.php`.

Seguridad:
- Se usan contraseñas hasheadas con password_hash.
- Se usan prepared statements para evitar SQL injection.
