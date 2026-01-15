<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once 'dbconnect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    $username = mysqli_real_escape_string($conn, trim($data['username']));
    $email = mysqli_real_escape_string($conn, trim($data['email']));
    $password = trim($data['password']);
    $full_name = mysqli_real_escape_string($conn, trim($data['full_name']));
    $phone = mysqli_real_escape_string($conn, trim($data['phone']));
    
    // Validasi input
    if (empty($username) || empty($email) || empty($password) || empty($full_name)) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Semua field wajib diisi'
        ]);
        exit;
    }
    
    // Validasi email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Format email tidak valid'
        ]);
        exit;
    }
    
    // Cek email atau username sudah terdaftar
    $check_query = "SELECT id FROM users WHERE email = '$email' OR username = '$username'";
    $check_result = mysqli_query($conn, $check_query);
    
    if (mysqli_num_rows($check_result) > 0) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Email atau username sudah terdaftar'
        ]);
        exit;
    }
    
    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    // Insert user baru
    $insert_query = "INSERT INTO users (username, email, password, full_name, phone) 
                     VALUES ('$username', '$email', '$hashed_password', '$full_name', '$phone')";
    
    if (mysqli_query($conn, $insert_query)) {
        $user_id = mysqli_insert_id($conn);
        
        echo json_encode([
            'status' => 'success',
            'message' => 'Registrasi berhasil',
            'data' => [
                'id' => $user_id,
                'username' => $username,
                'email' => $email,
                'full_name' => $full_name
            ]
        ]);
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Registrasi gagal: ' . mysqli_error($conn)
        ]);
    }
    
    mysqli_close($conn);
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Method tidak diizinkan'
    ]);
}
?>
