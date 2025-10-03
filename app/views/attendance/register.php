<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Registro de Asistencia' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="public/css/style.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h3 class="text-center">
                            <i class="fas fa-fingerprint"></i> 
                            Registro Biométrico de Asistencia
                        </h3>
                    </div>
                    <div class="card-body text-center">
                        <div class="fingerprint-scanner mb-4">
                            <div class="scanner-animation">
                                <i class="fas fa-fingerprint fa-5x text-primary"></i>
                            </div>
                        </div>
                        
                        <div id="fingerprint-status" class="mb-3">
                            <div class="alert alert-info">
                                Presione el botón para iniciar el registro
                            </div>
                        </div>
                        
                        <button id="scan-button" class="btn btn-primary btn-lg mb-3" onclick="registerAttendanceWithFingerprint()">
                            <i class="fas fa-hand-paper"></i> 
                            Registrar Asistencia
                        </button>
                        
                        <div id="attendance-result"></div>
                        
                        <div class="mt-4">
                            <a href="index.php" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Volver al Inicio
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Instrucciones -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h5>Instrucciones</h5>
                    </div>
                    <div class="card-body">
                        <ol>
                            <li>Asegúrese de que el lector de huellas esté conectado</li>
                            <li>Presione el botón "Registrar Asistencia"</li>
                            <li>Coloque su dedo en el lector cuando se le solicite</li>
                            <li>Mantenga el dedo quieto hasta que se complete la lectura</li>
                            <li>El sistema registrará automáticamente su entrada o salida</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://kit.fontawesome.com/a076d05399.js"></script>
    <script src="public/js/fingerprint.js"></script>
</body>
</html>