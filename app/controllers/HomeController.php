<?php
/**
 * Controlador Principal
 */

class HomeController extends Controller {
    
    public function index() {
        $attendanceModel = $this->loadModel('Attendance');
        $employeeModel = $this->loadModel('Employee');
        
        $data = [
            'todayAttendance' => $attendanceModel->getTodayAttendance(),
            'totalEmployees' => count($employeeModel->getActiveEmployees()),
            'title' => 'Dashboard - Control de Asistencias'
        ];
        
        $this->loadView('layouts/main', $data);
    }
}
?>