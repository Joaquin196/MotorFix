<?php
// Iniciamos sesión para poder guardar los datos del usuario logueado
session_start();

// Carga obligatoriamente el archivo de conexión y el modelo Usuario
require_once "../models/usuario.php";

class usuario_controller {
    // Método para registrar un nuevo usuario
    public function registrar($email, $password) {
        $usuarioModel = new Usuario();
        $resultado = $usuarioModel->registrarUsuario($email, $password);
        return $resultado;
    }

    // Método para verificar el login de un usuario
    public function login($email, $password) {
        $usuarioModel = new Usuario();
        // Llamamos al modelo para que nos devuelva los datos del usuario (incluyendo el rol)
        $resultado = $usuarioModel->verificarLogin($email, $password);
        return $resultado;
    }
}

// Puente AJAX para conectar con las vistas JS
if (isset($_GET['accion'])) {
    header('Content-Type: application/json; charset=utf-8');
    $controller = new usuario_controller();
    $accion = $_GET['accion'];

    if ($accion === 'login') {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        
        // $resultado ahora debería devolver el array del usuario (con email, rol, etc.) si las credenciales son correctas
        $usuario = $controller->login($email, $password);
        
        if ($usuario) {
            // Guardamos los datos en la sesión de PHP
            $_SESSION['user'] = $usuario['email'] ?? $email;
            $_SESSION['rol'] = $usuario['rol'] ?? 'mecanico'; // Por seguridad, si no tiene rol asignado, por defecto mecánico

            echo json_encode([
                'success' => true, 
                'rol' => $_SESSION['rol'], // Enviamos el rol al JS para decidir la redirección
                'mensaje' => '¡Login exitoso!'
            ]);
        } else {
            echo json_encode([
                'success' => false, 
                'mensaje' => 'Correo o contraseña incorrectos.'
            ]);
        }
        exit;
    }

    if ($accion === 'registrar') {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        
        $resultado = $controller->registrar($email, $password);
        
        if ($resultado) {
            echo json_encode(['success' => true, 'mensaje' => '¡Usuario registrado con éxito!']);
        } else {
            echo json_encode(['success' => false, 'mensaje' => 'Hubo un error al registrar el usuario.']);
        }
        exit;
    }

    if ($accion === 'verificar') {
        if (isset($_SESSION['user']) && isset($_SESSION['rol'])) {
            echo json_encode([
                'logged' => true,
                'email' => $_SESSION['user'],
                'rol' => $_SESSION['rol']
            ]);
        } else {
            echo json_encode(['logged' => false]);
        }
        exit;
    }

    if ($accion === 'logout') {
        session_destroy();
        echo json_encode(['success' => true]);
        exit;
    }
}