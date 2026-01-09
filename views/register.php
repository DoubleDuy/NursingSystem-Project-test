<?php
    session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/bootstrap.icons.min.css">

    <style>
        .bd-placeholder-img {
        font-size: 1.125rem;
        text-anchor: middle;
        -webkit-user-select: none;
        -moz-user-select: none;
        user-select: none;
        }

        @media (min-width: 768px) {
        .bd-placeholder-img-lg {
            font-size: 3.5rem;
        }
        }
    </style>

    <link rel="stylesheet" href="../assets/css/signin.css">

</head>


<body class="text-center bg-light d-flex align-items-center py-4" style="height: 100vh;">

    <main class="form-signin">
        
        <div class="card shadow border-0" style="border-radius: 25px;">
            <div class="card-body p-4 p-sm-5">
                
                <form action="../models/auth/register-logic.php" method="post">
                    <img class="mb-4" src="../assets/images/Nurse_logo.jpg" alt="logo" width="85" height="auto">
                    <h1 class="h3 mb-3 fw-normal">ลงทะเบียน</h1>

                    <?php if(isset($_SESSION['error'])): ?>
                        <div class="alert alert-danger" role="alert">
                            <?php 
                                echo $_SESSION['error']; 
                                unset($_SESSION['error']); // ลบ session ทิ้งเมื่อแสดงผลแล้ว
                            ?>
                        </div>
                    <?php endif; ?>

                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" id="floatingInput" name="username" placeholder="Username" required>
                        <label for="floatingInput">Username</label>
                    </div>
                    <div class="form-floating mb-3"> 
                        <input type="password" class="form-control" id="floatingPassword" name="password" placeholder="Password" required>
                        <label for="floatingPassword">Password</label>
                    </div>

                    <div class="mb-3">
                        <select class="form-select py-3" id="role" name="role" aria-label="Role">
                            <option selected disabled>--- Select Role ---</option>
                            <option value="super-admin">Super Admin</option>
                            <option value="admin">Admin</option>
                            <option value="teacher">Teacher</option>
                            <option value="student">Student</option>
                        </select>
                    </div>
                    
                    <button class="w-100 btn btn-lg btn-primary" type="submit" name="register" style="margin-bottom: 25px;">ลงทะเบียน</button>

                    <p>ลงทะเบียนแล้ว <a href="login.php">เข้าสู่ระบบ</a></p>
                </form>

            </div>
        </div>

    </main>

    <script src="../assets/js/bootstrap.min.js"></script>
</body>
<script src="../assets/js/bootstrap.min.js"></script>
</html>