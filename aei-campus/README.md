# AEI Digital Campus - Setup Guide

## Step-by-Step Installation on XAMPP

### Prerequisites
- XAMPP installed (Apache + MySQL + PHP)
- Web browser (Chrome/Firefox/Edge)
- Text editor (optional, for code modifications)

---

## Step 1: Install XAMPP

1. Download XAMPP from: https://www.apachefriends.org/
2. Run the installer and follow the installation wizard
3. Install to default location: `C:\xampp` (Windows) or `/opt/lampp` (Linux)
4. Start Apache and MySQL services from XAMPP Control Panel

---

## Step 2: Copy Project Files

1. Navigate to XAMPP's htdocs folder:
   - Windows: `C:\xampp\htdocs\`
   - Linux: `/opt/lampp/htdocs/`

2. Copy the entire `aei-campus` folder to htdocs

3. Your project path should be:
   - Windows: `C:\xampp\htdocs\aei-campus\`
   - Linux: `/opt/lampp/htdocs/aei-campus/`

---

## Step 3: Create Database

1. Open phpMyAdmin in browser:
   ```
   http://localhost/phpmyadmin
   ```

2. Click on "SQL" tab

3. Copy the contents of `database/aei_campus.sql` file

4. Paste the SQL code and click "Go" button

5. Verify database creation:
   - You should see `aei_campus` database in left sidebar
   - Click on it to see all tables (10 tables total)

---

## Step 4: Configure Database Connection

1. Open `php/config.php` file

2. Verify database credentials (default XAMPP settings):
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   define('DB_NAME', 'aei_campus');
   ```

3. If you changed MySQL password, update `DB_PASS` accordingly

---

## Step 5: Set Upload Permissions

1. Navigate to project folder

2. Ensure `uploads/` folder has write permissions:
   - Windows: Right-click → Properties → Security → Edit → Add full control
   - Linux: `chmod 777 uploads/`

---

## Step 6: Access the Application

1. Open browser and navigate to:
   ```
   http://localhost/aei-campus
   ```

2. You will be redirected to login page

---

## Step 7: Login with Demo Credentials

### Admin Account
- **Email:** admin@aei.ac.in
- **Password:** admin123

### Teacher Account
- **Email:** teacher1@aei.ac.in
- **Password:** teacher123

### Student Account
- **Email:** student1@aei.ac.in
- **Password:** student123

---

## Step 8: Explore Features

### Admin Features
- Dashboard with statistics
- Manage Students (Add/Delete)
- Manage Teachers (Add/Delete)
- Manage Subjects (Add/Delete)
- Post Notices
- View Reports

### Teacher Features
- Upload Study Materials
- Create Assignments
- Mark Attendance
- Upload Results
- Post Notices

### Student Features
- View Profile
- Download Study Materials
- Submit Assignments
- Check Attendance
- View Results
- Read Notices

---

## Troubleshooting

### Issue: Cannot connect to database
**Solution:** 
- Ensure MySQL is running in XAMPP
- Check database credentials in config.php
- Verify database `aei_campus` exists

### Issue: File upload not working
**Solution:**
- Check `uploads/` folder permissions
- Verify `upload_max_filesize` in php.ini (should be at least 10M)
- Restart Apache after php.ini changes

### Issue: Login not working
**Solution:**
- Clear browser cache and cookies
- Check if session is starting properly
- Verify password hash in database

### Issue: Pages showing blank
**Solution:**
- Enable error reporting in PHP
- Check Apache error logs in `xampp/apache/logs/error.log`
- Verify all files are copied correctly

---

## Default Passwords Note

All demo accounts use the same password hash for simplicity:
- The hash represents: `password123` variant
- In production, always use unique strong passwords

---

## Compiling C++ Module (Optional)

```bash
cd aei-campus/cpp
g++ -o result_calculator result_calculator.cpp
./result_calculator
```

This will:
1. Create sample input file `input_marks.txt`
2. Process the marks
3. Generate `output_results.txt` with grades

---

## Running Java Module (Optional)

```bash
cd aei-campus/java
javac StudentReportGenerator.java
java StudentReportGenerator
```

This will:
1. Display student report on console
2. Generate `student_report.txt` file

---

## Project Structure

```
aei-campus/
├── css/
│   └── style.css          # Main stylesheet
├── js/
│   └── main.js            # JavaScript utilities
├── php/
│   ├── config.php         # Database configuration
│   └── logout.php         # Logout handler
├── uploads/               # File upload directory
├── database/
│   └── aei_campus.sql     # Database schema + sample data
├── cpp/
│   └── result_calculator.cpp  # C++ utility
├── java/
│   └── StudentReportGenerator.java  # Java utility
├── index.php              # Entry point
├── login.php              # Login page
├── admin_dashboard.php    # Admin panel
├── admin_students.php     # Student management
├── admin_teachers.php     # Teacher management
├── admin_subjects.php     # Subject management
├── admin_notices.php      # Notice management
├── admin_reports.php      # Reports
├── teacher_dashboard.php  # Teacher panel
├── student_dashboard.php  # Student panel
└── README.md              # This file
```

---

## Security Notes

For production deployment:
1. Change all default passwords
2. Enable HTTPS
3. Update PHP to latest version
4. Set proper file permissions
5. Disable error display in production
6. Use prepared statements (already implemented)
7. Regular database backups

---

## Support

For any issues or questions regarding this project, refer to:
- Project documentation
- Code comments in source files
- XAMPP documentation: https://www.apachefriends.org/docs/
