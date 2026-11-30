<?php
// Carga obligatoriamente el archivo de conexión y el modelo Cliente
require_once "../models/cliente.php";

class cliente_controller {
    // Método para listar todos los clientes
    public function listar() {
        $clienteModel = new Cliente();
        // Llamamos al método obtenerClientes() del modelo para obtener todos los clientes
        $clientes = $clienteModel->obtenerClientes();
        
        // Devolvemos los clientes en formato JSON para que puedan ser consumidos por el frontend
        return $clientes;
    }

    // Método para guardar un nuevo cliente
    public function guardar($dni, $nombre, $telefono, $email) {
        $clienteModel = new Cliente();
        $resultado = $clienteModel->crearCliente($dni, $nombre, $telefono, $email); // Asegúrate de que el modelo también lo reciba en este orden
        return $resultado;
    }

    // Método para obtener un cliente por su ID
    public function obtenerPorId($id) {
        $clienteModel = new Cliente();
        // Llamamos al método obtenerClientePorId() del modelo para obtener los datos de un cliente específico
        $cliente = $clienteModel->obtenerClientePorId($id);
        return $cliente;
    }

    // Método para eliminar un cliente por su ID
    public function borrar($id) {
        $clienteModel = new Cliente();
        // Llamamos al método eliminarCliente() del modelo para eliminar un cliente específico
        $resultado = $clienteModel->eliminarCliente($id);
        return $resultado;
    }

    // Método para actualizar un cliente
    public function actualizar($id, $nombre, $telefono, $email) {
        $clienteModel = new Cliente();
        $resultado = $clienteModel->actualizarCliente($id, $nombre, $telefono, $email);
        return $resultado;
    }
}

// Puente AJAX para comunicar con el html frontend
if (isset($_GET['accion'])) {
    // Establecemos el tipo de contenido como JSON para la respuesta
    header('Content-Type: application/json; charset=utf-8');
    $controller = new cliente_controller();

    switch ($_GET['accion']) {
        case 'listar': // Acción para listar todos los clientes
            echo json_encode($controller->listar());
            break;
        
        case 'crear': // Acción para registrar un nuevo cliente
            $json = file_get_contents('php://input');
            $data = json_decode($json, true);

            $dni = $data['dni'] ?? '';
            $nombre = $data['nombre'] ?? '';
            $telefono = $data['telefono'] ?? '';
            $email = $data['email'] ?? ''; 

            if (!empty($dni) && !empty($nombre)) {
                // Pasamos el $dni como primer parámetro
                $resultado = $controller->guardar($dni, $nombre, $telefono, $email);
                
                if ($resultado) {
                    echo json_encode(['success' => true]);
                } else {
                    echo json_encode(['success' => false, 'msg' => 'No se pudo guardar el cliente en la base de datos']);
                }
            } else {
                echo json_encode(['success' => false, 'msg' => 'Faltan datos obligatorios (DNI o Nombre)']);
            }
            break;

        case 'eliminar': 
            $dni = $_GET['dni'] ?? $_GET['id'] ?? null;
            
            if ($dni) {
                // ¡Aquí faltaba instanciar el modelo!
                $clienteModel = new Cliente();
                
                $resultado = $clienteModel->eliminarCliente($dni);
                echo json_encode(['success' => $resultado]);
            } else {
                echo json_encode(['success' => false, 'error' => 'DNI no proporcionado en la URL']);
            }
            break;

        case 'actualizar': 
            $json = file_get_contents('php://input');
            $data = json_decode($json, true);

            $dni = $data['dni'] ?? null;
            $nombre = $data['nombre'] ?? '';
            $telefono = $data['telefono'] ?? '';
            $email = $data['email'] ?? '';

            if ($dni && !empty($nombre)) {
                $resultado = $controller->actualizar($dni, $nombre, $telefono, $email);
                echo json_encode(['success' => $resultado]);
            } else {
                echo json_encode(['success' => false, 'error' => 'Faltan datos obligatorios']);
            }
            break;

        default:
            echo json_encode(['success' => false, 'msg' => 'Acción no válida']);
            break;
    }
    exit;
}