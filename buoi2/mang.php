
<?php
// Ham tinh diem tong ket
function tinhDiem($a11, $a12, $a2) {
    return $a11 * 0.3 + $a12 * 0.3 + $a2 * 0.4;
}

// Ham phan loai
function phanLoai($diem) {
    if ($diem >= 8) {
        return "Giỏi";
    } elseif ($diem >= 6.5) {
        return "Khá";
    } elseif ($diem >= 5) {
        return "Trung bình";
    } else {
        return "Chưa đạt";
    }
}

// Mang 5 sinh vien
$sinhVien = [
    ["masv"=>"23001", "name"=>"Nguyễn Đức Quý Quân", "class"=>"CNTT01", "A11"=>8, "A12"=>7, "A2"=>9],
    ["masv"=>"23002", "name"=>"Ngô Phương Thuỳ", "class"=>"CNTT01", "A11"=>7, "A12"=>8, "A2"=>8],
    ["masv"=>"23003", "name"=>"Nguyễn Mỹ Uyên", "class"=>"CNTT02", "A11"=>9, "A12"=>8, "A2"=>8],
    ["masv"=>"23004", "name"=>"Phạm Thị Hải Yến", "class"=>"CNTT02", "A11"=>6, "A12"=>7, "A2"=>6],
    ["masv"=>"23005", "name"=>"Nguyễn Thị Thu Hiền", "class"=>"CNTT03", "A11"=>5, "A12"=>6, "A2"=>5]
];

// Xu ly form
$loi = [];
$ketQua = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $masv = trim($_POST["masv"] ?? "");
    $name = trim($_POST["name"] ?? "");
    $class = trim($_POST["class"] ?? "");
    $a11 = $_POST["A11"] ?? "";
    $a12 = $_POST["A12"] ?? "";
    $a2 = $_POST["A2"] ?? "";

    // Kiem tra du lieu
    if (!preg_match('/^[0-9]{5}$/', $masv)) {
        $loi[] = "Mã sinh viên phải gồm đúng 5 chữ số.";
    }

    if ($name == "") {
        $loi[] = "Vui lòng nhập họ tên.";
    }

    if ($class == "") {
        $loi[] = "Vui lòng nhập lớp.";
    }

    $dsDiem = ["A11"=>$a11, "A12"=>$a12, "A2"=>$a2];

    foreach ($dsDiem as $ten => $diem) {
        if ($diem === "" || !is_numeric($diem)) {
            $loi[] = "Điểm $ten phải là số.";
        } elseif ($diem < 0 || $diem > 10) {
            $loi[] = "Điểm $ten phải từ 0 đến 10.";
        }
    }

    // Kiem tra ma sinh vien trung
    foreach ($sinhVien as $sv) {
        if ($masv == $sv["masv"]) {
            $loi[] = "Mã sinh viên đã tồn tại.";
            break;
        }
    }

    // Tinh diem neu du lieu hop le
    if (empty($loi)) {
        $diemTK = tinhDiem($a11, $a12, $a2);

        $ketQua = [
            "masv" => $masv,
            "name" => $name,
            "diem" => $diemTK,
            "xeploai" => phanLoai($diemTK)
        ];
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý điểm sinh viên</title>

    <style>
        body {
            font-family: Arial;
            background-color: #f4f7fb;
            margin: 30px;
        }

        h2 {
            color: #24558a;
            text-align: center;
        }

        .container {
            width: 95%;
            margin: auto;
        }

        .box {
            background: white;
            padding: 20px;
            margin-bottom: 25px;
            border: 1px solid #ddd;
            border-radius: 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: center;
        }

        th {
            background-color: #dceafa;
            color: #244d78;
        }

        tr:nth-child(even) {
            background-color: #f5f8fc;
        }

        input {
            width: 95%;
            padding: 9px;
            margin-top: 6px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        .form-group {
            margin-bottom: 15px;
            width: 48%;
            display: inline-block;
        }

        button {
            background-color: #2865a0;
            color: white;
            border: none;
            padding: 10px 22px;
            border-radius: 4px;
            cursor: pointer;
        }

        button:hover {
            background-color: #174878;
        }

        .error {
            color: red;
            margin-top: 15px;
        }

        .result {
            background: #e7f5e9;
            padding: 15px;
            margin-top: 20px;
            color: #216b35;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>QUẢN LÝ ĐIỂM SINH VIÊN</h2>

    <!-- YEU CAU 1 -->
    <div class="box">

        <h3>1. Danh sách sinh viên</h3>

        <table>
            <tr>
                <th>STT</th>
                <th>Mã sinh viên</th>
                <th>Họ và tên</th>
                <th>Lớp</th>
                <th>A11 (30%)</th>
                <th>A12 (30%)</th>
                <th>A2 (40%)</th>
                <th>Điểm tổng kết</th>
                <th>Xếp loại</th>
            </tr>

            <?php foreach ($sinhVien as $i => $sv) {
                $diem = tinhDiem($sv["A11"], $sv["A12"], $sv["A2"]);
            ?>

            <tr>
                <td><?php echo $i + 1; ?></td>
                <td><?php echo $sv["masv"]; ?></td>
                <td><?php echo htmlspecialchars($sv["name"]); ?></td>
                <td><?php echo $sv["class"]; ?></td>
                <td><?php echo $sv["A11"]; ?></td>
                <td><?php echo $sv["A12"]; ?></td>
                <td><?php echo $sv["A2"]; ?></td>
                <td><?php echo number_format($diem, 2); ?></td>
                <td><?php echo phanLoai($diem); ?></td>
            </tr>

            <?php } ?>

        </table>

    </div>

    <!-- YEU CAU 2 -->
    <div class="box">

        <h3>2. Nhập thông tin sinh viên</h3>

        <form method="POST">

            <div class="form-group">
                <label>Mã sinh viên:</label><br>
                <input type="text" name="masv" maxlength="5"
                placeholder="Nhập mã 5 chữ số"
                value="<?php echo htmlspecialchars($_POST['masv'] ?? ''); ?>"
                required>
            </div>

            <div class="form-group">
                <label>Họ và tên:</label><br>
                <input type="text" name="name"
                placeholder="Nhập họ tên"
                value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>"
                required>
            </div>

            <div class="form-group">
                <label>Lớp:</label><br>
                <input type="text" name="class"
                placeholder="Nhập lớp"
                value="<?php echo htmlspecialchars($_POST['class'] ?? ''); ?>"
                required>
            </div>

            <div class="form-group">
                <label>Điểm A11:</label><br>
                <input type="number" name="A11" min="0" max="10"
                step="0.1" placeholder="Nhập điểm A11"
                value="<?php echo htmlspecialchars($_POST['A11'] ?? ''); ?>"
                required>
            </div>

            <div class="form-group">
                <label>Điểm A12:</label><br>
                <input type="number" name="A12" min="0" max="10"
                step="0.1" placeholder="Nhập điểm A12"
                value="<?php echo htmlspecialchars($_POST['A12'] ?? ''); ?>"
                required>
            </div>

            <div class="form-group">
                <label>Điểm A2:</label><br>
                <input type="number" name="A2" min="0" max="10"
                step="0.1" placeholder="Nhập điểm A2"
                value="<?php echo htmlspecialchars($_POST['A2'] ?? ''); ?>"
                required>
            </div>

            <br><br>

            <button type="submit">Tính điểm</button>

        </form>

        <!-- Hien thi loi -->
        <?php if (!empty($loi)) { ?>
            <div class="error">
                <?php foreach ($loi as $l) { ?>
                    <p><?php echo htmlspecialchars($l); ?></p>
                <?php } ?>
            </div>
        <?php } ?>

        <!-- Hien thi ket qua -->
        <?php if ($ketQua != null) { ?>

            <div class="result">
                <h3>Kết quả sinh viên</h3>

                <p>Mã sinh viên: <?php echo htmlspecialchars($ketQua["masv"]); ?></p>

                <p>Họ tên: <?php echo htmlspecialchars($ketQua["name"]); ?></p>

                <p>Điểm tổng kết:
                <?php echo number_format($ketQua["diem"], 2); ?></p>

                <p>Xếp loại: <?php echo $ketQua["xeploai"]; ?></p>
            </div>

        <?php } ?>

    </div>

</div>

</body>
</html>


