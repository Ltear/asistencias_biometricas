/**
 * API para Lector de Huellas Dactilares
 * Compatible con Windows Hello y lectores USB genéricos
 */

class FingerprintReader {
    constructor() {
        this.isSupported = this.checkSupport();
        this.isReading = false;
    }
    
    // Verificar soporte del navegador para Web Authentication API
    checkSupport() {
        return !!(navigator.credentials && navigator.credentials.create);
    }
    
    // Registrar nueva huella digital
    async registerFingerprint(userId) {
        if (!this.isSupported) {
            throw new Error('Autenticación biométrica no soportada en este navegador');
        }
        
        try {
            const credential = await navigator.credentials.create({
                publicKey: {
                    challenge: new Uint8Array(32),
                    rp: {
                        name: "Sistema de Asistencias",
                        id: window.location.hostname,
                    },
                    user: {
                        id: new TextEncoder().encode(userId),
                        name: `user_${userId}`,
                        displayName: `Usuario ${userId}`,
                    },
                    pubKeyCredParams: [{alg: -7, type: "public-key"}],
                    authenticatorSelection: {
                        authenticatorAttachment: "platform",
                        userVerification: "required"
                    },
                    timeout: 60000,
                    attestation: "direct"
                }
            });
            
            return {
                id: credential.id,
                rawId: this.arrayBufferToBase64(credential.rawId),
                response: {
                    attestationObject: this.arrayBufferToBase64(credential.response.attestationObject),
                    clientDataJSON: this.arrayBufferToBase64(credential.response.clientDataJSON)
                }
            };
        } catch (error) {
            throw new Error(`Error al registrar huella: ${error.message}`);
        }
    }
    
    // Autenticar huella digital existente
    async authenticateFingerprint(credentialId) {
        if (!this.isSupported) {
            throw new Error('Autenticación biométrica no soportada en este navegador');
        }
        
        try {
            const credential = await navigator.credentials.get({
                publicKey: {
                    challenge: new Uint8Array(32),
                    allowCredentials: [{
                        id: this.base64ToArrayBuffer(credentialId),
                        type: 'public-key'
                    }],
                    userVerification: "required",
                    timeout: 30000
                }
            });
            
            return {
                id: credential.id,
                rawId: this.arrayBufferToBase64(credential.rawId),
                response: {
                    authenticatorData: this.arrayBufferToBase64(credential.response.authenticatorData),
                    clientDataJSON: this.arrayBufferToBase64(credential.response.clientDataJSON),
                    signature: this.arrayBufferToBase64(credential.response.signature)
                }
            };
        } catch (error) {
            throw new Error(`Error en autenticación: ${error.message}`);
        }
    }
    
    // Leer huella para asistencia (método simplificado)
    async readFingerprintForAttendance() {
        if (this.isReading) {
            throw new Error('Ya se está leyendo una huella digital');
        }
        
        this.isReading = true;
        
        try {
            // Para lectores USB genéricos, usamos Web Authentication API
            const credential = await navigator.credentials.get({
                publicKey: {
                    challenge: new Uint8Array(32),
                    userVerification: "required",
                    timeout: 15000
                }
            });
            
            // Generar hash único de la huella
            const fingerprintHash = await this.generateFingerprintHash(credential);
            
            return fingerprintHash;
        } catch (error) {
            throw new Error(`Error al leer huella: ${error.message}`);
        } finally {
            this.isReading = false;
        }
    }
    
    // Generar hash único de la huella digital
    async generateFingerprintHash(credential) {
        const data = credential.rawId + credential.response.signature;
        const encoder = new TextEncoder();
        const dataBuffer = encoder.encode(data);
        const hashBuffer = await crypto.subtle.digest('SHA-256', dataBuffer);
        return this.arrayBufferToBase64(hashBuffer);
    }
    
    // Utilidades de conversión
    arrayBufferToBase64(buffer) {
        const bytes = new Uint8Array(buffer);
        let binary = '';
        for (let i = 0; i < bytes.byteLength; i++) {
            binary += String.fromCharCode(bytes[i]);
        }
        return window.btoa(binary);
    }
    
    base64ToArrayBuffer(base64) {
        const binary = window.atob(base64);
        const bytes = new Uint8Array(binary.length);
        for (let i = 0; i < binary.length; i++) {
            bytes[i] = binary.charCodeAt(i);
        }
        return bytes.buffer;
    }
}

// Instancia global del lector
const fingerprintReader = new FingerprintReader();

// Función para registrar asistencia con huella
async function registerAttendanceWithFingerprint() {
    const statusDiv = document.getElementById('fingerprint-status');
    const resultDiv = document.getElementById('attendance-result');
    
    try {
        statusDiv.innerHTML = '<div class="alert alert-info">Coloque su dedo en el lector...</div>';
        
        // Leer huella digital
        const fingerprintData = await fingerprintReader.readFingerprintForAttendance();
        
        statusDiv.innerHTML = '<div class="alert alert-warning">Procesando...</div>';
        
        // Enviar al servidor
        const response = await fetch('index.php?controller=attendance&action=processFingerprint', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `fingerprint_data=${encodeURIComponent(fingerprintData)}`
        });
        
        const result = await response.json();
        
        if (result.success) {
            statusDiv.innerHTML = '<div class="alert alert-success">¡Huella leída correctamente!</div>';
            resultDiv.innerHTML = `
                <div class="alert alert-success">
                    <h4>Asistencia Registrada</h4>
                    <p><strong>Empleado:</strong> ${result.employee.name}</p>
                    <p><strong>Tipo:</strong> ${result.type === 'entry' ? 'Entrada' : 'Salida'}</p>
                    <p><strong>Hora:</strong> ${result.time}</p>
                </div>
            `;
        } else {
            statusDiv.innerHTML = `<div class="alert alert-danger">${result.message}</div>`;
        }
        
    } catch (error) {
        statusDiv.innerHTML = `<div class="alert alert-danger">Error: ${error.message}</div>`;
    }
}