<?php
    // หาชื่อไฟล์ปัจจุบัน (เช่น admin-page.php) ไว้ตรงนี้เลย
    $current_page = basename($_SERVER['PHP_SELF']);
?>

<style>
    /* เปลี่ยนสีพื้นหลังของปุ่มที่ Active (ที่เลือกอยู่) */
    .nav-pills .nav-link {
        color: #525252ff !important;              /* สีตัวอักษร (แนะนำให้เป็นสีขาวหรือสีอ่อน) */
    }

    /* เปลี่ยนสีพื้นหลังของปุ่มที่ Active (ที่เลือกอยู่) */
    .nav-pills .nav-link.active {
        background-color: #8A2BE2 !important; /* ใส่สีที่ต้องการตรงนี้ (ตัวอย่าง: สีม่วง) */
        color: white !important;              /* สีตัวอักษร (แนะนำให้เป็นสีขาวหรือสีอ่อน) */
    }

    /* (แถม) เปลี่ยนสีตอนเอาเมาส์ไปชี้ (Hover) ให้สวยงาม */
    .nav-pills .nav-link:hover {
        background-color: #f0f0f0; /* สีพื้นหลังตอนชี้ (สีเทาอ่อน) */
        color: #8A2BE2;            /* สีตัวอักษรตอนชี้ */
    }
</style>

<div class="d-flex flex-column flex-shrink-0 p-3 bg-light border-end" style="width: 280px;">
    <ul class="nav nav-pills flex-column mb-auto">
        <li class="nav-item">
            <a href="teacher-page.php" class="nav-link <?php echo ($current_page == 'teacher-page.php') ? 'active' : 'link-body-emphasis'; ?>" aria-current="page">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-house-door-fill me-2" viewBox="0 0 16 16">
                    <path d="M6.5 14.5v-3.505c0-.245.25-.495.5-.495h2c.25 0 .5.25.5.5v3.5a.5.5 0 0 0 .5.5h4a.5.5 0 0 0 .5-.5v-7a.5.5 0 0 0-.146-.354L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293L8.354 1.146a.5.5 0 0 0-.708 0l-6 6A.5.5 0 0 0 1.5 7.5v7a.5.5 0 0 0 .5.5h4a.5.5 0 0 0 .5-.5Z"/>
                </svg>
                หน้าหลัก
            </a>
        </li>

        <li>
            <a href="schedule.php" class="nav-link <?php echo ($current_page == 'schedule.php') ? 'active' : 'link-body-emphasis'; ?>">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-table me-2" viewBox="0 0 16 16">
                    <path d="M0 2a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2zm15 2h-4v3h4zm0 4h-4v3h4zm0 4h-4v3h3a1 1 0 0 0 1-1zm-5 3v-3H6v3zm-5 0v-3H1v2a1 1 0 0 0 1 1zm-4-4h4V8H1zm0-4h4V4H1zm5-3v3h4V4zm4 4H6v3h4z"/>
                </svg>
                ตารางงาน
            </a>
        </li>
    </ul>
</div>