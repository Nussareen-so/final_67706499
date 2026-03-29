<?php
require_once '../config/db.php';

if (isset($_POST['action'])) {
    if ($_POST['action'] == 'insert') {
        $stmt = $conn->prepare("INSERT INTO members (member_id, fullname, faculty) VALUES (?, ?, ?)");
        $stmt->execute([$_POST['member_id'], $_POST['fullname'], $_POST['faculty']]);
        echo "success";
    }

    if ($_POST['action'] == 'delete') {
        $stmt = $conn->prepare("DELETE FROM members WHERE id = ?");
        $stmt->execute([$_POST['id']]);
        echo "success";
    }
    
    // หนูสามารถเพิ่มส่วนของ Update ได้ในลักษณะเดียวกันค่ะ
}
?>