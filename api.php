<?php
/**
 * Seven Heaven Spa Management System - Backend API
 * Handles all database operations for real-time data synchronization
 */

// Enable error reporting for debugging (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

// Set headers for JSON and CORS
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Database configuration - UPDATE THESE WITH YOUR DETAILS
define('DB_HOST', 'localhost');
define('DB_NAME', 'sevenheaven_spa');
define('DB_USER', 'your_db_username');
define('DB_PASS', 'your_db_password');

// Database connection
function getDbConnection() {
    try {
        $pdo = new PDO(
            "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
            DB_USER,
            DB_PASS,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ]
        );
        return $pdo;
    } catch (PDOException $e) {
        sendError('Database connection failed: ' . $e->getMessage(), 500);
    }
}

// Helper functions
function sendResponse($data, $code = 200) {
    http_response_code($code);
    echo json_encode($data);
    exit();
}

function sendError($message, $code = 400) {
    http_response_code($code);
    echo json_encode(['error' => $message]);
    exit();
}

function getRequestData() {
    return json_decode(file_get_contents('php://input'), true);
}

// Get request method and action
$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

try {
    $pdo = getDbConnection();
    
    switch ($action) {
        
        // ============ USER LOGIN ============
        case 'login':
            if ($method !== 'POST') sendError('Method not allowed', 405);
            
            $data = getRequestData();
            $username = $data['username'] ?? '';
            $password = $data['password'] ?? '';
            
            if (empty($username) || empty($password)) {
                sendError('Username and password required');
            }
            
            $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ? AND active = 1');
            $stmt->execute([$username]);
            $user = $stmt->fetch();
            
            if ($user && password_verify($password, $user['password'])) {
                unset($user['password']);
                sendResponse(['success' => true, 'user' => $user]);
            } else {
                sendError('Invalid credentials', 401);
            }
            break;
        
        // ============ GET ALL USERS ============
        case 'users':
            if ($method !== 'GET') sendError('Method not allowed', 405);
            
            $stmt = $pdo->query('SELECT id, username, name, role, phone, specialization, active FROM users ORDER BY name');
            $users = $stmt->fetchAll();
            sendResponse(['users' => $users]);
            break;
        
        // ============ CREATE USER ============
        case 'create_user':
            if ($method !== 'POST') sendError('Method not allowed', 405);
            
            $data = getRequestData();
            $required = ['username', 'password', 'name', 'role'];
            foreach ($required as $field) {
                if (empty($data[$field])) {
                    sendError("Field '$field' is required");
                }
            }
            
            // Check if username exists
            $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ?');
            $stmt->execute([$data['username']]);
            if ($stmt->fetch()) {
                sendError('Username already exists');
            }
            
            $stmt = $pdo->prepare('
                INSERT INTO users (username, password, name, role, phone, specialization, active)
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ');
            
            $stmt->execute([
                $data['username'],
                password_hash($data['password'], PASSWORD_DEFAULT),
                $data['name'],
                $data['role'],
                $data['phone'] ?? '',
                $data['specialization'] ?? '',
                $data['active'] ?? 1
            ]);
            
            sendResponse(['success' => true, 'id' => $pdo->lastInsertId()]);
            break;
        
        // ============ GET ALL BOOKINGS ============
        case 'bookings':
            if ($method !== 'GET') sendError('Method not allowed', 405);
            
            $stmt = $pdo->query('
                SELECT b.*, GROUP_CONCAT(bs.staff_name) as staff_names
                FROM bookings b
                LEFT JOIN booking_staff bs ON b.id = bs.booking_id
                GROUP BY b.id
                ORDER BY b.date DESC, b.time DESC
            ');
            $bookings = $stmt->fetchAll();
            
            // Parse staff names back to array
            foreach ($bookings as &$booking) {
                $booking['staff'] = $booking['staff_names'] ? explode(',', $booking['staff_names']) : [];
                unset($booking['staff_names']);
                
                // Parse JSON fields
                $booking['completed'] = (bool)$booking['completed'];
                $booking['equipment_checked'] = (bool)$booking['equipment_checked'];
            }
            
            sendResponse(['bookings' => $bookings]);
            break;
        
        // ============ CREATE BOOKING ============
        case 'create_booking':
            if ($method !== 'POST') sendError('Method not allowed', 405);
            
            $data = getRequestData();
            $required = ['customer_name', 'customer_phone', 'customer_address', 'area', 
                        'date', 'time', 'service', 'category', 'duration', 'price', 
                        'staff', 'uber_time', 'payment_status'];
            
            foreach ($required as $field) {
                if (!isset($data[$field])) {
                    sendError("Field '$field' is required");
                }
            }
            
            $pdo->beginTransaction();
            
            try {
                // Insert booking
                $stmt = $pdo->prepare('
                    INSERT INTO bookings (
                        customer_name, customer_phone, customer_address, area,
                        date, time, service, category, duration, price,
                        uber_time, payment_status, payment_method, notes,
                        completed, equipment_checked, created_at
                    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 0, 0, NOW())
                ');
                
                $stmt->execute([
                    $data['customer_name'],
                    $data['customer_phone'],
                    $data['customer_address'],
                    $data['area'],
                    $data['date'],
                    $data['time'],
                    $data['service'],
                    $data['category'],
                    $data['duration'],
                    $data['price'],
                    $data['uber_time'],
                    $data['payment_status'],
                    $data['payment_method'] ?? '',
                    $data['notes'] ?? ''
                ]);
                
                $booking_id = $pdo->lastInsertId();
                
                // Insert staff assignments
                $stmt = $pdo->prepare('INSERT INTO booking_staff (booking_id, staff_name) VALUES (?, ?)');
                foreach ($data['staff'] as $staff_name) {
                    $stmt->execute([$booking_id, $staff_name]);
                }
                
                $pdo->commit();
                sendResponse(['success' => true, 'id' => $booking_id]);
                
            } catch (Exception $e) {
                $pdo->rollBack();
                sendError('Failed to create booking: ' . $e->getMessage());
            }
            break;
        
        // ============ UPDATE BOOKING ============
        case 'update_booking':
            if ($method !== 'POST') sendError('Method not allowed', 405);
            
            $data = getRequestData();
            if (empty($data['id'])) sendError('Booking ID required');
            
            $pdo->beginTransaction();
            
            try {
                // Update booking
                $stmt = $pdo->prepare('
                    UPDATE bookings SET
                        customer_name = ?, customer_phone = ?, customer_address = ?,
                        area = ?, date = ?, time = ?, service = ?, category = ?,
                        duration = ?, price = ?, uber_time = ?, payment_status = ?,
                        payment_method = ?, notes = ?
                    WHERE id = ?
                ');
                
                $stmt->execute([
                    $data['customer_name'],
                    $data['customer_phone'],
                    $data['customer_address'],
                    $data['area'],
                    $data['date'],
                    $data['time'],
                    $data['service'],
                    $data['category'],
                    $data['duration'],
                    $data['price'],
                    $data['uber_time'],
                    $data['payment_status'],
                    $data['payment_method'] ?? '',
                    $data['notes'] ?? '',
                    $data['id']
                ]);
                
                // Delete old staff assignments
                $stmt = $pdo->prepare('DELETE FROM booking_staff WHERE booking_id = ?');
                $stmt->execute([$data['id']]);
                
                // Insert new staff assignments
                $stmt = $pdo->prepare('INSERT INTO booking_staff (booking_id, staff_name) VALUES (?, ?)');
                foreach ($data['staff'] as $staff_name) {
                    $stmt->execute([$data['id'], $staff_name]);
                }
                
                $pdo->commit();
                sendResponse(['success' => true]);
                
            } catch (Exception $e) {
                $pdo->rollBack();
                sendError('Failed to update booking: ' . $e->getMessage());
            }
            break;
        
        // ============ DELETE BOOKING ============
        case 'delete_booking':
            if ($method !== 'POST') sendError('Method not allowed', 405);
            
            $data = getRequestData();
            if (empty($data['id'])) sendError('Booking ID required');
            
            $pdo->beginTransaction();
            
            try {
                $stmt = $pdo->prepare('DELETE FROM booking_staff WHERE booking_id = ?');
                $stmt->execute([$data['id']]);
                
                $stmt = $pdo->prepare('DELETE FROM bookings WHERE id = ?');
                $stmt->execute([$data['id']]);
                
                $pdo->commit();
                sendResponse(['success' => true]);
                
            } catch (Exception $e) {
                $pdo->rollBack();
                sendError('Failed to delete booking: ' . $e->getMessage());
            }
            break;
        
        // ============ MARK EQUIPMENT CHECKED ============
        case 'mark_equipment':
            if ($method !== 'POST') sendError('Method not allowed', 405);
            
            $data = getRequestData();
            if (empty($data['id'])) sendError('Booking ID required');
            
            $stmt = $pdo->prepare('UPDATE bookings SET equipment_checked = 1 WHERE id = ?');
            $stmt->execute([$data['id']]);
            sendResponse(['success' => true]);
            break;
        
        // ============ MARK COMPLETED ============
        case 'mark_completed':
            if ($method !== 'POST') sendError('Method not allowed', 405);
            
            $data = getRequestData();
            if (empty($data['id'])) sendError('Booking ID required');
            
            $stmt = $pdo->prepare('UPDATE bookings SET completed = 1 WHERE id = ?');
            $stmt->execute([$data['id']]);
            sendResponse(['success' => true]);
            break;
        
        default:
            sendError('Invalid action', 404);
    }
    
} catch (Exception $e) {
    sendError('Server error: ' . $e->getMessage(), 500);
}
?>
