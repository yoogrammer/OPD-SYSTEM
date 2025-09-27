# OPD Management System - Setup Guide

## Prerequisites
- XAMPP/WAMP/MAMP installed on your system
- Web browser (Chrome/Firefox)
- Text editor (VS Code recommended)

## Local Setup with XAMPP

1. **Start XAMPP**
   - Open XAMPP Control Panel
   - Start Apache and MySQL services

2. **Database Setup**
   - Open phpMyAdmin (http://localhost/phpmyadmin)
   - Create a new database named `opd_management`
   - Import the `sql/opd.sql` file

3. **Project Setup**
   - Copy the project folder to `htdocs` directory (C:\xampp\htdocs\)
   - Rename folder to `opd` (optional)

4. **Configuration**
   - Update database credentials in `includes/config.php` if different
   - Default admin login: admin@indianhms.com / admin123

5. **Access Application**
   - Open browser and go to: http://localhost/opd
   - Login with default credentials

## Free Online Deployment

### Using InfinityFree

1. **Create Account**
   - Go to https://infinityfree.net
   - Sign up for free account

2. **Upload Files**
   - Login to InfinityFree control panel
   - Use File Manager or FTP to upload all project files
   - Upload to `htdocs` folder

3. **Database Setup**
   - Go to MySQL Databases in control panel
   - Create new database
   - Import `opd.sql` file
   - Update database credentials in `includes/config.php`

4. **Access Your Site**
   - Your site will be available at: http://your-domain.epizy.com

### Using 000webhost

1. **Create Account**
   - Go to https://000webhost.com
   - Sign up for free account

2. **Upload Files**
   - Login to control panel
   - Use File Manager to upload project files
   - Upload to `public_html` folder

3. **Database Setup**
   - Go to MySQL Databases
   - Create database and user
   - Import `opd.sql`
   - Update config.php with new credentials

4. **Access Your Site**
   - Your site: http://your-domain.000webhostapp.com

## Features Implemented

✅ Secure Authentication System  
✅ Responsive Dashboard with Statistics  
✅ Patient Management (CRUD)  
✅ Doctor Management  
✅ Appointment Booking System  
✅ Email Notifications  
✅ WhatsApp Integration  
✅ Search & Pagination  
✅ Session Management  
✅ Mobile Responsive Design  

## Security Features

- Password hashing
- SQL injection prevention
- Session management
- Input validation
- XSS protection

## Default Login
- Email: admin@indianhms.com
- Password: admin123

## Support
For issues or questions, check the code comments or contact support.