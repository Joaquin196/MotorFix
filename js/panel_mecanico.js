let listaMecanicos = [];

document.addEventListener('DOMContentLoaded', () => {
    cargarDatosTaller();

    // Si cambia el mecánico o el tipo de imputación, autocompletar su tarifa/hora
    document.getElementById('mecanicoActivo').addEventListener('change', actualizarTarifaPorDefecto);
    document.getElementById('tipoImputacion').addEventListener('change', actualizarTarifaPorDefecto);

    document.getElementById('btnCancelarImputacion').addEventListener('click', () => {
        document.getElementById('panelImputacion').classList.add('oculto');
    });

    document.getElementById('formImputar').addEventListener('submit', async (e) => {
        e.preventDefault();
        const mecanicoDni = document.getElementById('mecanicoActivo').value;
        
        if (!mecanicoDni) {
            alert('Selecciona primero qué mecánico está realizando el trabajo.');
            return;
        }

        const payload = {
            id_cita: document.getElementById('imputarIdCita').value,
            mecanico_dni: mecanicoDni,
            tipo: document.getElementById('tipoImputacion').value,
            descripcion: document.getElementById('descripcionImputacion').value,
            cantidad: parseFloat(document.getElementById('cantidadImputacion').value),
            precio_unitario: parseFloat(document.getElementById('precioImputacion').value)
        };

        const res = await fetch('../controllers/taller_controller.php?accion=imputar', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        });
        const data = await res.json();

        if (data.success) {
            alert('Imputación registrada y sumada a la orden correctamente.');
            document.getElementById('formImputar').reset();
            document.getElementById('panelImputacion').classList.add('oculto');
        } else {
            alert('Error al guardar la imputación.');
        }
    });
});

async function cargarDatosTaller() {
    const res = await fetch('../controllers/taller_controller.php?accion=datos_iniciales');
    const data = await res.json();
    
    listaMecanicos = data.mecanicos;
    const selectMec = document.getElementById('mecanicoActivo');
    selectMec.innerHTML = '<option value="">-- Selecciona tu usuario --</option>';
    listaMecanicos.forEach(m => {
        selectMec.innerHTML += `<option value="${m.dni}">${m.nombre} (${m.tarifa_hora}€/h)</option>`;
    });

    const tbody = document.getElementById('tablaTrabajos');
    tbody.innerHTML = '';
    data.trabajos.forEach(t => {
        const vehiculo = t.matricula ? `${t.marca || ''} ${t.modelo || ''} (${t.matricula})` : 'Sin vehículo';
        tbody.innerHTML += `
            <tr>
                <td>#${t.id}</td>
                <td>${vehiculo}</td>
                <td>${t.cliente || 'N/A'}</td>
                <td>${t.observaciones || '-'}</td>
                <td><span class="badge estado-${t.estado.toLowerCase().replace(' ', '-')}">${t.estado}</span></td>
                <td class="acciones-cell">
                    <button class="btn-accion btn-recibir" onclick="cambiarEstado(${t.id}, 'En curso')">Recibir</button>
                    <button class="btn-accion btn-imputar" onclick="abrirImputacion(${t.id})">+ Horas/Piezas</button>
                    <button class="btn-accion btn-finalizar" onclick="cambiarEstado(${t.id}, 'Finalizada')">Finalizar</button>
                </td>
            </tr>
        `;
    });
}

async function cambiarEstado(idCita, nuevoEstado) {
    const res = await fetch('../controllers/taller_controller.php?accion=cambiar_estado', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id_cita: idCita, estado: nuevoEstado })
    });
    const data = await res.json();
    if (data.success) {
        cargarDatosTaller();
    }
}

function abrirImputacion(idCita) {
    document.getElementById('imputarIdCita').value = idCita;
    document.getElementById('spanCitaId').textContent = idCita;
    document.getElementById('panelImputacion').classList.remove('oculto');
    actualizarTarifaPorDefecto();
}

function actualizarTarifaPorDefecto() {
    const tipo = document.getElementById('tipoImputacion').value;
    const dni = document.getElementById('mecanicoActivo').value;
    const inputPrecio = document.getElementById('precioImputacion');

    if (tipo === 'Mano de obra' && dni) {
        const mec = listaMecanicos.find(m => m.dni === dni);
        if (mec) inputPrecio.value = mec.tarifa_hora;
    } else if (tipo === 'Pieza') {
        inputPrecio.value = '';
    }
}