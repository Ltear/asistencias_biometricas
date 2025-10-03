<?php
/**
 * Controlador de Asistencias
 */

class AttendanceController extends Controller {
    
    public function index() {
        $attendanceModel = $this->loadModel('Attendance');
        
        $data = [
            'attendances' => $attendanceModel->getTodayAttendance(),
            'title' => 'Registro de Asistencias'
        ];
        
        $this->loadView('attendance/index', $data);
    }
    
    public function register() {
        $data = [
            'title' => 'Registro Biométrico de Asistencia'
        ];
        
        $this->loadView('attendance/register', $data);
    }
    
    public function processFingerprint() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $fingerprintData = $_POST['fingerprint_data'] ?? '';
            
            if (empty($fingerprintData)) {
                $this->jsonResponse(['success' => false, 'message' => 'Datos biométricos no recibidos']);
            }
            
            $employeeModel = $this->loadModel('Employee');
            $attendanceModel = $this->loadModel('Attendance');
            
            // Buscar empleado por huella digital
            $employee = $employeeModel->findByFingerprintId($fingerprintData);
            
            if (!$employee) {
                $this->jsonResponse(['success' => false, 'message' => 'Huella digital no registrada']);
            }
            
            // Verificar último registro del día
            $lastAttendance = $attendanceModel->getLastAttendance($employee['id']);
            $type = 'entry';
            
            if ($lastAttendance) {
                $type = ($lastAttendance['type'] === 'entry') ? 'exit' : 'entry';
            }
            
            // Registrar asistencia
            $success = $attendanceModel->registerAttendance($employee['id'], $type);
            
            if ($success) {
                $this->jsonResponse([
                    'success' => true, 
                    'message' => "Asistencia registrada: {$employee['name']} - " . ($type === 'entry' ? 'Entrada' : 'Salida'),
                    'employee' => $employee,
                    'type' => $type,
                    'time' => date('H:i:s')
                ]);
            } else {
                $this->jsonResponse(['success' => false, 'message' => 'Error al registrar asistencia']);
            }
        }
    }
    
    public function reports() {
        $employeeModel = $this->loadModel('Employee');
        $attendanceModel = $this->loadModel('Attendance');
        
        $startDate = $_GET['start_date'] ?? date('Y-m-01');
        $endDate = $_GET['end_date'] ?? date('Y-m-d');
        $employeeId = $_GET['employee_id'] ?? null;
        
        $data = [
            'employees' => $employeeModel->getActiveEmployees(),
            'startDate' => $startDate,
            'endDate' => $endDate,
            'selectedEmployee' => $employeeId,
            'title' => 'Reportes de Asistencia'
        ];
        
        if ($employeeId) {
            $data['attendances'] = $attendanceModel->getEmployeeAttendance($employeeId, $startDate, $endDate);
        }
        
        $this->loadView('attendance/reports', $data);
    }
}
?>