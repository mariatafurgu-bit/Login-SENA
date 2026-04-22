# Evidencia GA7-220501096-AA5-EV01

Proyecto de servicio web para registro e inicio de sesion con PHP, MySQL, HTML y CSS.

## Funcionalidades

- Registro de usuario con campos:
  - nombre de usuario
  - nombre
  - apellido
  - correo
  - telefono
  - contrasena
  - confirmar contrasena
- Validacion para impedir usuarios duplicados.
- Inicio de sesion con mensaje de autenticacion satisfactoria o error en la autenticacion.
- API en PHP (respuestas JSON) y frontend en HTML/CSS.

## Estructura del proyecto

- `api/register.php`: endpoint de registro
- `api/login.php`: endpoint de autenticacion
- `config/database.php`: conexion PDO a MySQL
- `database/schema.sql`: script de base de datos
- `public/index.php`: interfaz de usuario
- `public/assets/style.css`: estilos

## Configuracion

1. Crear la base de datos y tabla ejecutando `database/schema.sql` en MySQL.
2. Revisar credenciales de MySQL en `config/database.php`.
3. Iniciar servidor local dentro de la carpeta del proyecto:

```bash
php -S localhost:8000 -t public
```

4. Abrir en navegador:

```text
http://localhost:8000
```

## Versionamiento (Git)

Comandos usados/recomendados:

```bash
git init
git add .
git commit -m "feat: evidencia AA5 EV01 registro y login"
```

## Entrega de evidencia

Comprimir la carpeta con el formato solicitado:

```text
NOMBRE_APELLIDO_AA5_EV01.zip
```

Debe incluir:

- Archivos del proyecto.
- Archivo con el enlace del repositorio (`ENLACE_REPOSITORIO.txt`).
