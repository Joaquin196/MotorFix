<?php
// Carga obligatoriamente el archivo de conexión.
require_once __DIR__ . '/../config/conexion.php'; 

class Factura {
    // Variable privada con tipado estricto para la conexión PDO
    private ?PDO $conexion;

    public function __construct() {
        // Usamos obtenerInstancia() para mantener el patrón Singleton igual que en el modelo Cliente
        $this->conexion = Conexion::obtenerInstancia();
    }

    // Método para listar todas las facturas del taller
    public function obtenerFacturas() {
        $sql = "SELECT f.*, c.id AS cita_id FROM facturas f LEFT JOIN citas c ON f.id_cita = c.id";
        $stmt = $this->conexion->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Método para obtener una factura específica por su ID junto con sus detalles
    public function obtenerFacturaPorId($id) {
        $sql = "SELECT * FROM facturas WHERE id = ?";
        $stmt = $this->conexion->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Método para crear una nueva factura principal adaptado a tus columnas reales
    public function crearFactura($id_cita, $iva, $total) {
        $sql = "INSERT INTO facturas (id_cita, iva, total) VALUES (?, ?, ?)";
        $stmt = $this->conexion->prepare($sql);
        
        if ($stmt->execute([$id_cita, $iva, $total])) {
            // Devolvemos el ID de la factura recién creada para poder asociarle los detalles después
            return $this->conexion->lastInsertId();
        }
        return false;
    }

    // Método para insertar las líneas de detalle de la factura
    public function agregarDetalle($id_factura, $tipo, $descripcion, $cantidad, $precio_unitario, $mecanico_dni) {
        $sql = "INSERT INTO factura_detalles (id_factura, tipo, descripcion, cantidad, precio_unitario, mecanico_dni) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->conexion->prepare($sql);
        return $stmt->execute([$id_factura, $tipo, $descripcion, $cantidad, $precio_unitario, $mecanico_dni]);
    }
}