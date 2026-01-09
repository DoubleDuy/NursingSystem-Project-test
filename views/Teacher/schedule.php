<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Page</title>

    <link rel="stylesheet" href="../../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../../assets/css/bootstrap-icons.min.css">

    <style>
        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .main-layout {
            flex-grow: 1; /* ตัวนี้จะสั่งให้ Sidebar ยืดเต็มจอเองครับ */
        }
    </style>

</head>

<body>
    
    <?php include '../Header/header.php';?>

    <div class="d-flex main-layout">

        <?php include '../Sidebar/sidebar-teacher.php';?>

        <div class="p-5 w-100">
            <h2>ตารางงาน</h2>
        </div>
        
    </div>

    <script src="../../assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>