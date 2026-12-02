# CineNocturno

Proyecto escolar de películas. La carpeta raíz conserva el sitio estático HTML, CSS y JavaScript. La aplicación conectada a MySQL está en `php-app/`.

## Preparar la base de datos

En phpMyAdmin, crea y selecciona una base llamada `cinenocturno` en XAMPP (o selecciona la base que te proporcione el hosting). Importa estos archivos en este orden:

1. `php-app/sql/cinenocturno.sql` crea las tablas `usuarios` y `peliculas` dentro de la base seleccionada.
2. `php-app/sql/catalogo_inicial.sql` carga las 32 películas de ejemplo. Se puede importar de nuevo sin duplicar títulos.

El archivo de estructura no crea ni selecciona una base de datos, porque en muchos hostings el nombre ya viene asignado.

## Ejecutar en XAMPP

1. Inicia Apache y MySQL.
2. Prepara la base con los pasos anteriores.
3. Coloca la carpeta `CineNocturno` dentro de `C:\xampp\htdocs` (o la carpeta `htdocs` de tu instalación).
4. Abre `http://localhost/CineNocturno/`.
5. En la base local ya preparada, entra con la cuenta administradora existente. Para una instalación nueva, crea primero una cuenta desde **Crear cuenta** y luego promuévela una vez en phpMyAdmin con `UPDATE usuarios SET rol = 'admin' WHERE correo = 'TU_CORREO';`.
6. En el menú de administración puedes crear, consultar, editar y borrar películas. El panel usa PDO, sentencias preparadas, validación, Summernote Lite, AJAX y SweetAlert2.

El catálogo local contiene 32 películas. Las favoritas se guardan en el navegador con `localStorage`. El formulario de contacto es una demostración: valida los campos y muestra una respuesta, pero no envía ni guarda mensajes.

## Publicar PHP y MySQL

Netlify puede publicar el sitio estático, pero no ejecuta esta aplicación PHP como un servidor PHP tradicional. Para publicar la versión completa, usa un hosting que admita PHP 8, PDO MySQL, `fileinfo`, `mbstring`, sesiones, MySQL/MariaDB y escritura en `php-app/uploads/`. Sube la carpeta completa del proyecto al directorio público para conservar `css/`, `img/` y `php-app/`; el archivo `.htaccess` de la raíz dirige la entrada a `index.php`. En el hosting, crea una base de datos, selecciona esa base en phpMyAdmin e importa los dos SQL anteriores, en orden. Configura estas variables en el panel del hosting:

- `DB_HOST`: servidor MySQL.
- `DB_NAME`: nombre de la base.
- `DB_USER`: usuario MySQL.
- `DB_PASS`: contraseña MySQL.

Después crea una cuenta de usuario en la app y promuévela a administradora en phpMyAdmin con la consulta anterior, sustituyendo el correo por el que registraste. No publiques las credenciales de la base en GitHub.

El hosting debe permitir archivos de al menos 5 MB y solicitudes POST de más de 10 MB para aceptar las imágenes y PDFs del panel. Prueba registro, login, permisos de usuario y admin, CRUD, carga de imagen/PDF y cierre de sesión en el dominio público antes de entregar.
