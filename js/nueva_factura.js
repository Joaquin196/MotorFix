// Cargar las citas al abrir la página para llenar el desplegable
document.addEventListener('DOMContentLoaded', async function() {
    try {
        const respuesta = await fetch('../controllers/factura_controller.php?accion=listar_citas');
        const citas = await respuesta.json();
        
        const selectCita = document.getElementById('id_cita');
        selectCita.innerHTML = '<option value="">-- Selecciona una cita --</option>';
        
        citas.forEach(cita => {
            const option = document.createElement('option');
            option.value = cita.id;
            option.textContent = `Cita #${cita.id} - ${cita.cliente || 'Cliente sin nombre'} (${cita.fecha_hora})`;
            selectCita.appendChild(option);
        });
    } catch (error) {
        console.error('Error al cargar las citas:', error);
    }
});

// El evento de envío del formulario sigue igual...
document.getElementById('formNuevaFactura').addEventListener('submit', async function(e) {
    e.preventDefault();

    const id_cita = document.getElementById('id_cita').value;
    const iva = parseFloat(document.getElementById('iva').value);
    const total = parseFloat(document.getElementById('total').value);

    const datos = {
        id_cita: id_cita,
        iva: iva,
        total: total,
        detalles: [
            {
                tipo: "Reparación",
                descripcion: "Servicio de taller mecánico asociado a la cita #" + id_cita,
                cantidad: 1,
                precio_unitario: total,
                mecanico_dni: null
            }
        ]
    };

    try {
        const respuesta = await fetch('../controllers/factura_controller.php?accion=crear', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(datos)
        });

        const resultado = await respuesta.json();

        if (resultado.success) {
            alert('¡Factura creada correctamente!');
            window.location.href = 'listar_facturas.html';
        } else {
            alert('Error: ' + (resultado.msg || 'No se pudo guardar la factura'));
        }
    } catch (error) {
        console.error('Error de red:', error);
        alert('Hubo un error de conexión con el servidor.');
    }
});