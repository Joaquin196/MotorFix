<?php
require_once "../models/Mecanico.php";

class mecanico_controller {
    
    public function listar() {
        $mecanicoModel = new Mecanico();
        return $mecanicoModel->obtenerMecanicos();
    }

    public function crear($dni, $nombre, $especialidad, $tarifa_hora) {
        $mecanicoModel = new Mecanico();
        return $mecanicoModel->crearMecanico($dni, $nombre, $especialidad, $tarifa_hora);
    }
}

// Puente AJAX para comunicar con el frontend
if (isset($_GET['accion'])) {
    header('Content-Type: application/json; charset=utf-8');
    $controller = new mecanico_controller();

    switch ($_GET['accion']) {
        case 'listar':
            echo json_encode($controller->listar());
            break;

        case 'crear':
            $json = file_get_contents('php://input');
            $data = json_decode($json, true);

            $dni = $data['dni'] ?? null;
            $nombre = $data['nombre'] ?? null;
            $especialidad = $data['especialidad'] ?? '';
            $tarifa_hora = $data['tarifa_hora'] ?? 0;

            if ($dni && $nombre) {
                $resultado = $controller->crear($dni, $nombre, $especialidad, $tarifa_hora);
                if ($resultado) {
                    echo json_encode(['success' => true]);
                } else {
                    echo json_encode(['success' => false, 'msg' => 'Error al registrar el mecánico (¿DNI duplicado?)']);
                }
            } else {
                echo json_encode(['success' => false, 'msg' => 'Faltan datos obligatorios (DNI o Nombre)']);
            }
            break;

        default:
            echo json_encode(['success' => false, 'msg' => 'Acción no válida']);
            break;
    }
    exit;
}