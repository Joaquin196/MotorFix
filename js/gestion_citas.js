document.addEventListener("DOMContentLoaded", () => {
    const tablaCitasBody = document.getElementById("tabla-citas-body");

    // 1. Función para pedir todas las citas al controlador PHP y pintarlas
    async function cargarCitas() {
        try {
            const response = await fetch("../controllers/cita_controller.php?accion=listar");
            const resultado = await response.json();

            tablaCitasBody.innerHTML = ""; // Limpiamos la tabla antes de pintar

            const citas = Array.isArray(resultado) ? resultado : resultado.data;

            if (!citas || citas.length === 0) {
                tablaCitasBody.innerHTML = `<tr><td colspan="7" style="text-align:center;">No hay citas registradas.</td></tr>`;
                return;
            }

            citas.forEach(cita => {
                const fila = document.createElement("tr");

                // Usamos los nombres exactos de tus columnas en la BBDD
                fila.innerHTML = `
                    <td>${cita.id}</td>
                    <td>${cita.cliente_dni}</td>
                    <td>${cita.matricula_vehiculo}</td>
                    <td>${cita.fecha_hora}</td>
                    <td>${cita.observaciones ?? 'Sin motivo'}</td>
                    <td><strong>${cita.estado}</strong></td>
                    <td>
                        <button class="btn-aprobar" data-id="${cita.id}">Aprobar</button>
                        <button class="btn-rechazar" data-id="${cita.id}">Rechazar</button>
                    </td>
                `;

                tablaCitasBody.appendChild(fila);
            });

            asignarEventosBotones();

        } catch (error) {
            console.error("Error al cargar las citas:", error);
            tablaCitasBody.innerHTML = `<tr><td colspan="7" style="text-align:center;">Error al conectar con el servidor.</td></tr>`;
        }
    }

    // 2. Función para cambiar el estado de la cita (Aprobar / Rechazar)
    async function cambiarEstadoCita(idCita, nuevoEstado) {
        const formData = new FormData();
        formData.append("id", idCita);
        formData.append("estado", nuevoEstado);

        try {
            const response = await fetch("../controllers/cita_controller.php?accion=actualizarEstado", {
                method: "POST",
                body: formData
            });

            const resultado = await response.json();

            if (resultado.status === "success") {
                cargarCitas(); // Recargamos la tabla para ver el cambio al instante
            } else {
                alert("Error: " + resultado.message);
            }
        } catch (error) {
            console.error("Error al actualizar la cita:", error);
            alert("No se pudo actualizar el estado de la cita.");
        }
    }

    // 3. Asignar los clics a los botones dinámicos de cada fila
    function asignarEventosBotones() {
        document.querySelectorAll(".btn-aprobar").forEach(boton => {
            boton.addEventListener("click", () => {
                const id = boton.getAttribute("data-id");
                cambiarEstadoCita(id, "Confirmada");
            });
        });

        document.querySelectorAll(".btn-rechazar").forEach(boton => {
            boton.addEventListener("click", () => {
                const id = boton.getAttribute("data-id");
                cambiarEstadoCita(id, "Cancelada");
            });
        });
    }

    // Arrancamos cargando las citas nada más abrir la página
    cargarCitas();
});