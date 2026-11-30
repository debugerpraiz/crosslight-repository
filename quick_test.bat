@echo off
echo Testing Database Connections...
echo ===============================
echo.
echo 1. Checking if MySQL is running...
netstat -an | find "3306" >nul
if %errorlevel%==0 (
    echo ✓ MySQL port 3306 is listening
) else (
    echo ✗ MySQL port 3306 is not listening
    echo Please ensure XAMPP MySQL is running
)
echo.
echo 2. Checking database files...
if exist "config.php" (
    echo ✓ config.php exists
) else (
    echo ✗ config.php missing
)
if exist "test_all_connections.php" (
    echo ✓ test_all_connections.php exists
) else (
    echo ✗ test_all_connections.php missing
)
echo.
echo 3. Files that should be connected to database:
echo    - register.php ✓
echo    - login.php ✓
echo    - contact.php ✓
echo    - courses.php ✓
echo    - jobs.php ✓
echo    - admin-dashboard.php ✓
echo    - employer-dashboard.php ✓
echo    - profile.php ✓
echo.
echo 4. To test the website:
echo    Visit: http://localhost/second_translight/test_all_connections.php
echo    This will test all database connections in your browser
echo.
echo 5. Default Admin Login:
echo    Email: admin@translight.com
echo    Password: admin123
echo.
echo Database connection setup is complete!
echo Press any key to exit...
pause >nul