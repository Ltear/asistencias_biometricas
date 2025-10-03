<?php
/**
 * Modelo de Empleado
 */

class Employee extends Model {
    protected $table = 'employees';
    
    public function findByFingerprintId($fingerprintId) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE fingerprint_id = ?");
        $stmt->execute([$fingerprintId]);
        return $stmt->fetch();
    }
    
    public function registerFingerprint($employeeId, $fingerprintData) {
        $stmt = $this->db->prepare("UPDATE {$this->table} SET fingerprint_data = ?, fingerprint_registered = 1 WHERE id = ?");
        return $stmt->execute([$fingerprintData, $employeeId]);
    }
    
    public function getActiveEmployees() {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE status = 'active' ORDER BY name");
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
?>