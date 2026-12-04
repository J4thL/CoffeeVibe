## info
- Solteo_Jodel_LabExam2
  
## Requirements
- XAMPP (Apache and MySQL)
- PHP 8.0+ recommended
- Web browser
- VS Code (optional)

## Database settings
The default XAMPP settings are in `config/Database.php`:
- Host: `localhost`
- Database: `coffeevibe`
- Username: `root`
- Password: blank

Change these values if your local MySQL setup uses different credentials.

## Features
- User registration and login
- Required-field and email validation
- Minimum 8-character password
- Password confirmation
- Duplicate email prevention
- Password hashing with `password_hash()`
- Password verification with `password_verify()`
- PDO prepared statements
- PHP sessions and session ID regeneration
- Protected dashboard and logout
- Responsive UI and show/hide password controls

## Object-Oriented Programming
- `Database` class: creates the PDO database connection.
- `Auth` class: encapsulates registration, login, session checks, and logout.

## Demo
- https://drive.google.com/file/d/1D9GBPJLVL7Hupoj1nB_ToLIMC_g3oiIJ/view?usp=drive_link

