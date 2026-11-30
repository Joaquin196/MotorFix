<?php
// Carga obligatoriamente el modelo de Factura
require_once "../models/Factura.php";

class factura_controller {
    
    // Método para listar todas las facturas
    public function listar() {
        $facturaModel = new Factura();
        return $facturaModel->obtenerFacturas();
    }

    // Método para guardar la factura principal y sus detalles asociados
    public function guardar($id_cita, $iva, $total, $detalles) {
        $facturaModel = new Factura();
        
        // 1. Creamos la factura principal y obtenemos su ID generado
        $id_factura = $facturaModel->crearFactura($id_cita, $iva, $total);
        
        if ($id_factura) {
            // 2. Recorremos el array de detalles/líneas y los insertamos uno a uno
            foreach ($detalles as $detalle) {
                $facturaModel->agregarDetalle(
                    $id_factura,
                    $detalle['tipo'] ?? 'Servicio',
                    $detalle['descripcion'] ?? '',
                    $detalle['cantidad'] ?? 1,
                    $detalle['precio_unitario'] ?? 0,
                    $detalle['mecanico_dni'] ?? null
                );
            }
            return true;
        }
        
        return false;
    }

    // Método para obtener las citas disponibles para facturar
    public function listarCitas() {
        $sql = "SELECT c.id, c.fecha_hora, cl.nombre AS cliente, v.marca, v.modelo 
                FROM citas c 
                LEFT JOIN clientes cl ON c.cliente_dni = cl.dni 
                LEFT JOIN vehiculos v ON c.matricula_vehiculo = v.matricula";
        $stmt = $this->conexion->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

// Puente AJAX para comunicar con el frontend (HTML/JS)
if (isset($_GET['accion'])) {
    header('Content-Type: application/json; charset=utf-8');
    $controller = new factura_controller();

    switch ($_GET['accion']) {
        case 'listar':
            echo json_encode($controller->listar());
            break;

        case 'crear':
            // Leemos el JSON enviado por fetch desde el formulario
            $json = file_get_contents('php://input');
            $data = json_decode($json, true);

            $id_cita = $data['id_cita'] ?? null;
            $iva = $data['iva'] ?? 21.00;
            $total = $data['total'] ?? 0;
            $detalles = $data['detalles'] ?? []; // Array con las líneas de la factura

            if ($id_cita && !empty($total)) {
                $resultado = $controller->guardar($id_cita, $iva, $total, $detalles);
                if ($resultado) {
                    echo json_encode(['success' => true]);
                } else {
                    echo json_encode(['success' => false, 'msg' => 'Error al guardar la factura en la base de datos']);
                }
            } else {
                echo json_encode(['success' => false, 'msg' => 'Faltan datos obligatorios (Cita o Total)']);
            }
            break;

        case 'listar_citas':
            $conexion = Conexion::obtenerInstancia();
            $sql = "SELECT c.id, c.fecha_hora, cl.nombre AS cliente FROM citas c LEFT JOIN clientes cl ON c.cliente_dni = cl.dni";
            $stmt = $conexion->prepare($sql);
            $stmt->execute();
            echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
            break;
            
        default:
            echo json_encode(['success' => false, 'msg' => 'Acción no válida']);
            break;
    }
    exit;
}