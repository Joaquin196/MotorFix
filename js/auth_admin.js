document.addEventListener("DOMContentLoaded", async () => {
    try {
        const res = await fetch('../controllers/usuario_controller.php?accion=verificar');
        const session = await res.json();

        // 1. Si no hay sesión iniciada, fuera al login
        if (!session.logged) {
            alert("Debes iniciar sesión para acceder.");
            window.location.href = 'login.html';
            return;
        }

        // 2. Si no es administrador, fuera a su panel correspondiente
        if (session.rol !== 'admin') {
            alert("Acceso denegado. Zona exclusiva para administradores.");
            window.location.href = 'panel_mecanico.html'; // Cambia esto por la vista que usen los usuarios normales
        }
    } catch (error) {
        console.error("Error verificando sesión:", error);
        window.location.href = 'login.html';
    }
});