<?php
require_once "../config/conexion.php";

class Taller {
    private $conexion;

    public function __construct() {
        $this->conexion = Conexion::obtenerInstancia();
    }

    // Obtener trabajos/citas en el taller
    public function obtenerTrabajos() {
        $sql = "SELECT c.id, c.fecha_hora, c.estado, c.observaciones, 
                       cl.nombre AS cliente, v.matricula, v.marca, v.modelo
                FROM citas c
                LEFT JOIN clientes cl ON c.cliente_dni = cl.dni
                LEFT JOIN vehiculos v ON c.matricula_vehiculo = v.matricula
                ORDER BY c.fecha_hora ASC";
        $stmt = $this->conexion->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Obtener lista de mecánicos para identificar quién imputa
    public function obtenerMecanicos() {
        $sql = "SELECT dni, nombre, tarifa_hora FROM mecanicos";
        $stmt = $this->conexion->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Cambiar estado de la cita (Ej: 'En curso', 'Finalizada')
    public function actualizarEstadoCita($id_cita, $nuevo_estado) {
        $sql = "UPDATE citas SET estado = ? WHERE id = ?";
        $stmt = $this->conexion->prepare($sql);
        return $stmt->execute([$nuevo_estado, $id_cita]);
    }

    // Imputar horas o piezas a una cita
    public function imputarTrabajo($id_cita, $mecanico_dni, $tipo, $descripcion, $cantidad, $precio_unitario) {
        try {
            $this->conexion->beginTransaction();

            // 1. Comprobar si ya existe una factura asociada a esta cita
            $sqlCheck = "SELECT id FROM facturas WHERE id_cita = ? LIMIT 1";
            $stmtCheck = $this->conexion->prepare($sqlCheck);
            $stmtCheck->execute([$id_cita]);
            $factura = $stmtCheck->fetch(PDO::FETCH_ASSOC);

            if ($factura) {
                $id_factura = $factura['id'];
            } else {
                // Si no existe factura aún, creamos una abierta con total 0 e IVA 21
                $sqlFac = "INSERT INTO facturas (id_cita, iva, total) VALUES (?, 21.00, 0.00)";
                $stmtFac = $this->conexion->prepare($sqlFac);
                $stmtFac->execute([$id_cita]);
                $id_factura = $this->conexion->lastInsertId();
            }

            // 2. Insertar el detalle (Mano de obra o Pieza)
            $sqlDet = "INSERT INTO factura_detalles (id_factura, tipo, descripcion, cantidad, precio_unitario, mecanico_dni) 
                       VALUES (?, ?, ?, ?, ?, ?)";
            $stmtDet = $this->conexion->prepare($sqlDet);
            $stmtDet->execute([$id_factura, $tipo, $descripcion, $cantidad, $precio_unitario, $mecanico_dni]);

            // 3. Recalcular el total de la factura sumando todos sus detalles + IVA
            $sqlSum = "SELECT SUM(cantidad * precio_unitario) AS base FROM factura_detalles WHERE id_factura = ?";
            $stmtSum = $this->conexion->prepare($sqlSum);
            $stmtSum->execute([$id_factura]);
            $base = $stmtSum->fetch(PDO::FETCH_ASSOC)['base'] ?? 0;

            $totalConIva = $base * 1.21;
            $sqlUpd = "UPDATE facturas SET total = ? WHERE id = ?";
            $stmtUpd = $this->conexion->prepare($sqlUpd);
            $stmtUpd->execute([$totalConIva, $id_factura]);

            $this->conexion->commit();
            return true;
        } catch (Exception $e) {
            $this->conexion->rollBack();
            return false;
        }
    }
}