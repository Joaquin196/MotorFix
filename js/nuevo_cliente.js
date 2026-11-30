document.addEventListener("DOMContentLoaded", () => {
    const form = document.getElementById("formNuevoCliente");

    form.addEventListener("submit", async (e) => {
        e.preventDefault();

        const datos = {
            dni: document.getElementById("dni").value,
            nombre: document.getElementById("nombre").value,
            telefono: document.getElementById("telefono").value
        };

        try {
            const respuesta = await fetch('../controllers/cliente_controller.php?accion=crear', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(datos)
            });

            const resultado = await respuesta.json();

            if (resultado.success) {
                alert("¡Cliente registrado con éxito!");
                window.location.href = 'listar_clientes.html';
            } else {
                // Busca si viene 'msg', 'mensaje', 'error', o muestra un texto por defecto
                const mensajeError = resultado.msg || resultado.mensaje || resultado.error || "Error desconocido en el servidor";
                alert("Error: " + mensajeError);
            }
        } catch (error) {
            console.error("Error en la petición:", error);
            alert("Hubo un error de conexión con el servidor.");
        }
    });
});