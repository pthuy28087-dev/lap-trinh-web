<?php
$hoTen = "Ngô Phương Thuỳ";
$maSinhVien = "225002044";
$lop = "Công nghệ thông tin D2025B";
$monHoc = "Lập trình Web";

$duAn = [
    [
        "ten" => "Bài thực hành Lập trình Web",
        "vai_tro" => "Thực hiện cá nhân",
        "cong_nghe" => "HTML, PHP",
        "mo_ta" => "Các bài thực hành theo từng buổi học."
    ],
    [
        "ten" => "Trang giới thiệu bản thân",
        "vai_tro" => "Thực hiện cá nhân",
        "cong_nghe" => "HTML, CSS, PHP",
        "mo_ta" => "Hiển thị thông tin sinh viên và danh sách dự án bằng PHP."
    ]
];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Giới thiệu - <?php echo htmlspecialchars($hoTen); ?></title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 30px auto; padding: 0 15px; line-height: 1.6; }
        .box { border: 1px solid #ddd; border-radius: 8px; padding: 15px; margin-bottom: 15px; background: #fafafa; }
    </style>
</head>
<body>
    <h1>GIỚI THIỆU BẢN THÂN</h1>
    <div class="box">
        <p><strong>Họ và tên:</strong> <?php echo htmlspecialchars($hoTen); ?></p>
        <p><strong>Mã sinh viên:</strong> <?php echo htmlspecialchars($maSinhVien); ?></p>
        <p><strong>Lớp:</strong> <?php echo htmlspecialchars($lop); ?></p>
        <p><strong>Môn học:</strong> <?php echo htmlspecialchars($monHoc); ?></p>
    </div>

    <h2>Các dự án đã làm</h2>
    <?php foreach ($duAn as $da): ?>
        <div class="box">
            <h3><?php echo htmlspecialchars($da["ten"]); ?></h3>
            <p><strong>Vai trò:</strong> <?php echo htmlspecialchars($da["vai_tro"]); ?></p>
            <p><strong>Công nghệ:</strong> <?php echo htmlspecialchars($da["cong_nghe"]); ?></p>
            <p><?php echo htmlspecialchars($da["mo_ta"]); ?></p>
        </div>
    <?php endforeach; ?>
</body>
</html>
