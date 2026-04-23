<!DOCTYPE html>
<html lang="es">
<head>
    <!-- Metadatos base para codificacion y diseno responsive -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro e Inicio de Sesion</title>
    <!-- Carga de tipografias para la interfaz -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;700&family=Literata:opsz,wght@7..72,500;7..72,700&display=swap" rel="stylesheet">
    <!-- Hoja de estilos principal del frontend -->
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <!-- Contenedor principal de la aplicacion -->
    <main class="app-shell">
        <section class="panel">
            <h1>Servicio Web de Autenticacion</h1>

            <!-- Botones para alternar entre formulario de login y registro -->
            <div class="switcher">
                <button id="btnShowLogin" class="switcher-btn active" type="button">Iniciar sesion</button>
                <button id="btnShowRegister" class="switcher-btn" type="button">Registrar</button>
            </div>

            <!-- Zona de mensajes (exito/error) mostrados al usuario -->
            <div id="feedback" class="feedback" aria-live="polite"></div>

            <!-- Formulario de inicio de sesion -->
            <form id="loginForm" class="form-card visible">
                <h2>Login</h2>
                <label for="loginUsername">Usuario</label>
                <input id="loginUsername" name="username" type="text" required>

                <label for="loginPassword">Contrasena</label>
                <input id="loginPassword" name="password" type="password" required>

                <button type="submit" class="primary-btn">Entrar</button>
            </form>

            <!-- Formulario de registro de nuevo usuario -->
            <form id="registerForm" class="form-card">
                <h2>Registro</h2>
                <label for="regUsername">Nombre de usuario</label>
                <input id="regUsername" name="username" type="text" required>

                <label for="regNombre">Nombre</label>
                <input id="regNombre" name="nombre" type="text" required>

                <label for="regApellido">Apellido</label>
                <input id="regApellido" name="apellido" type="text" required>

                <label for="regCorreo">Correo</label>
                <input id="regCorreo" name="correo" type="email" required>

                <label for="regTelefono">Telefono</label>
                <input id="regTelefono" name="telefono" type="tel" required>

                <label for="regPassword">Contrasena</label>
                <input id="regPassword" name="password" type="password" required>

                <label for="regConfirmPassword">Confirmar contrasena</label>
                <input id="regConfirmPassword" name="confirm_password" type="password" required>

                <button type="submit" class="primary-btn">Crear registro</button>
            </form>
        </section>
    </main>

    <script>
        // Referencias a elementos del DOM que se usan en los eventos.
        const loginForm = document.getElementById('loginForm');
        const registerForm = document.getElementById('registerForm');
        const btnShowLogin = document.getElementById('btnShowLogin');
        const btnShowRegister = document.getElementById('btnShowRegister');
        const feedback = document.getElementById('feedback');

        // Muestra un mensaje en pantalla con estilo de exito o error.
        function setFeedback(message, type) {
            feedback.textContent = message;
            feedback.className = 'feedback ' + type;
        }

        // Muestra formulario de login o registro segun la opcion seleccionada.
        function showForm(formName) {
            const isLogin = formName === 'login';

            loginForm.classList.toggle('visible', isLogin);
            registerForm.classList.toggle('visible', !isLogin);

            btnShowLogin.classList.toggle('active', isLogin);
            btnShowRegister.classList.toggle('active', !isLogin);

            setFeedback('', '');
        }

        btnShowLogin.addEventListener('click', () => showForm('login'));
        btnShowRegister.addEventListener('click', () => showForm('register'));

        // Envia los datos del formulario de registro al endpoint de la API.
        registerForm.addEventListener('submit', async (event) => {
            event.preventDefault();

            // Arma el payload JSON con todos los campos solicitados.
            const payload = {
                username: document.getElementById('regUsername').value.trim(),
                nombre: document.getElementById('regNombre').value.trim(),
                apellido: document.getElementById('regApellido').value.trim(),
                correo: document.getElementById('regCorreo').value.trim(),
                telefono: document.getElementById('regTelefono').value.trim(),
                password: document.getElementById('regPassword').value,
                confirm_password: document.getElementById('regConfirmPassword').value,
            };

            try {
                // Llama al endpoint publico de registro.
                const response = await fetch('api/register.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(payload),
                });

                const result = await response.json();
                if (result.ok) {
                    setFeedback(result.message, 'success');
                    registerForm.reset();
                } else {
                    setFeedback(result.message, 'error');
                }
            } catch (error) {
                // Error de red o servidor no disponible.
                setFeedback('No se pudo conectar con el servicio de registro.', 'error');
            }
        });

        // Envia usuario y contrasena para validar autenticacion.
        loginForm.addEventListener('submit', async (event) => {
            event.preventDefault();

            const payload = {
                username: document.getElementById('loginUsername').value.trim(),
                password: document.getElementById('loginPassword').value,
            };

            try {
                // Llama al endpoint publico de login.
                const response = await fetch('api/login.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(payload),
                });

                const result = await response.json();
                if (result.ok) {
                    setFeedback(result.message, 'success');
                    loginForm.reset();
                } else {
                    setFeedback(result.message, 'error');
                }
            } catch (error) {
                // Error de red o servidor no disponible.
                setFeedback('No se pudo conectar con el servicio de login.', 'error');
            }
        });
    </script>
</body>
</html>
