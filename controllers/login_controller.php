<?php
session_start();
require_once "../config/conexion.php";

header('Content-Type: application/json; charset=utf-8');

$conexion = Conexion::obtenerInstancia();
$accion = $_GET['accion'] ?? '';

if ($accion === 'login') {
    $data = json_decode(file_get_contents('php://input'), true);
    $email = $data['email'] ?? '';
    $password = $data['password'] ?? '';

    $sql = "SELECT * FROM usuarios WHERE email = :email AND password = :password";
    $stmt = $conexion->prepare($sql);
    $stmt->execute([':email' => $email, ':password' => $password]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        $_SESSION['user'] = $user['email'];
        $_SESSION['rol'] = $user['rol'];

        echo json_encode(['success' => true, 'rol' => $user['rol']]);
    } else {
        echo json_encode(['success' => false, 'msg' => 'Email o contraseña incorrectos']);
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