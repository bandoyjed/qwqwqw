<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Queue System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .hero-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 80px 0;
        }
        .service-card {
            transition: transform 0.3s ease;
            cursor: pointer;
        }
        .service-card:hover {
            transform: translateY(-5px);
        }
        .queue-display {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin: 20px 0;
        }
        .notification-alert {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            min-width: 350px;
            animation: slideInRight 0.5s ease-out;
        }
        @keyframes slideInRight {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        .called-notification {
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
            border: none;
            box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
        }
        .called-notification .alert-heading {
            font-weight: bold;
            font-size: 1.2em;
        }
        .pulse {
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-list-ol me-2"></i>Registrar Queue System
            </a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="admin/login.php">Admin Login</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container text-center">
            <h1 class="display-4 mb-4">Welcome to Registrar Queue System</h1>
            <p class="lead">Get your queue number and track your position in real-time</p>
        </div>
    </section>

    <!-- Services Section -->
    <section class="py-5">
        <div class="container">
            <h2 class="text-center mb-5">Select a Service</h2>
            <div class="row" id="services-container">
                <!-- Services will be loaded here via AJAX -->
            </div>
        </div>
    </section>

    <!-- Queue Display -->
    <div class="container">
        <div class="queue-display" id="queue-display" style="display: none;">
            <h3 class="text-center mb-4">Your Queue Information</h3>
            <div class="row">
                <div class="col-md-6">
                    <div class="card text-center">
                        <div class="card-body">
                            <h4 class="card-title">Ticket Number</h4>
                            <h2 class="text-primary" id="ticket-number"></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card text-center">
                        <div class="card-body">
                            <h4 class="card-title">Current Position</h4>
                            <h2 class="text-success" id="current-position"></h2>
                        </div>
                    </div>
                </div>
            </div>
            <div class="text-center mt-4">
                <button class="btn btn-primary" onclick="checkPosition()">Check Position</button>
                <button class="btn btn-outline-secondary" onclick="checkStatus()">Check Status</button>
                <div class="mt-2">
                    <small class="text-muted">
                        <i class="fas fa-sync-alt fa-spin"></i> Auto-checking every 15 seconds
                    </small>
                </div>
            </div>
            <!-- Status Display -->
            <div class="row mt-3" id="status-display" style="display: none;">
                <div class="col-12">
                    <div class="alert alert-info text-center">
                        <h5 id="status-text"></h5>
                        <p id="status-details"></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Notification Container -->
    <div id="notification-container"></div>

    <!-- Queue Form Modal -->
    <div class="modal fade" id="queueModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Get Queue Number</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="queueForm">
                        <div class="mb-3">
                            <label class="form-label">Service</label>
                            <input type="text" class="form-control" id="selected-service" readonly>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Student Name</label>
                            <input type="text" class="form-control" id="student-name" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Student ID</label>
                            <input type="text" class="form-control" id="student-id">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Phone Number</label>
                            <input type="text" class="form-control" id="phone-number">
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="submitQueue()">Get Queue Number</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        let currentTicketNumber = '';
        let currentServiceId = '';
        let notificationPermission = false;
        let audioContext = null;
        let notificationSound = null;

        // Load services on page load
        $(document).ready(function() {
            loadServices();
            requestNotificationPermission();
            initializeAudio();
        });

        function loadServices() {
            $.ajax({
                url: 'api/services.php',
                method: 'GET',
                success: function(response) {
                    if(response.success) {
                        displayServices(response.data);
                    }
                },
                error: function() {
                    alert('Error loading services');
                }
            });
        }

        function displayServices(services) {
            let html = '';
            services.forEach(function(service) {
                html += `
                    <div class="col-md-3 mb-4">
                        <div class="card service-card h-100" onclick="selectService(${service.id}, '${service.service_name}')">
                            <div class="card-body text-center">
                                <i class="fas fa-clipboard-list fa-3x text-primary mb-3"></i>
                                <h5 class="card-title">${service.service_name}</h5>
                                <p class="card-text">${service.description}</p>
                            </div>
                        </div>
                    </div>
                `;
            });
            $('#services-container').html(html);
        }

        function selectService(serviceId, serviceName) {
            currentServiceId = serviceId;
            $('#selected-service').val(serviceName);
            $('#queueModal').modal('show');
        }

        function submitQueue() {
            const studentName = $('#student-name').val();
            const studentId = $('#student-id').val();
            const phoneNumber = $('#phone-number').val();

            if(!studentName) {
                alert('Please enter student name');
                return;
            }

            $.ajax({
                url: 'api/queue.php',
                method: 'POST',
                data: {
                    action: 'create',
                    service_id: currentServiceId,
                    student_name: studentName,
                    student_id: studentId,
                    phone_number: phoneNumber
                },
                success: function(response) {
                    if(response.success) {
                        currentTicketNumber = response.data.ticket_number;
                        $('#ticket-number').text(currentTicketNumber);
                        checkPosition();
                        checkStatus();
                        $('#queueModal').modal('hide');
                        $('#queue-display').show();
                        $('#queueForm')[0].reset();
                    } else {
                        alert(response.message);
                    }
                },
                error: function() {
                    alert('Error creating queue ticket');
                }
            });
        }

        function checkPosition() {
            if(!currentTicketNumber) return;

            $.ajax({
                url: 'api/queue.php',
                method: 'POST',
                data: {
                    action: 'check_position',
                    ticket_number: currentTicketNumber
                },
                success: function(response) {
                    if(response.success) {
                        $('#current-position').text(response.data.position);
                    }
                },
                error: function() {
                    alert('Error checking position');
                }
            });
        }

        function checkStatus() {
            if(!currentTicketNumber) return;

            $.ajax({
                url: 'api/queue.php',
                method: 'POST',
                data: {
                    action: 'check_status',
                    ticket_number: currentTicketNumber
                },
                success: function(response) {
                    if(response.success) {
                        const status = response.data.status;
                        const serviceName = response.data.service_name;
                        const calledAt = response.data.called_at;
                        
                        updateStatusDisplay(status, serviceName, calledAt);
                        
                        if(status === 'called') {
                            showCalledNotification(response.data);
                            playNotificationSound();
                            showBrowserNotification(response.data);
                        }
                    }
                },
                error: function() {
                    alert('Error checking status');
                }
            });
        }

        function updateStatusDisplay(status, serviceName, calledAt) {
            const statusDisplay = $('#status-display');
            const statusText = $('#status-text');
            const statusDetails = $('#status-details');
            
            statusDisplay.show();
            
            switch(status) {
                case 'waiting':
                    statusText.text('Waiting in Queue');
                    statusDetails.text(`You are waiting for ${serviceName} service.`);
                    statusDisplay.find('.alert').removeClass('alert-success alert-danger').addClass('alert-info');
                    break;
                case 'called':
                    statusText.text('🎉 YOU HAVE BEEN CALLED! 🎉');
                    statusDetails.text(`Please proceed to the ${serviceName} counter immediately. Called at: ${calledAt}`);
                    statusDisplay.find('.alert').removeClass('alert-info alert-danger').addClass('alert-success');
                    break;
                case 'completed':
                    statusText.text('Service Completed');
                    statusDetails.text(`Your ${serviceName} service has been completed. Thank you!`);
                    statusDisplay.find('.alert').removeClass('alert-info alert-success').addClass('alert-secondary');
                    break;
                case 'skipped':
                    statusText.text('Ticket Skipped');
                    statusDetails.text(`Your ticket was skipped. Please contact the service desk.`);
                    statusDisplay.find('.alert').removeClass('alert-info alert-success').addClass('alert-warning');
                    break;
            }
        }

        function showCalledNotification(ticketData) {
            const notificationHtml = `
                <div class="alert called-notification notification-alert pulse" role="alert">
                    <div class="d-flex align-items-center">
                        <div class="me-3">
                            <i class="fas fa-bell fa-2x"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h4 class="alert-heading mb-2">🎉 YOU HAVE BEEN CALLED! 🎉</h4>
                            <p class="mb-1"><strong>Ticket:</strong> ${ticketData.ticket_number}</p>
                            <p class="mb-1"><strong>Service:</strong> ${ticketData.service_name}</p>
                            <p class="mb-0"><strong>Please proceed to the counter immediately!</strong></p>
                        </div>
                        <button type="button" class="btn-close btn-close-white" onclick="dismissNotification(this)"></button>
                    </div>
                </div>
            `;
            
            $('#notification-container').html(notificationHtml);
            
            // Auto-dismiss after 30 seconds
            setTimeout(function() {
                $('#notification-container .alert').fadeOut();
            }, 30000);
        }

        function dismissNotification(button) {
            $(button).closest('.alert').fadeOut();
        }

        function requestNotificationPermission() {
            if ('Notification' in window) {
                Notification.requestPermission().then(function(permission) {
                    notificationPermission = permission === 'granted';
                });
            }
        }

        function showBrowserNotification(ticketData) {
            if (notificationPermission && 'Notification' in window) {
                const notification = new Notification('Queue Called!', {
                    body: `Ticket ${ticketData.ticket_number} - ${ticketData.service_name}\nPlease proceed to the counter immediately!`,
                    icon: 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjQiIGhlaWdodD0iNjQiIHZpZXdCb3g9IjAgMCA2NCA2NCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPGNpcmNsZSBjeD0iMzIiIGN5PSIzMiIgcj0iMzIiIGZpbGw9IiMyOGE3NDUiLz4KPHBhdGggZD0iTTI0IDI4SDQwVjM2SDI0VjI4WiIgZmlsbD0id2hpdGUiLz4KPHBhdGggZD0iTTI4IDMySDM2VjQwSDI4VjMyWiIgZmlsbD0id2hpdGUiLz4KPC9zdmc+',
                    tag: 'queue-notification'
                });
                
                notification.onclick = function() {
                    window.focus();
                    notification.close();
                };
            }
        }

        function initializeAudio() {
            try {
                audioContext = new (window.AudioContext || window.webkitAudioContext)();
            } catch (e) {
                console.log('Web Audio API not supported');
            }
        }

        function playNotificationSound() {
            if (!audioContext) return;
            
            try {
                const oscillator = audioContext.createOscillator();
                const gainNode = audioContext.createGain();
                
                oscillator.connect(gainNode);
                gainNode.connect(audioContext.destination);
                
                oscillator.frequency.setValueAtTime(800, audioContext.currentTime);
                oscillator.frequency.setValueAtTime(1000, audioContext.currentTime + 0.1);
                oscillator.frequency.setValueAtTime(800, audioContext.currentTime + 0.2);
                
                gainNode.gain.setValueAtTime(0.3, audioContext.currentTime);
                gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.5);
                
                oscillator.start(audioContext.currentTime);
                oscillator.stop(audioContext.currentTime + 0.5);
            } catch (e) {
                console.log('Error playing notification sound:', e);
            }
        }

        // Auto-refresh position and status every 15 seconds
        setInterval(function() {
            if(currentTicketNumber) {
                checkPosition();
                checkStatus();
            }
        }, 15000);
    </script>
</body>
</html>
