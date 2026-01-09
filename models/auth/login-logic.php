<?php
    session_start();
    require_once '../../config/config.php';

    if(isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // 1. ใช้ LEFT JOIN เชื่อมตาราง users กับ student
    // โดยเชื่อม username ของ users เข้ากับ id ของ student
    $sql = "SELECT users.*, 
                    student.title AS student_title,
                    student.first_name AS student_first_name,
                    student.last_name AS student_last_name,
                    faculty.title AS faculty_title,
                    faculty.first_name_th AS faculty_first_name,
                    faculty.last_name_th AS faculty_last_name
            FROM users 
            LEFT JOIN student ON users.username = student.id
            LEFT JOIN faculty ON users.username = faculty.id
            WHERE users.username = '$username'";

    $result = $conn->query($sql);

    if($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if(password_verify($password, $user['password_hash'])) {
            
            $_SESSION['username'] = $user['username'];

            if ($user['role_id'] == 4) {
                $_SESSION['name'] = $user['student_title'] . '' . $user['student_first_name'] . ' ' . $user['student_last_name'];
            } else {
                $_SESSION['name'] = $user['faculty_title'] . '' . $user['faculty_first_name'] . ' ' . $user['faculty_last_name'];
            }

            
            if($user['role_id'] == 1) {
                header("Location: ../../views/SuperAdmin/superadmin-page.php");
            } else if ($user['role_id'] == 2) {
                header("Location: ../../views/Admin/admin-page.php");
            } else if ($user['role_id'] == 3) {
                header("Location: ../../views/Teacher/teacher-page.php");
            } else if ($user['role_id'] == 4) {
                header("Location: ../../views/Student/student-page.php");
            }
            exit();
        }
        }
    }

    $_SESSION['error'] = 'กรอก Username หรือ Password ผิด';
    header("Location: ../../views/login.php");
    exit();
    

    
?>