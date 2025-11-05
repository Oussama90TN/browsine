<?php
/**
 * Seven Heaven Spa - Database Installation Script
 * Run this ONCE to create database tables
 */

// Database configuration - UPDATE THESE
$db_host = 'localhost';
$db_name = 'sevenheaven_spa';
$db_user = 'your_db_username';
$db_pass = 'your_db_password';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seven Heaven Spa - Database Setup</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #C4A39A;
            border-bottom: 3px solid #C4A39A;
            padding-bottom: 10px;
        }
        .success {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 5px;
            margin: 15px 0;
        }
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 5px;
            margin: 15px 0;
        }
        .warning {
            background: #fff3cd;
            color: #856404;
            padding: 15px;
            border-radius: 5px;
            margin: 15px 0;
        }
        .info {
            background: #d1ecf1;
            color: #0c5460;
            padding: 15px;
            border-radius: 5px;
            margin: 15px 0;
        }
        button {
            background: #C4A39A;
            color: white;
            border: none;
            padding: 12px 30px;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 20px;
        }
        button:hover {
            background: #B39189;
        }
        code {
            background: #f4f4f4;
            padding: 2px 6px;
            border-radius: 3px;
            font-family: monospace;
        }
        pre {
            background: #f4f4f4;
            padding: 15px;
            border-radius: 5px;
            overflow-x: auto;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🏥 Seven Heaven Spa - Database Setup</h1>
        
        <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                // Connect to MySQL server (without database)
                $pdo = new PDO(
                    "mysql:host=$db_host;charset=utf8mb4",
                    $db_user,
                    $db_pass,
                    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
                );
                
                echo '<div class="success">✓ Connected to MySQL server successfully!</div>';
                
                // Create database
                $pdo->exec("CREATE DATABASE IF NOT EXISTS `$db_name` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
                echo '<div class="success">✓ Database created: ' . $db_name . '</div>';
                
                // Use the database
                $pdo->exec("USE `$db_name`");
                
                // Create users table
                $pdo->exec("
                    CREATE TABLE IF NOT EXISTS users (
                        id INT AUTO_INCREMENT PRIMARY KEY,
                        username VARCHAR(50) UNIQUE NOT NULL,
                        password VARCHAR(255) NOT NULL,
                        name VARCHAR(100) NOT NULL,
                        role ENUM('admin', 'staff') NOT NULL DEFAULT 'staff',
                        phone VARCHAR(20),
                        specialization VARCHAR(100),
                        active TINYINT(1) DEFAULT 1,
                        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
                ");
                echo '<div class="success">✓ Created table: users</div>';
                
                // Create bookings table
                $pdo->exec("
                    CREATE TABLE IF NOT EXISTS bookings (
                        id INT AUTO_INCREMENT PRIMARY KEY,
                        customer_name VARCHAR(100) NOT NULL,
                        customer_phone VARCHAR(20) NOT NULL,
                        customer_address TEXT NOT NULL,
                        area VARCHAR(50) NOT NULL,
                        date DATE NOT NULL,
                        time TIME NOT NULL,
                        service VARCHAR(100) NOT NULL,
                        category VARCHAR(50) NOT NULL,
                        duration INT NOT NULL,
                        price DECIMAL(10,2) NOT NULL,
                        uber_time INT NOT NULL,
                        payment_status ENUM('paid', 'unpaid') NOT NULL DEFAULT 'unpaid',
                        payment_method VARCHAR(20),
                        notes TEXT,
                        completed TINYINT(1) DEFAULT 0,
                        equipment_checked TINYINT(1) DEFAULT 0,
                        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                        INDEX idx_date (date),
                        INDEX idx_area (area),
                        INDEX idx_payment (payment_status)
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
                ");
                echo '<div class="success">✓ Created table: bookings</div>';
                
                // Create booking_staff junction table
                $pdo->exec("
                    CREATE TABLE IF NOT EXISTS booking_staff (
                        id INT AUTO_INCREMENT PRIMARY KEY,
                        booking_id INT NOT NULL,
                        staff_name VARCHAR(100) NOT NULL,
                        FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE,
                        INDEX idx_booking (booking_id),
                        INDEX idx_staff (staff_name)
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
                ");
                echo '<div class="success">✓ Created table: booking_staff</div>';
                
                // Insert demo admin user
                $admin_password = password_hash('admin123', PASSWORD_DEFAULT);
                $pdo->exec("
                    INSERT IGNORE INTO users (username, password, name, role, phone, active)
                    VALUES ('admin', '$admin_password', 'Admin User', 'admin', '+974-0000-0000', 1)
                ");
                echo '<div class="success">✓ Created admin user (username: admin, password: admin123)</div>';
                
                // Insert demo staff users
                $staff_password = password_hash('staff123', PASSWORD_DEFAULT);
                
                $demo_staff = [
                    ['sara', 'Sara Ahmed', '+974-1234-5678', 'Massage & Facial'],
                    ['fatima', 'Fatima Ali', '+974-2345-6789', 'Nails & Waxing'],
                    ['aisha', 'Aisha Hassan', '+974-3456-7890', 'Hair Treatment']
                ];
                
                foreach ($demo_staff as $staff) {
                    $pdo->exec("
                        INSERT IGNORE INTO users (username, password, name, role, phone, specialization, active)
                        VALUES ('{$staff[0]}', '$staff_password', '{$staff[1]}', 'staff', '{$staff[2]}', '{$staff[3]}', 1)
                    ");
                }
                echo '<div class="success">✓ Created 3 demo staff users (password: staff123)</div>';
                
                echo '<div class="info">
                    <h3>✅ Installation Complete!</h3>
                    <p><strong>Database Name:</strong> ' . $db_name . '</p>
                    <p><strong>Tables Created:</strong> users, bookings, booking_staff</p>
                    <p><strong>Admin Login:</strong> admin / admin123</p>
                    <p><strong>Staff Logins:</strong> sara, fatima, aisha (all use: staff123)</p>
                    <br>
                    <p><strong>⚠️ IMPORTANT SECURITY STEPS:</strong></p>
                    <ol>
                        <li>Delete or rename this file (install.php) immediately!</li>
                        <li>Update api.php with your database credentials</li>
                        <li>Change the admin password from the system</li>
                        <li>Update staff passwords</li>
                    </ol>
                    <br>
                    <p><strong>Next Step:</strong> Go to <code>index.html</code> to start using the system!</p>
                </div>';
                
            } catch (PDOException $e) {
                echo '<div class="error">
                    <h3>❌ Installation Failed</h3>
                    <p><strong>Error:</strong> ' . htmlspecialchars($e->getMessage()) . '</p>
                    <br>
                    <p><strong>Common Issues:</strong></p>
                    <ul>
                        <li>Incorrect database credentials in this file</li>
                        <li>Database user doesn\'t have permission to create databases</li>
                        <li>MySQL server is not running</li>
                        <li>Hosting doesn\'t support PDO</li>
                    </ul>
                    <br>
                    <p><strong>Solution:</strong> Check your database credentials at the top of this file and try again.</p>
                </div>';
            }
        } else {
            ?>
            <div class="warning">
                <h3>⚠️ Before You Begin</h3>
                <p>Make sure you have updated the database configuration at the top of this file:</p>
                <pre>$db_host = 'localhost';
$db_name = 'sevenheaven_spa';
$db_user = 'your_db_username';
$db_pass = 'your_db_password';</pre>
            </div>
            
            <div class="info">
                <h3>📋 What This Script Does:</h3>
                <ul>
                    <li>Creates the database: <code>sevenheaven_spa</code></li>
                    <li>Creates 3 tables: users, bookings, booking_staff</li>
                    <li>Inserts admin user (username: admin, password: admin123)</li>
                    <li>Inserts 3 demo staff users</li>
                </ul>
            </div>
            
            <div class="info">
                <h3>🔧 How to Get Database Credentials:</h3>
                <ol>
                    <li>Login to cPanel</li>
                    <li>Click "MySQL Databases"</li>
                    <li>Create a new database or use existing</li>
                    <li>Create or use existing database user</li>
                    <li>Add user to database with ALL PRIVILEGES</li>
                    <li>Note down the credentials</li>
                </ol>
            </div>
            
            <form method="POST">
                <button type="submit">🚀 Install Database</button>
            </form>
            <?php
        }
        ?>
    </div>
</body>
</html>
