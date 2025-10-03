-- Base de datos para Sistema de Asistencias Biométricas
CREATE DATABASE IF NOT EXISTS asistencias_biometricas;
USE asistencias_biometricas;

-- Tabla de empleados
CREATE TABLE employees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employee_code VARCHAR(20) UNIQUE NOT NULL,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE,
    phone VARCHAR(20),
    department VARCHAR(50),
    position VARCHAR(50),
    fingerprint_id VARCHAR(255) UNIQUE,
    fingerprint_data TEXT,
    fingerprint_registered BOOLEAN DEFAULT FALSE,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabla de asistencias
CREATE TABLE attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employee_id INT NOT NULL,
    date DATE NOT NULL,
    time TIME NOT NULL,
    type ENUM('entry', 'exit') NOT NULL,
    method ENUM('fingerprint', 'manual', 'card') DEFAULT 'fingerprint',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE CASCADE,
    INDEX idx_employee_date (employee_id, date),
    INDEX idx_date (date)
);

-- Tabla de configuración del sistema
CREATE TABLE system_config (
    id INT AUTO_INCREMENT PRIMARY KEY,
    config_key VARCHAR(50) UNIQUE NOT NULL,
    config_value TEXT,
    description VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insertar configuraciones iniciales
INSERT INTO system_config (config_key, config_value, description) VALUES
('work_start_time', '08:00:00', 'Hora de inicio de jornada laboral'),
('work_end_time', '17:00:00', 'Hora de fin de jornada laboral'),
('late_tolerance', '15', 'Tolerancia de retraso en minutos'),
('company_name', 'Mi Empresa', 'Nombre de la empresa');

-- Insertar empleados de ejemplo
INSERT INTO employees (employee_code, name, email, department, position) VALUES
('EMP001', 'Juan Pérez', 'juan.perez@empresa.com', 'Administración', 'Gerente'),
('EMP002', 'María García', 'maria.garcia@empresa.com', 'Ventas', 'Vendedora'),
('EMP003', 'Carlos López', 'carlos.lopez@empresa.com', 'IT', 'Desarrollador'),
('EMP004', 'Ana Martínez', 'ana.martinez@empresa.com', 'RRHH', 'Analista');

-- Vista para reportes de asistencia
CREATE VIEW attendance_report AS
SELECT 
    a.id,
    a.date,
    a.time,
    a.type,
    e.employee_code,
    e.name as employee_name,
    e.department,
    e.position,
    CASE 
        WHEN a.type = 'entry' AND a.time > '08:15:00' THEN 'Tarde'
        WHEN a.type = 'exit' AND a.time < '17:00:00' THEN 'Salida Temprana'
        ELSE 'Normal'
    END as status
FROM attendance a
JOIN employees e ON a.employee_id = e.id
ORDER BY a.date DESC, a.time DESC;