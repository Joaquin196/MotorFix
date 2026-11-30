document.addEventListener("DOMContentLoaded", () => {
    cargarClientes();
});

function cargarClientes() {
    fetch('../controllers/cliente_controller.php?accion=listar')
        .then(response => response.json())
        .then(data => {
            const tbody = document.querySelector("#tabla-clientes tbody");
            tbody.innerHTML = ""; 

            if (data && data.length > 0) {
                data.forEach(cliente => {
                    const tr = document.createElement("tr");
                    tr.innerHTML = `
                        <td>${cliente.dni}</td>
                        <td>${cliente.nombre}</td>
                        <td>${cliente.email || 'N/D'}</td>
                        <td>${cliente.telefono}</td>
                        <td class="acciones-links">
                            <a href="#" onclick="event.preventDefault(); editarCliente('${cliente.dni}', '${cliente.nombre}', '${cliente.telefono}', '${cliente.email}')">Editar</a>
                            <a href="#" style="color: #f87171;" onclick="event.preventDefault(); eliminarCliente('${cliente.dni}')">Eliminar</a>
                        </td>
                    `;
                    tbody.appendChild(tr);
                });
            } else {
                tbody.innerHTML = `<tr><td colspan="5" class="no-data">No hay clientes registrados en el sistema.</td></tr>`;
            }
        })
        .catch(error => console.error("Error al cargar los clientes:", error));
}

function eliminarCliente(dni) {
    if (!dni || dni.trim() === '') {
        alert("Este cliente no tiene un DNI válido para ser eliminado.");
        return;
    }

    if (!confirm(`¿Estás seguro de que deseas eliminar al cliente con DNI ${dni}?`)) return;

    fetch(`../controllers/cliente_controller.php?accion=eliminar&dni=${dni}`)
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                alert("Cliente eliminado correctamente.");
                cargarClientes();
            } else {
                alert("No se puede eliminar el cliente porque tiene vehículos o citas asociadas en el sistema.");
            }
        })
        .catch(err => console.error("Error:", err));
}

function editarCliente(dni) {
    // Redirige a la página de edición con el DNI en la URL
    window.location.href = `editar_cliente.html?dni=${dni}`;
}