<?php
require_once "../models/Taller.php";

if (isset($_GET['accion'])) {
    header('Content-Type: application/json; charset=utf-8');
    $taller = new Taller();

    switch ($_GET['accion']) {
        case 'datos_iniciales':
            echo json_encode([
                'trabajos' => $taller->obtenerTrabajos(),
                'mecanicos' => $taller->obtenerMecanicos()
            ]);
            break;

        case 'cambiar_estado':
            $data = json_decode(file_get_contents('php://input'), true);
            $ok = $taller->actualizarEstadoCita($data['id_cita'], $data['estado']);
            echo json_encode(['success' => $ok]);
            break;

        case 'imputar':
            $data = json_decode(file_get_contents('php://input'), true);
            $ok = $taller->imputarTrabajo(
                $data['id_cita'],
                $data['mecanico_dni'],
                $data['tipo'],
                $data['descripcion'],
                $data['cantidad'],
                $data['precio_unitario']
            );
            echo json_encode(['success' => $ok]);
            break;

        default:
            echo json_encode(['success' => false, 'msg' => 'Acción no válida']);
            break;
    }
    exit;
}