<?php
    session_start();
    require_once '../../config/config.php';
    include '../../models/notification.php';
?>

<style>
    /* 1. สีตอนปกติ (ยังไม่เอาเมาส์ชี้) */
    .btn-history {
        background-color: white;   /* พื้นหลังขาว */
        border: 1px solid #ddd;    /* ขอบสีเทาอ่อน */
        color: #666;               /* ตัวหนังสือสีเทาเข้ม */
        transition: all 0.3s;      /* เอฟเฟกต์เปลี่ยนสีนุ่มๆ */
    }

    /* 2. สีตอนเอาเมาส์ชี้ (HOVER) - แก้สีตรงนี้ครับ */
    .btn-history:hover {
        background-color: #c990ffff; /* เปลี่ยนเป็นสีม่วง (หรือสีที่คุณต้องการ) */
        color: white;              /* เปลี่ยนตัวหนังสือเป็นสีขาว */
    }
</style>

<header class="py-2 border-bottom">
    <div class="container d-flex flex-wrap justify-content-center mx-auto" style="max-width: 1500px;">
        <a href="/" class="d-flex align-items-center mb-3 mb-lg-0 me-lg-auto link-body-emphasis text-decoration-none">
            <img src="../../assets/images/Nurse_logo.jpg" alt="Logo" width="36" height="auto" class="me-2 rounded">
            <span class="fs-5" style="color: #8a2be2ff;">Nurse System</span> 
        </a>
          
        <div class="d-flex align-items-center">

            <div class="dropdown me-3">
                <a href="#" class="d-flex align-items-center text-decoration-none text-dark position-relative" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" class="bi bi-bell" viewBox="0 0 16 16">
                        <path d="M8 16a2 2 0 0 0 2-2H6a2 2 0 0 0 2 2zM8 1.918l-.797.161A4.002 4.002 0 0 0 4 6c0 .628-.134 2.197-.459 3.742-.16.767-.376 1.566-.663 2.258h10.244c-.287-.692-.502-1.49-.663-2.258C12.134 8.197 12 6.628 12 6a4.002 4.002 0 0 0-3.203-3.92L8 1.917zM14.22 12c.223.447.481.801.78 1H1c.299-.199.557-.553.78-1C2.68 10.2 3 6.88 3 6c0-2.42 1.72-4.44 4.005-4.901a1 1 0 1 1 1.99 0A5.002 5.002 0 0 1 13 6c0 .88.32 4.2 1.22 6z"/>
                    </svg>
                    <?php 
                    $query = "SELECT * FROM notification order by date DESC";
                    if (count(fetchAll($query)) > 0) { 
                    ?>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.6rem;">
                            <?php echo count(fetchAll($query));?>
                        </span>

                    <?php } ?>
                </a>

                <div class="dropdown-menu shadow end-0 p-0 border-0" style="width: 360px; max-width: 90vw; border-radius: 15px;">
                    <div class="d-flex justify-content-between align-items-center p-3">
                        <h5 class="mb-0 text-secondary">การแจ้งเตือน</h5>
                        <button type="button" class="btn-close" aria-label="Close" style="font-size: 0.8rem;"></button> 
                    </div>

                    <div class="notification-body" style="max-height: 400px; overflow-y: auto;">
                        
                        <?php 

                        if (count(fetchAll($query)) > 0) {
                            foreach (fetchAll($query) AS $i) {

                        ?>
                        <a href="../notification.php" class="dropdown-item p-3 border-top d-flex flex-column align-items-start" 
                        style="<?php 
                        if ($i['status'] == 'unread') {
                            echo "font-weight: bold;";
                        }
                        ?>">

                            <div class="d-flex justify-content-between w-100 mb-1">
                                <small class="text-secondary"><?php echo $i['name']; ?></small>
                                <small class="text-muted" style="font-size: 0.8rem;"><?php echo timeAgo($i['date']); ?></small>
                            </div>
                            <span class="text-muted small"><?php echo $i['message']; ?></span>

                        </a>
                        <?php 
                            }
                        } else {
                            echo "No records yet.";
                        }

                        ?>
                    </div>
                    <div class="p-3 border-top">
                        <a href="#" class="btn btn-outline-secondary w-100 rounded-3 py-2 btn-history">ประวัติการแจ้งเตือน</a>
                    </div>
                </div>
            </div>

            <div class="dropdown text-end">
                <a href="#" class="d-flex align-items-center link-body-emphasis text-decoration-none dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                    <span class="me-3" style="color: #525252ff;"><?php echo isset($_SESSION['name']) ? $_SESSION['name'] : 'User'; ?></span>
                    <img src="https://github.com/mdo.png" alt="mdo" width="32" height="32" class="rounded-circle">
                </a>
                <ul class="dropdown-menu text-small shadow">
                    <li><a class="dropdown-item" href="#">โปรไฟล์</a></li>
                    <li><a class="dropdown-item" href="#">การตั้งค่า</a></li>
                    <li><hr class="dropdown-divider" /></li>
                    <li><a class="dropdown-item text-danger" href="../../models/auth/logout.php">ออกจากระบบ</a></li> 
                </ul>
            </div>

        </div>
    </div>
</header>

</html>