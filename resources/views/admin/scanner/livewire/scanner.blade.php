<div>
    <div class="scanner-container">
        {{-- ALERT --}}
        @if ($message)
            <div class="alert alert-{{ $type }} mt-3">
                {{ $message }}
            </div>
        @endif

        <div class="scanner-content">
            {{-- SCANNER SECTION --}}
            <div class="scanner-section">
                <div class="scanner-header">
                    <h1>QR Code Scanner</h1>
                    <p class="text-muted">Scan the visitor's QR Code to check in.</p>
                    <div class="alert alert-info">
                        Bertugas di: <strong id="display-activity-name">Memuat...</strong>
                    </div>
                </div>

                <div class="scanner-camera">
                    <div id="reader"></div>
                </div>

                <div class="scanner-controls">
                    <button class="btn btn-primary" onclick="startScanner()">
                        <i class="bi bi-camera"></i> Start Scan
                    </button>
                    <button class="btn btn-secondary" onclick="switchCamera()" id="switch-camera-btn" style="display: none;">
                        <i class="bi bi-arrow-repeat"></i> Switch Camera
                    </button>
                    <select class="form-select mt-2" id="camera-select" style="display: none;">
                        <option value="">Select Camera</option>
                    </select>
                </div>
            </div>

            {{-- VISITOR INFO SECTION --}}
            <div class="scanner-section">
                <div class="visitor-info">
                    <h3>Visitor Information</h3>
                    <div class="visitor-details">
                        @if(isset($scanData))
                            <div class="visitor-detail-item">
                                <i class="bi bi-person"></i>
                                <span>Nama:</span>
                                <strong>{{ $scanData['visitor_name'] }}</strong>
                            </div>
                            <div class="visitor-detail-item">
                            <i class="bi bi-archive"></i>
                                <span>Tiket:</span>
                                <strong>{{ $scanData['product_name'] }}</strong>
                            </div>
                            <div class="visitor-detail-item">
                                <i class="bi bi-clock"></i>
                                <span>Check-in:</span>
                                <strong>{{ $scanData['checkin_time'] }}</strong>
                            </div>
                        @else
                            <div class="text-center text-muted">
                                <i class="bi bi-qr-code" style="font-size: 3rem;"></i>
                                <p class="mt-3">Scan the QR Code to view visitor information</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- BEEP AUDIO --}}
    <audio id="beep-sound" src="{{ asset('sounds/beep.mp3') }}"></audio>

    <script>
        let html5QrCode;
        let scannerReady = false;
        let lastScanned = null;
        let lastScannedTime = 0;
        let currentCameraId = null;
        let availableCameras = [];
        let currentCameraIndex = 0;

        const qrCodeSuccessCallback = (decodedText) => {
            const now = new Date().getTime();

            const activityId = localStorage.getItem('selected_activity_id');

            if (decodedText === lastScanned && now - lastScannedTime < 3000) return;

            lastScanned = decodedText;
            lastScannedTime = now;

            scannerReady = false;
            html5QrCode.stop().then(() => {
                Livewire.emit('qrScanned', decodedText, activityId);
            }).catch(err => console.error("Stop error:", err));
        };

        async function startScanner() {
            html5QrCode = new Html5Qrcode("reader");
            
            try {
                // Get available cameras
                availableCameras = await Html5Qrcode.getCameras();
                
                if (availableCameras.length === 0) {
                    alert('No cameras found!');
                    return;
                }

                // Show camera controls if multiple cameras available
                if (availableCameras.length > 1) {
                    document.getElementById('switch-camera-btn').style.display = 'inline-block';
                    document.getElementById('camera-select').style.display = 'block';
                    
                    // Populate camera select dropdown
                    const cameraSelect = document.getElementById('camera-select');
                    cameraSelect.innerHTML = '<option value="">Select Camera</option>';
                    availableCameras.forEach((camera, index) => {
                        const option = document.createElement('option');
                        option.value = index;
                        option.textContent = camera.label || `Camera ${index + 1}`;
                        cameraSelect.appendChild(option);
                    });
                    
                    // Set default camera
                    currentCameraIndex = 0;
                    currentCameraId = availableCameras[0].id;
                } else {
                    currentCameraId = availableCameras[0].id;
                }

                await startCamera(currentCameraId);
                
                // Inisialisasi audio agar browser izinkan
                const audio = document.getElementById('beep-sound');
                audio.play().catch(() => {
                    // abaikan error awal
                });
                
            } catch (error) {
                console.error('Error starting scanner:', error);
                alert('Error starting scanner: ' + error.message);
            }
        }

        async function startCamera(cameraId) {
            if (!html5QrCode) return;
            
            try {
                // Calculate qrbox size based on container width
                const readerElement = document.getElementById('reader');
                const containerWidth = readerElement.offsetWidth;
                const qrboxSize = Math.min(containerWidth, 500); // Cap at 500px

                await html5QrCode.start(
                    cameraId,
                    { fps: 10, qrbox: qrboxSize },
                    qrCodeSuccessCallback
                );
                
                scannerReady = true;
                console.log('Camera started successfully');
                
            } catch (error) {
                console.error('Error starting camera:', error);
                throw error;
            }
        }

        async function switchCamera() {
            if (availableCameras.length <= 1) {
                alert('Only one camera available');
                return;
            }

            try {
                // Stop current camera
                if (html5QrCode && scannerReady) {
                    await html5QrCode.stop();
                    scannerReady = false;
                }

                // Switch to next camera
                currentCameraIndex = (currentCameraIndex + 1) % availableCameras.length;
                currentCameraId = availableCameras[currentCameraIndex].id;

                // Update camera select dropdown
                document.getElementById('camera-select').value = currentCameraIndex;

                // Start new camera
                await startCamera(currentCameraId);
                
                console.log('Switched to camera:', currentCameraIndex);
                
            } catch (error) {
                console.error('Error switching camera:', error);
                alert('Error switching camera: ' + error.message);
            }
        }

        // Handle camera select dropdown change
        document.addEventListener('DOMContentLoaded', function() {
            const cameraSelect = document.getElementById('camera-select');
            cameraSelect.addEventListener('change', async function() {
                if (this.value === '') return;
                
                try {
                    // Stop current camera
                    if (html5QrCode && scannerReady) {
                        await html5QrCode.stop();
                        scannerReady = false;
                    }

                    // Switch to selected camera
                    currentCameraIndex = parseInt(this.value);
                    currentCameraId = availableCameras[currentCameraIndex].id;

                    // Start new camera
                    await startCamera(currentCameraId);
                    
                    console.log('Switched to camera:', currentCameraIndex);
                    
                } catch (error) {
                    console.error('Error switching camera:', error);
                    alert('Error switching camera: ' + error.message);
                }
            });
        });

        // Beep & restart scanner
        window.addEventListener('play-beep', () => {
            const audio = document.getElementById('beep-sound');
            if (audio) {
                audio.currentTime = 0;
                audio.play().catch(err => {
                    console.warn("Audio play blocked:", err);
                });
            }

            setTimeout(() => {
                if (!scannerReady && currentCameraId && html5QrCode) {
                    const readerElement = document.getElementById('reader');
                    const containerWidth = readerElement.offsetWidth;
                    const qrboxSize = Math.min(containerWidth, 500); // Cap at 500px

                    html5QrCode.start(
                        currentCameraId,
                        { fps: 10, qrbox: qrboxSize },
                        qrCodeSuccessCallback
                    ).then(() => {
                        scannerReady = true;
                    }).catch(err => {
                        console.error("Restart error:", err);
                    });
                }
            }, 1000);
        });

        window.addEventListener('alert-shown', () => {
            setTimeout(() => {
                const alert = document.querySelector('.alert');
                if (alert) alert.remove();
            }, 10000);
        });

        document.addEventListener('DOMContentLoaded', function () {
            const activityId = localStorage.getItem('selected_activity_id');
            const activityName = localStorage.getItem('selected_activity_name');
            
            // Tampilkan nama di UI (untuk admin)
            if (activityName) {
                document.getElementById('display-activity-name').innerText = activityName;
            }

            // Kirim ID ke Livewire (untuk proses database)
            // if (activityId) {
            //     // Jika Livewire v2:
            //     console.log("Mengirim ID ke Livewire:", activityId);
            //     window.livewire.emit('setActivityFromStorage', activityId);
            //     // Jika Livewire v3 (opsional):
            //     // Livewire.dispatch('setActivityFromStorage', { id: activityId });
            // }
        });
        
    </script>
</div>
