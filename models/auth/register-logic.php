<?php
session_start();
require_once '../../config/config.php';

if (isset($_POST['register'])) {
    // 1. รับค่าและป้องกันอักขระพิเศษ (สำคัญมาก! เพื่อกัน SQL Injection)
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password_raw = $_POST['password']; // รับรหัสผ่านดิบมาก่อน
    $password = password_hash($password_raw, PASSWORD_DEFAULT); // เข้ารหัส
    $role_input = $_POST['role'];

    // 2. แปลง Role เป็นตัวเลข
    $role = 0;
    if ($role_input === 'super-admin') {
        $role = 1;
    } elseif ($role_input === 'admin') {
        $role = 2;
    } elseif ($role_input === 'teacher') {
        $role = 3;
    } elseif ($role_input === 'student') {
        $role = 4;
    }

    // ถ้า Role ไม่ถูกต้อง ให้เด้งกลับเลย
    if ($role == 0) {
        $_SESSION['error'] = "Role ไม่ถูกต้อง";
        header("Location: ../../views/register.php");
        exit();
    }

    // 3. เช็คว่ามี Username นี้หรือยัง (User ซ้ำไหม?)
    $sql_check_user = "SELECT username FROM users WHERE username = '$username'";
    $result_check_user = mysqli_query($conn, $sql_check_user);

    // ใช้ mysqli_num_rows เพื่อนับจำนวนแถวที่เจอ
    if (mysqli_num_rows($result_check_user) > 0) {
        // ถ้าเจอมากกว่า 0 แถว แสดงว่าซ้ำ
        $_SESSION['error'] = "Username นี้ถูกใช้งานแล้ว";
        header("Location: ../../views/register.php");
        exit();
    } else {
        // 4. ถ้าไม่ซ้ำ -> เช็คว่ามีรายชื่อในระบบจริงไหม (Student / Faculty)
        
        // กำหนดตารางที่จะไปเช็ค
        $table_to_check = "";
        if ($role == 4) {
            $table_to_check = "student";
        } else {
            // Role 1,2,3 เช็คในตาราง faculty
            $table_to_check = "faculty"; 
        }

        // สมมติว่า Username ที่กรอกมา คือ ID ของนักเรียน/อาจารย์ (แก้ปัญหาตัวแปร $id ไม่มีค่า)
        $id_to_check = $username; 

        $sql_check_db = "SELECT id FROM $table_to_check WHERE id = '$id_to_check'";
        $result_check_db = mysqli_query($conn, $sql_check_db);

        // เช็คว่าเจอรายชื่อไหม
        if (mysqli_num_rows($result_check_db) == 0) {
            // ถ้าไม่เจอ (num_rows เป็น 0)
            $_SESSION['error'] = "ไม่พบรายชื่อรหัส $id_to_check ในฐานข้อมูล";
            header("Location: ../../views/register.php");
            exit();
        } else {
            // 5. เจอรายชื่อครบถ้วน -> บันทึกลงตาราง users
            $sql_insert = "INSERT INTO users (username, password_hash, role_id) 
                           VALUES ('$username', '$password', '$role')";
            
            if (mysqli_query($conn, $sql_insert)) {
                // สมัครสำเร็จ
                header("Location: ../../views/login.php");
                exit();
            } else {
                // Error จาก Database
                $_SESSION['error'] = "เกิดข้อผิดพลาด: " . mysqli_error($conn);
                header("Location: ../../views/register.php");
                exit();
            }
        }
    }
}
?>