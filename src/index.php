<?php require_once 'config/db.php'; ?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>Member Management - 67706499</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow">
            <div class="card-header bg-primary text-white d-flex justify-content-between">
                <h4 class="mb-0">ระบบจัดการข้อมูลสมาชิก</h4>
                <button class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#addModal">เพิ่มสมาชิก</button>
            </div>
            <div class="card-body">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>รหัส</th>
                            <th>ชื่อ-นามสกุล</th>
                            <th>คณะ</th>
                            <th>จัดการ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $stmt = $conn->query("SELECT * FROM members ORDER BY id DESC");
                        while($row = $stmt->fetch()) {
                            echo "<tr>
                                    <td>{$row['member_id']}</td>
                                    <td>{$row['fullname']}</td>
                                    <td>{$row['faculty']}</td>
                                    <td>
                                        <button class='btn btn-warning btn-sm'>แก้ไข</button>
                                        <button class='btn btn-danger btn-sm' onclick='deleteMember({$row['id']})'>ลบ</button>
                                    </td>
                                  </tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal fade" id="addModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="addForm">
                    <div class="modal-header"><h5>เพิ่มสมาชิกใหม่</h5></div>
                    <div class="modal-body">
                        <input type="text" name="member_id" class="form-control mb-2" placeholder="รหัสนักศึกษา" required>
                        <input type="text" name="fullname" class="form-control mb-2" placeholder="ชื่อ-นามสกุล" required>
                        <input type="text" name="faculty" class="form-control mb-2" placeholder="คณะ" required>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ปิด</button>
                        <button type="submit" class="btn btn-primary">บันทึก</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // ฟังก์ชันลบข้อมูล
        function deleteMember(id) {
            if(confirm('ยืนยันการลบข้อมูลนี้?')) {
                $.post('action/member_action.php', {action: 'delete', id: id}, function(res) {
                    if(res === 'success') location.reload();
                });
            }
        }

        // ฟังก์ชันเพิ่มข้อมูล (AJAX)
        $('#addForm').submit(function(e) {
            e.preventDefault();
            $.post('action/member_action.php', $(this).serialize() + '&action=insert', function(res) {
                if(res === 'success') location.reload();
            });
        });
    </script>
</body>
</html>