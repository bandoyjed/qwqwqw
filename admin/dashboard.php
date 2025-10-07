<?php
session_start();
if(!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Queue System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css" rel="stylesheet">
    <style>
        .queue-card {
            transition: all 0.3s ease;
        }
        .queue-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .current-ticket {
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
        }
        .waiting-ticket {
            background: #f8f9fa;
        }
    </style>
</head>
<body class="hold-transition sidebar-mini">
    <div class="wrapper">
        <!-- Navbar -->
        <nav class="main-header navbar navbar-expand navbar-white navbar-light">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
                </li>
            </ul>
            
            <ul class="navbar-nav ml-auto">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user me-2"></i><?php echo $_SESSION['full_name']; ?>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#" onclick="logout()">Logout</a></li>
                    </ul>
                </li>
            </ul>
        </nav>

        <!-- Main Sidebar Container -->
        <aside class="main-sidebar sidebar-dark-primary elevation-4">
            <a href="dashboard.php" class="brand-link">
                <i class="fas fa-list-ol brand-image img-circle elevation-3"></i>
                <span class="brand-text font-weight-light">Queue System</span>
            </a>

            <div class="sidebar">
                <nav class="mt-2">
                    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
                        <li class="nav-item">
                            <a href="dashboard.php" class="nav-link active">
                                <i class="nav-icon fas fa-tachometer-alt"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link" onclick="refreshQueues()">
                                <i class="nav-icon fas fa-sync"></i>
                                <p>Refresh</p>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
        </aside>

        <!-- Content Wrapper -->
        <div class="content-wrapper">
            <section class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1>Queue Management Dashboard</h1>
                        </div>
                        <div class="col-sm-6 text-end">
                            <button class="btn btn-primary" onclick="showCreateTicketModal()">
                                <i class="fas fa-plus"></i> Create Queue Ticket
                            </button>
                        </div>
                    </div>
                </div>
            </section>

            <section class="content">
                <div class="container-fluid">
                    <!-- Queue Statistics -->
                    <div class="row" id="stats-container">
                        <!-- Stats will be loaded here -->
                    </div>

                    <!-- Queue Management -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h3 class="card-title">Current Queues</h3>
                                </div>
                                <div class="card-body">
                                    <div class="row" id="queues-container">
                                        <!-- Queues will be loaded here -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- All Tickets Section -->
            <section class="content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h3 class="card-title">All Tickets (Today)</h3>
                                    <div class="card-tools">
                                        <button class="btn btn-sm btn-outline-secondary" onclick="loadAllTickets()">
                                            <i class="fas fa-sync"></i> Refresh
                                        </button>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Ticket #</th>
                                                    <th>Service</th>
                                                    <th>Student</th>
                                                    <th>Status</th>
                                                    <th>Created</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody id="all-tickets-table">
                                                <!-- All tickets will be loaded here -->
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>

    <!-- Create Ticket Modal -->
    <div class="modal fade" id="createTicketModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Create Queue Ticket</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="createTicketForm">
                        <div class="mb-3">
                            <label class="form-label">Service</label>
                            <select class="form-control" id="create-service-id" required>
                                <option value="">Select a service...</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Student Name</label>
                            <input type="text" class="form-control" id="create-student-name" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Student ID</label>
                            <input type="text" class="form-control" id="create-student-id" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Phone Number</label>
                            <input type="text" class="form-control" id="create-phone-number">
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="createTicket()">Create Ticket</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
    
    <script>
        // Load data on page load
        $(document).ready(function() {
            loadStats();
            loadQueues();
            loadAllTickets();
            
            // Auto-refresh every 10 seconds
            setInterval(function() {
                loadStats();
                loadQueues();
            }, 10000);
        });

        function loadStats() {
            $.ajax({
                url: '../api/admin.php',
                method: 'POST',
                data: { action: 'get_stats' },
                success: function(response) {
                    if(response.success) {
                        displayStats(response.data);
                    }
                }
            });
        }

        function displayStats(stats) {
            let html = '';
            stats.forEach(function(stat) {
                html += `
                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-info">
                            <div class="inner">
                                <h3>${stat.service_name}</h3>
                                <p>Waiting: ${stat.waiting} | Called: ${stat.called} | Completed: ${stat.completed}</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-clipboard-list"></i>
                            </div>
                        </div>
                    </div>
                `;
            });
            $('#stats-container').html(html);
        }

        function loadQueues() {
            $.ajax({
                url: '../api/admin.php',
                method: 'POST',
                data: { action: 'get_queues' },
                success: function(response) {
                    if(response.success) {
                        displayQueues(response.data);
                    }
                }
            });
        }

        function displayQueues(queues) {
            let html = '';
            Object.keys(queues).forEach(function(serviceName) {
                const serviceQueues = queues[serviceName];
                html += `
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card queue-card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">${serviceName}</h5>
                            </div>
                            <div class="card-body">
                                <div class="queue-list">
                                    ${serviceQueues.map((ticket, index) => `
                                        <div class="queue-item ${index === 0 ? 'current-ticket' : 'waiting-ticket'} p-2 mb-2 rounded">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div>
                                                    <strong>${ticket.ticket_number}</strong><br>
                                                    <small>${ticket.student_name}</small><br>
                                                    <small class="text-muted">${ticket.student_id}</small>
                                                </div>
                                                <div class="btn-group-vertical">
                                                    ${index === 0 ? 
                                                        `<button class="btn btn-sm btn-success mb-1" onclick="callNext('${ticket.ticket_number}')">
                                                            <i class="fas fa-bell"></i> Call
                                                        </button>
                                                        <button class="btn btn-sm btn-primary mb-1" onclick="completeTicket('${ticket.ticket_number}')">
                                                            <i class="fas fa-check"></i> Done
                                                        </button>
                                                        <button class="btn btn-sm btn-warning" onclick="skipTicket('${ticket.ticket_number}')">
                                                            <i class="fas fa-forward"></i> Skip
                                                        </button>` : 
                                                        `<span class="badge bg-secondary">#${index + 1}</span>
                                                        <button class="btn btn-sm btn-outline-danger mt-1" onclick="removeTicket('${ticket.ticket_number}')">
                                                            <i class="fas fa-trash"></i>
                                                        </button>`
                                                    }
                                                </div>
                                            </div>
                                        </div>
                                    `).join('')}
                                </div>
                                ${serviceQueues.length === 0 ? '<p class="text-muted text-center">No tickets in queue</p>' : ''}
                            </div>
                        </div>
                    </div>
                `;
            });
            $('#queues-container').html(html);
        }

        function callNext(ticketNumber) {
            $.ajax({
                url: '../api/admin.php',
                method: 'POST',
                data: { 
                    action: 'call_next',
                    ticket_number: ticketNumber
                },
                success: function(response) {
                    if(response.success) {
                        loadQueues();
                        loadStats();
                        showNotification('Ticket called successfully!', 'success');
                    } else {
                        showNotification(response.message, 'error');
                    }
                }
            });
        }

        function completeTicket(ticketNumber) {
            $.ajax({
                url: '../api/admin.php',
                method: 'POST',
                data: { 
                    action: 'complete_ticket',
                    ticket_number: ticketNumber
                },
                success: function(response) {
                    if(response.success) {
                        loadQueues();
                        loadStats();
                        showNotification('Ticket marked as completed!', 'success');
                    } else {
                        showNotification(response.message, 'error');
                    }
                }
            });
        }

        function skipTicket(ticketNumber) {
            $.ajax({
                url: '../api/admin.php',
                method: 'POST',
                data: { 
                    action: 'skip_ticket',
                    ticket_number: ticketNumber
                },
                success: function(response) {
                    if(response.success) {
                        loadQueues();
                        loadStats();
                        showNotification('Ticket skipped!', 'success');
                    } else {
                        showNotification(response.message, 'error');
                    }
                }
            });
        }

        function removeTicket(ticketNumber) {
            if(confirm('Are you sure you want to remove this ticket from the queue?')) {
                $.ajax({
                    url: '../api/admin.php',
                    method: 'POST',
                    data: { 
                        action: 'remove_ticket',
                        ticket_number: ticketNumber
                    },
                    success: function(response) {
                        if(response.success) {
                            loadQueues();
                            loadStats();
                            showNotification('Ticket removed from queue!', 'success');
                        } else {
                            showNotification(response.message, 'error');
                        }
                    }
                });
            }
        }

        function showCreateTicketModal() {
            loadServices();
            $('#createTicketModal').modal('show');
        }

        function loadServices() {
            $.ajax({
                url: '../api/services.php',
                method: 'GET',
                success: function(response) {
                    if(response.success) {
                        let html = '<option value="">Select a service...</option>';
                        response.data.forEach(function(service) {
                            html += `<option value="${service.id}">${service.service_name}</option>`;
                        });
                        $('#create-service-id').html(html);
                    }
                }
            });
        }

        function createTicket() {
            const serviceId = $('#create-service-id').val();
            const studentName = $('#create-student-name').val();
            const studentId = $('#create-student-id').val();
            const phoneNumber = $('#create-phone-number').val();

            if(!serviceId || !studentName || !studentId) {
                showNotification('Please fill in all required fields', 'error');
                return;
            }

            $.ajax({
                url: '../api/queue.php',
                method: 'POST',
                data: {
                    action: 'create',
                    service_id: serviceId,
                    student_name: studentName,
                    student_id: studentId,
                    phone_number: phoneNumber
                },
                success: function(response) {
                    if(response.success) {
                        $('#createTicketModal').modal('hide');
                        $('#createTicketForm')[0].reset();
                        loadQueues();
                        loadStats();
                        showNotification('Queue ticket created successfully!', 'success');
                    } else {
                        showNotification(response.message, 'error');
                    }
                },
                error: function() {
                    showNotification('Error creating ticket', 'error');
                }
            });
        }

        function showNotification(message, type) {
            const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
            const html = `
                <div class="alert ${alertClass} alert-dismissible fade show position-fixed" 
                     style="top: 20px; right: 20px; z-index: 9999; min-width: 300px;">
                    ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            `;
            $('body').append(html);
            
            setTimeout(function() {
                $('.alert').fadeOut();
            }, 3000);
        }

        function loadAllTickets() {
            $.ajax({
                url: '../api/admin.php',
                method: 'POST',
                data: { action: 'get_all_tickets' },
                success: function(response) {
                    if(response.success) {
                        displayAllTickets(response.data);
                    }
                }
            });
        }

        function displayAllTickets(tickets) {
            let html = '';
            tickets.forEach(function(ticket) {
                const statusClass = {
                    'waiting': 'badge bg-warning',
                    'called': 'badge bg-info',
                    'completed': 'badge bg-success',
                    'skipped': 'badge bg-secondary'
                };
                
                html += `
                    <tr>
                        <td><strong>${ticket.ticket_number}</strong></td>
                        <td>${ticket.service_name}</td>
                        <td>${ticket.student_name}<br><small class="text-muted">${ticket.student_id}</small></td>
                        <td><span class="${statusClass[ticket.status]}">${ticket.status}</span></td>
                        <td>${ticket.created_at}</td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                ${ticket.status === 'waiting' ? 
                                    `<button class="btn btn-outline-success" onclick="callNext('${ticket.ticket_number}')">
                                        <i class="fas fa-bell"></i>
                                    </button>
                                    <button class="btn btn-outline-primary" onclick="completeTicket('${ticket.ticket_number}')">
                                        <i class="fas fa-check"></i>
                                    </button>
                                    <button class="btn btn-outline-warning" onclick="skipTicket('${ticket.ticket_number}')">
                                        <i class="fas fa-forward"></i>
                                    </button>` : 
                                    `<span class="text-muted">No actions</span>`
                                }
                            </div>
                        </td>
                    </tr>
                `;
            });
            $('#all-tickets-table').html(html);
        }

        function refreshQueues() {
            loadStats();
            loadQueues();
        }

        function logout() {
            $.ajax({
                url: '../api/auth.php',
                method: 'POST',
                data: { action: 'logout' },
                success: function() {
                    window.location.href = 'login.php';
                }
            });
        }
    </script>
</body>
</html>
