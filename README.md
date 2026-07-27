# Hospital Management System

A web-based application built with PHP and MySQL to manage patient records, appointments, and billing for a hospital front desk / admin workflow. Runs locally via XAMPP.

## Features
- Patient registration and record management
- Appointment scheduling and tracking
- Billing and invoice generation
- Full CRUD operations across all modules
- Normalized MySQL schema for data integrity

## Tech Stack
- Language: PHP
- Database: MySQL
- Environment: XAMPP (Apache + MySQL)

## Getting Started

### Prerequisites
- XAMPP (or any Apache + PHP + MySQL stack)

### Setup

1. Clone the repository into your XAMPP htdocs folder.

cd C:/xampp/htdocs
git clone https://github.com/ramithshetty04-creator/hospital-management-system-using-PHP-and-MySQL.git

2. Start Apache and MySQL from the XAMPP control panel.

3. Create the database and import the schema via phpMyAdmin (or the MySQL CLI).

mysql -u root -p < schema.sql

4. Update the database connection details (host, username, password, db name) in the config file.

5. Open in your browser.

http://localhost/hospital-management-system-using-PHP-and-MySQL/

## Project Structure

- config.php — Database connection settings
- schema.sql — Database schema
- README.md

## Future Improvements

- Role-based access control
- Report export (PDF/Excel)
- Responsive UI

## Author

Ramith R Shetty — GitHub: https://github.com/ramithshetty04-creator
