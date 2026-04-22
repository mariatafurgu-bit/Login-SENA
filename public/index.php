<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Evidencia AA5 EV01 - Registro e Inicio de Sesion</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;700&family=Literata:opsz,wght@7..72,500;7..72,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <main class="app-shell">
        <section class="panel">
            <h1>Servicio Web de Autenticacion</h1>
            <p class="subtitle">Evidencia GA7-220501096-AA5-EV01</p>

            <div class="switcher">
                <button id="btnShowLogin" class="switcher-btn active" type="button">Iniciar sesion</button>
                <button id="btnShowRegister" class="switcher-btn" type="button">Registrar</button>
            </div>

            <div id="feedback" class="feedback" aria-live="polite"></div>

            <form id="loginForm" class="form-card visible">
                <h2>Login</h2>
                <label for="loginUsername">Usuario</label>
                <input id="loginUsername" name="username" type="text" required>

                <label for="loginPassword">Contrasena</label>
                <input id="loginPassword" name="password" type="password" required>

                <button type="submit" class="primary-btn">Entrar</button>
            </form>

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
        const loginForm = document.getElementById('loginForm');
        const registerForm = document.getElementById('registerForm');
        const btnShowLogin = document.getElementById('btnShowLogin');
        const btnShowRegister = document.getElementById('btnShowRegister');
        const feedback = document.getElementById('feedback');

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

        registerForm.addEventListener('submit', async (event) => {
            event.preventDefault();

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
                const response = await fetch('../api/register.php', {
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
                setFeedback('No se pudo conectar con el servicio de registro.', 'error');
            }
        });

        loginForm.addEventListener('submit', async (event) => {
            event.preventDefault();

            const payload = {
                username: document.getElementById('loginUsername').value.trim(),
                password: document.getElementById('loginPassword').value,
            };

            try {
                const response = await fetch('../api/login.php', {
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
                setFeedback('No se pudo conectar con el servicio de login.', 'error');
            }
        });
    </script>
</body>
</html>
