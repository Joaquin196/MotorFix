document.addEventListener('DOMContentLoaded', async function() {
    try {
        const respuesta = await fetch('../controllers/factura_controller.php?accion=listar');
        const facturas = await respuesta.json();
        
        const tbody = document.getElementById('tablaFacturas');
        tbody.innerHTML = '';

        if (facturas.length === 0) {
            tbody.innerHTML = '<tr><td colspan="5" style="text-align: center;">No hay facturas registradas.</td></tr>';
            return;
        }

        facturas.forEach(factura => {
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>#${factura.id}</td>
                <td>${factura.id_cita}</td>
                <td>${factura.iva}%</td>
                <td>${factura.total} €</td>
                <td>${factura.fecha}</td>
            `;
            tbody.appendChild(tr);
        });

    } catch (error) {
        console.error('Error al cargar las facturas:', error);
        alert('Hubo un error al obtener el listado de facturas.');
    }
});