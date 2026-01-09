<?php

    require_once '../../config/config-notif.php';

    function fetchAll($query) {
        $conn = new PDO(DBINFO, DBUSER, DBPASS);
        $stmt = $conn->query($query);
        return $stmt->fetchAll();
    }

    function performQuery($query) {
        $conn = new PDO(DBINFO, DBUSER, DBPASS);
        $stmt = $conn->prepare($query);
        if ($stmt->execute()) {
            return true;
        } else {
            return false;
        }
    }

    function timeAgo($datetime) {
        $time_ago = strtotime($datetime);
        $current_time = time();
        $time_difference = $current_time - $time_ago;
        $seconds = $time_difference;

        $minutes = round($seconds / 60);           // นาที
        $hours   = round($seconds / 3600);         // ชั่วโมง
        $days    = round($seconds / 86400);        // วัน
        $weeks   = round($seconds / 604800);       // สัปดาห์
        $months  = round($seconds / 2629440);      // เดือน
        $years   = round($seconds / 31553280);     // ปี

        if ($seconds <= 60) {
            return "เมื่อสักครู่";
        } else if ($minutes <= 60) {
            return "$minutes นาที";
        } else if ($hours <= 24) {
            return "$hours ชั่วโมง";
        } else if ($days <= 7) {
            return "$days วัน";
        } else if ($weeks <= 4.3) {
            return "$weeks สัปดาห์";
        } else if ($months <= 12) {
            return "$months เดือน";
        } else {
            return "$years ปี";
        }
    }

?>