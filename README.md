# Registrar Queuing System

A comprehensive PHP-based queuing system for educational institutions, built with OOP principles, MySQL, Bootstrap, and AJAX for real-time updates.

## Features

- **Student Interface**: Get queue numbers by selecting services
- **Real-time Position Tracking**: Check current position in line without refreshing
- **Admin Dashboard**: Manage queues, call next numbers, mark as completed/skipped
- **Service Management**: Support for multiple services (TOR, Enrollment, ID Validation, etc.)
- **Responsive Design**: Built with Bootstrap and AdminLTE for modern UI
- **AJAX Integration**: Real-time updates without page refresh

## System Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server
- Modern web browser with JavaScript enabled

## Installation

1. **Clone or download** the project files to your web server directory
2. **Set up the database** by running the setup script:
   ```
   http://your-domain/setup_database.php
   ```
3. **Configure database connection** in `database.php` if needed
4. **Access the system**:
   - Main interface: `http://your-domain/index.php`
   - Admin login: `http://your-domain/admin/login.php`

## Database Setup

The system automatically creates:
- `users` table (admin accounts)
- `services` table (available services)
- `queue_tickets` table (queue management)

Default admin credentials:
- Username: `admin`
- Password: `admin123`

## File Structure

```
RegisterQuery/
├── api/                    # API endpoints
│   ├── admin.php          # Admin operations
│   ├── auth.php           # Authentication
│   ├── queue.php          # Queue operations
│   └── services.php       # Service listing
├── admin/                  # Admin interface
│   ├── dashboard.php      # Admin dashboard
│   └── login.php          # Admin login
├── database.php            # Database connection class
├── index.php              # Main student interface
├── queuticket.php         # Queue ticket class
├── service.php            # Service class
├── setup_database.php     # Database setup script
├── user.php               # User authentication class
└── README.md              # This file
```

## Usage

### For Students

1. **Select a Service**: Choose from available services on the main page
2. **Fill Details**: Enter student name, ID, and phone number
3. **Get Queue Number**: Receive a unique ticket number
4. **Track Position**: Monitor your position in real-time
5. **Auto-refresh**: Position updates automatically every 30 seconds

### For Administrators/Registrars

1. **Login**: Use admin credentials to access the dashboard
2. **View Queues**: See all current queues organized by service
3. **Call Next**: Click "Call" button to notify the next person
4. **Manage Status**: Mark tickets as completed, skipped, or called
5. **Real-time Updates**: Dashboard refreshes automatically every 10 seconds

## API Endpoints

### Public APIs
- `GET /api/services.php` - List available services
- `POST /api/queue.php` - Create tickets and check positions

### Admin APIs (Requires authentication)
- `POST /api/admin.php` - Queue management operations
- `POST /api/auth.php` - Login/logout operations

## Class Structure (OOP)

### Database Class
- Handles database connections using PDO
- Configurable host, database name, username, and password

### User Class
- User authentication and management
- Password hashing and verification
- Role-based access control

### Service Class
- Service listing and management
- Active/inactive service filtering

### QueueTicket Class
- Ticket creation and management
- Position calculation
- Status updates (waiting, called, completed, skipped)
- Queue statistics

## Security Features

- **Password Hashing**: Uses PHP's built-in password_hash() function
- **Session Management**: Secure session handling for admin access
- **SQL Injection Prevention**: Prepared statements for all database queries
- **Input Validation**: Server-side validation of all inputs

## Customization

### Adding New Services
1. Add service to the `services` table
2. The system automatically includes it in the interface

### Modifying Ticket Numbers
- Edit the `generateTicketNumber()` method in `QueueTicket` class
- Current format: `PREFIX + YYYYMMDD + 3-digit counter`

### Styling Changes
- Modify Bootstrap classes in HTML files
- Update CSS in the `<style>` sections
- AdminLTE theming available in admin dashboard

## Troubleshooting

### Common Issues

1. **Database Connection Error**
   - Check database credentials in `database.php`
   - Ensure MySQL service is running
   - Verify database exists

2. **Permission Errors**
   - Check file permissions (644 for files, 755 for directories)
   - Ensure web server can read/write to the directory

3. **AJAX Not Working**
   - Check browser console for JavaScript errors
   - Verify jQuery and Bootstrap are loading
   - Check API endpoint URLs

4. **Session Issues**
   - Ensure PHP sessions are enabled
   - Check session directory permissions
   - Verify session configuration

### Debug Mode

To enable debug mode, add this to the top of PHP files:
```php
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

## Browser Support

- Chrome 60+
- Firefox 55+
- Safari 12+
- Edge 79+

## License

This project is open source and available under the MIT License.

## Support

For technical support or feature requests, please contact the development team.

---

**Note**: This system is designed for educational institutions and can be customized for other queuing needs. Always test thoroughly in a development environment before deploying to production.
