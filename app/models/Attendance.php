<?php
/**
 * Modelo de Asistencia
 */

class Attendance extends Model {
    protected $table = 'attendance';
    
    public function registerAttendance($employeeId, $type = 'entry') {
        $data = [
            'employee_id' => $employeeId,
            'date' => date('Y-m-d'),
            'time' => date('H:i:s'),
            'type' => $type,
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        return $this->create($data);
    }
    
    public function getTodayAttendance() {
        $stmt = $this->db->prepare("
            SELECT a.*, e.name, e.employee_code 
            FROM {$this->table} a 
            JOIN employees e ON a.employee_id = e.id 
            WHERE a.date = CURDATE() 
            ORDER BY a.time DESC
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    public function getEmployeeAttendance($employeeId, $startDate, $endDate) {
        $stmt = $this->db->prepare("
            SELECT * FROM {$this->table} 
            WHERE employee_id = ? AND date BETWEEN ? AND ? 
            ORDER BY date DESC, time DESC
        ");
        $stmt->execute([$employeeId, $startDate, $endDate]);
        return $stmt->fetchAll();
    }
    
    public function getLastAttendance($employeeId, $date = null) {
        $date = $date ?? date('Y-m-d');
        $stmt = $this->db->prepare("
            SELECT * FROM {$this->table} 
            WHERE employee_id = ? AND date = ? 
            ORDER BY time DESC LIMIT 1
        ");
        $stmt->execute([$employeeId, $date]);
        return $stmt->fetch();
    }
}
?>