# School Management API

A REST API built with CodeIgniter 3 for managing school-related data including students, courses, schedules, and administrative functions.

## Features

- **Student Management**: CRUD operations for student records
- **Course Management**: Handle courses and curriculum data
- **Schedule Management**: Manage class schedules and timetables
- **User Authentication**: JWT-based authentication system
- **Accounting Module**: Financial management for school operations
- **RESTful API**: Clean REST endpoints for all operations
- **PDF Generation**: Generate reports and documents

## Requirements

- PHP 5.6 or newer (PHP 7+ recommended)
- MySQL 5.5+
- Apache/Nginx web server
- Composer (for dependency management)

## Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com/iframe23/school-management-api.git
   cd school-management-api
   ```

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Database Setup**
   - Create a new MySQL database
   - Import the provided SQL file: `school3.sql`
   - Update database configuration in `application/config/database.php`

4. **Configuration**
   - Copy `application/config/config.example.php` to `application/config/config.php`
   - Update the base URL and other configuration settings
   - Set up your JWT secret key in the configuration

5. **Set Permissions**
   ```bash
   chmod -R 755 application/cache
   chmod -R 755 application/logs
   chmod -R 755 images
   ```

## API Endpoints

### Authentication
- `POST /auth/login` - User login
- `POST /auth/register` - User registration
- `POST /auth/refresh` - Refresh JWT token

### School Management
- `GET /school/departments` - Get all departments
- `GET /school/courses` - Get all courses
- `GET /school/students` - Get all students
- `POST /school/students` - Create new student
- `PUT /school/students/{id}` - Update student
- `DELETE /school/students/{id}` - Delete student

### Schedule Management
- `GET /schedule` - Get schedules
- `POST /schedule` - Create new schedule
- `PUT /schedule/{id}` - Update schedule
- `DELETE /schedule/{id}` - Delete schedule

### Curriculum
- `GET /curriculum` - Get curriculum data
- `POST /curriculum` - Create curriculum entry

### User Management
- `GET /user` - Get user profile
- `PUT /user` - Update user profile

## File Structure

```
project/
├── application/
│   ├── controllers/     # API Controllers
│   ├── models/         # Database Models
│   ├── libraries/      # Custom Libraries (JWT, REST, PDF)
│   ├── config/         # Configuration files
│   └── views/          # View templates
├── system/             # CodeIgniter core files
├── images/             # File uploads (certificates, profile pics)
├── user_guide/         # CodeIgniter documentation
└── index.php          # Entry point
```

## Configuration

### Database Configuration
Update `application/config/database.php`:
```php
$db['default'] = array(
    'dsn'      => '',
    'hostname' => 'localhost',
    'username' => 'your_username',
    'password' => 'your_password',
    'database' => 'school_db',
    // ... other settings
);
```

### Base URL
Update `application/config/config.php`:
```php
$config['base_url'] = 'http://your-domain.com/';
```

## Security

- JWT tokens for API authentication
- Input validation and sanitization
- SQL injection prevention through CodeIgniter's Query Builder
- File upload restrictions and validation
- Environment-specific configuration

## File Uploads

The system handles various document uploads:
- Student profile pictures (`images/profile_pics/`)
- Birth certificates (`images/birth_certs/`)
- Form 138 documents (`images/form_138s/`)
- Good moral certificates (`images/good_morals/`)
- Transfer credentials (`images/transferred_TORs/`)

## Contributing

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add some amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## License

This project is licensed under the MIT License - see the [LICENSE](license.txt) file for details.

## Support

For support and questions, please create an issue in the GitHub repository.

## Changelog

See [CHANGELOG.md](contributing.md) for details on version history and changes.