
<?php
// Bat hien thi loi PHP
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>

<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liên hệ với chúng tôi</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: linear-gradient(135deg, #effbf2, #dff5e5);
    min-height: 100vh;
    padding: 35px 15px;
    color: #24523a;
}

.container {
    max-width: 900px;
    margin: auto;
}

.form-card {
    background: white;
    padding: 35px 45px;
    border-radius: 22px;
    box-shadow: 0 10px 35px rgba(30,120,65,0.13);
}

.heading {
    text-align: center;
    margin-bottom: 30px;
}

.heading-icon {
    font-size: 42px;
    color: #209b5b;
    margin-bottom: 10px;
}

.heading h1 {
    color: #126b43;
    font-size: 32px;
    margin-bottom: 10px;
}

.heading p {
    color: #718078;
    font-size: 15px;
}

.decoration {
    color: #28a66a;
    margin-top: 15px;
}

/* FORM */

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 22px;
}

.form-group {
    margin-bottom: 20px;
}

label {
    display: block;
    font-size: 15px;
    font-weight: bold;
    margin-bottom: 9px;
}

.required {
    color: red;
}

input[type="text"],
select,
textarea {
    width: 100%;
    padding: 13px;
    border: 1px solid #d1dfd6;
    border-radius: 9px;
    font-size: 14px;
    font-family: Arial, sans-serif;
    outline: none;
}

input:focus,
select:focus,
textarea:focus {
    border-color: #20a45e;
    box-shadow: 0 0 0 3px rgba(32,164,94,0.1);
}

textarea {
    height: 110px;
    resize: vertical;
}

.subject-group {
    max-width: calc(50% - 11px);
}

/* THONG BAO LOI */

.error {
    display: block;
    color: #dc3545;
    font-size: 12px;
    margin-top: 6px;
    min-height: 15px;
}

/* UPLOAD ANH */

.upload-area {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    padding: 22px;
    min-height: 165px;
    border: 2px dashed #66bd89;
    border-radius: 13px;
    background: #f0fbf4;
}

.upload-info {
    flex: 1;
}

.upload-icon {
    font-size: 36px;
    color: #1a9959;
    margin-bottom: 8px;
}

.upload-info h3 {
    font-size: 16px;
    margin-bottom: 8px;
}

.upload-info p {
    color: #728078;
    font-size: 12px;
    line-height: 1.6;
}

#avatar {
    display: none;
}

.choose-btn {
    display: inline-block;
    margin-top: 13px;
    padding: 12px 23px;
    border-radius: 25px;
    background: #20a45e;
    color: white;
    font-size: 13px;
    font-weight: bold;
    cursor: pointer;
}

.choose-btn:hover {
    background: #107a45;
}

/* ANH XEM TRUOC */

.preview-area {
    display: none;
    width: 190px;
    padding-left: 20px;
    border-left: 1px solid #a5d6b7;
    text-align: center;
}

.preview-area img {
    width: 145px;
    height: 110px;
    object-fit: cover;
    border-radius: 9px;
    border: 1px solid #d1e3d7;
}

#fileName {
    font-size: 11px;
    margin-top: 7px;
    overflow-wrap: anywhere;
}

.remove-btn {
    margin-top: 7px;
    padding: 6px 12px;
    border: none;
    border-radius: 15px;
    color: #bd3030;
    background: #ffe9e9;
    cursor: pointer;
}

/* CAC NUT */

.buttons {
    display: flex;
    justify-content: center;
    gap: 15px;
    margin-top: 25px;
}

.buttons button {
    padding: 13px 30px;
    border-radius: 25px;
    font-size: 14px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.2s;
}

.submit-btn {
    background: #20a45e;
    color: white;
    border: 1px solid #20a45e;
}

.submit-btn:hover {
    background: #107a45;
}

.reset-btn {
    background: white;
    color: #168b4d;
    border: 1px solid #168b4d;
}

.reset-btn:hover {
    background: #eaf8ee;
}

/* KET QUA */

#status {
    display: none;
    margin-top: 20px;
    padding: 14px;
    border-radius: 9px;
    text-align: center;
    font-size: 14px;
}

.success {
    display: block !important;
    color: #126b43;
    background: #e7f8ec;
    border: 1px solid #b6e2c4;
}

.failure {
    display: block !important;
    color: #b52d3b;
    background: #fff0f1;
    border: 1px solid #efc4ca;
}

/* RESPONSIVE */

@media (max-width: 650px) {
    .form-card {
        padding: 25px 18px;
    }

    .heading h1 {
        font-size: 26px;
    }

    .form-row {
        grid-template-columns: 1fr;
        gap: 0;
    }

    .subject-group {
        max-width: 100%;
    }

    .upload-area {
        flex-direction: column;
        align-items: stretch;
    }

    .preview-area {
        width: 100%;
        border-left: none;
        border-top: 1px solid #a5d6b7;
        padding: 15px 0 0;
    }

    .buttons {
        flex-direction: column;
    }
}
</style>
</head>

<body>

<div class="container">

    <div class="form-card">

        <!-- TIEU DE -->
        <div class="heading">
            <div class="heading-icon">✉</div>

            <h1>Liên hệ với chúng tôi</h1>

            <p>Chúng tôi luôn lắng nghe và sẵn sàng hỗ trợ bạn!</p>

            <div class="decoration">──── ♥ ────</div>
        </div>

        <!-- FORM LIEN HE -->
        <form id="contactForm" novalidate>

            <!-- HO TEN VA EMAIL -->
            <div class="form-row">

                <div class="form-group">
                    <label for="fullname">
                        ♟ Họ và tên <span class="required">*</span>
                    </label>

                    <input type="text"
                           id="fullname"
                           placeholder="Nhập họ và tên của bạn...">

                    <small class="error" id="nameError"></small>
                </div>

                <div class="form-group">
                    <label for="email">
                        ✉ Email <span class="required">*</span>
                    </label>

                    <input type="text"
                           id="email"
                           placeholder="Ví dụ: tenban@gmail.com">

                    <small class="error" id="emailError"></small>
                </div>

            </div>

            <!-- CHU DE -->
            <div class="form-group subject-group">

                <label for="subject">▦ Chủ đề</label>

                <select id="subject">
                    <option value="">-- Chọn chủ đề --</option>
                    <option value="Tư vấn thông tin">Tư vấn thông tin</option>
                    <option value="Hỗ trợ kỹ thuật">Hỗ trợ kỹ thuật</option>
                    <option value="Hợp tác">Hợp tác</option>
                    <option value="Góp ý">Góp ý</option>
                    <option value="Khác">Khác</option>
                </select>

            </div>

            <!-- NOI DUNG -->
            <div class="form-group">

                <label for="message">
                    ☁ Nội dung liên hệ <span class="required">*</span>
                </label>

                <textarea id="message"
                          placeholder="Nhập nội dung liên hệ của bạn..."></textarea>

                <small class="error" id="messageError"></small>

            </div>

            <!-- UPLOAD ANH -->
            <div class="form-group">

                <label>
                    Ảnh đại diện <span class="required">*</span>
                </label>

                <div class="upload-area">

                    <div class="upload-info">

                        <div class="upload-icon">☁</div>

                        <h3>Tải ảnh đại diện lên</h3>

                        <p>
                            Chấp nhận ảnh JPG, JPEG, PNG, WEBP
                            (dung lượng tối đa 2MB)
                        </p>

                        <input type="file"
                               id="avatar"
                               accept=".jpg,.jpeg,.png,.webp">

                        <label for="avatar" class="choose-btn">
                            📁 Chọn ảnh từ máy tính
                        </label>

                    </div>

                    <!-- HIEN THI ANH -->
                    <div class="preview-area" id="previewArea">

                        <img id="previewImage" src="" alt="Ảnh đại diện">

                        <p id="fileName"></p>

                        <button type="button"
                                class="remove-btn"
                                id="removeImage">
                            ✕ Xóa ảnh
                        </button>

                    </div>

                </div>

                <small class="error" id="avatarError"></small>

            </div>

            <!-- CAC NUT -->
            <div class="buttons">

                <button type="submit" class="submit-btn">
                    ➤ Gửi liên hệ
                </button>

                <button type="reset" class="reset-btn">
                    ↻ Nhập lại
                </button>

            </div>

            <!-- THONG BAO -->
            <div id="status"></div>

        </form>

    </div>

</div>

<script>

// LAY CAC PHAN TU
const form = document.getElementById("contactForm");

const fullname = document.getElementById("fullname");
const email = document.getElementById("email");
const subject = document.getElementById("subject");
const message = document.getElementById("message");
const avatar = document.getElementById("avatar");

const previewArea = document.getElementById("previewArea");
const previewImage = document.getElementById("previewImage");
const fileName = document.getElementById("fileName");
const statusBox = document.getElementById("status");

// DINH DANG ANH CHO PHEP
const allowedTypes = [
    "image/jpeg",
    "image/png",
    "image/webp"
];

// DUNG LUONG TOI DA 2MB
const maxSize = 2 * 1024 * 1024;

// HAM HIEN THI LOI
function showError(id, content) {
    document.getElementById(id).textContent = content;
}

// XOA CAC LOI
function clearErrors() {
    showError("nameError", "");
    showError("emailError", "");
    showError("messageError", "");
    showError("avatarError", "");
}

// XOA THONG BAO
function clearStatus() {
    statusBox.className = "";
    statusBox.textContent = "";
}

// CHON ANH VA XEM TRUOC
avatar.addEventListener("change", function() {

    const file = this.files[0];

    showError("avatarError", "");
    clearStatus();

    if (!file) {
        previewArea.style.display = "none";
        return;
    }

    // KIEM TRA DINH DANG ANH
    if (!allowedTypes.includes(file.type)) {

        showError(
            "avatarError",
            "Chỉ chấp nhận ảnh JPG, JPEG, PNG hoặc WEBP!"
        );

        this.value = "";
        previewArea.style.display = "none";
        return;
    }

    // KIEM TRA DUNG LUONG
    if (file.size > maxSize) {

        showError(
            "avatarError",
            "Ảnh không được vượt quá 2MB!"
        );

        this.value = "";
        previewArea.style.display = "none";
        return;
    }

    // DOC ANH
    const reader = new FileReader();

    reader.onload = function(event) {

        previewImage.src = event.target.result;

        fileName.textContent = file.name;

        previewArea.style.display = "block";
    };

    reader.readAsDataURL(file);

});

// XOA ANH DA CHON
document.getElementById("removeImage")
.addEventListener("click", function() {

    avatar.value = "";

    previewImage.src = "";

    fileName.textContent = "";

    previewArea.style.display = "none";

    showError("avatarError", "");

    clearStatus();

});

// KIEM TRA DU LIEU KHI GUI FORM
form.addEventListener("submit", function(event) {

    event.preventDefault();

    clearErrors();
    clearStatus();

    let valid = true;

    const nameValue = fullname.value.trim();
    const emailValue = email.value.trim();
    const messageValue = message.value.trim();
    const file = avatar.files[0];

    // 1. KIEM TRA HO TEN
    if (nameValue === "") {

        showError(
            "nameError",
            "Vui lòng nhập họ và tên!"
        );

        valid = false;
    }

    // 2. KIEM TRA EMAIL
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;

    if (emailValue === "") {

        showError(
            "emailError",
            "Vui lòng nhập email!"
        );

        valid = false;

    } else if (!emailRegex.test(emailValue)) {

        showError(
            "emailError",
            "Email không đúng định dạng!"
        );

        valid = false;
    }

    // KIEM TRA NOI DUNG
    if (messageValue === "") {

        showError(
            "messageError",
            "Vui lòng nhập nội dung liên hệ!"
        );

        valid = false;
    }

    // 3. KIEM TRA ANH DAI DIEN
    if (!file) {

        showError(
            "avatarError",
            "Vui lòng chọn ảnh đại diện!"
        );

        valid = false;

    } else if (!allowedTypes.includes(file.type)) {

        showError(
            "avatarError",
            "Định dạng ảnh không hợp lệ!"
        );

        valid = false;

    } else if (file.size > maxSize) {

        showError(
            "avatarError",
            "Ảnh không được vượt quá 2MB!"
        );

        valid = false;
    }

    // NEU DU LIEU KHONG HOP LE
    if (!valid) {

        statusBox.className = "failure";

        statusBox.textContent =
            "Thông tin chưa hợp lệ! Vui lòng kiểm tra lại.";

        return;
    }

    // NEU DU LIEU HOP LE
    statusBox.className = "success";

    statusBox.textContent =
        "✓ Gửi liên hệ thành công! Cảm ơn "
        + nameValue
        + " đã liên hệ với chúng tôi.";

});

// XOA LOI KHI NHAP LAI
fullname.addEventListener("input", function() {
    showError("nameError", "");
    clearStatus();
});

email.addEventListener("input", function() {
    showError("emailError", "");
    clearStatus();
});

message.addEventListener("input", function() {
    showError("messageError", "");
    clearStatus();
});

// NUT NHAP LAI
form.addEventListener("reset", function() {

    setTimeout(function() {

        clearErrors();
        clearStatus();

        previewArea.style.display = "none";

        previewImage.src = "";

        fileName.textContent = "";

    }, 0);

});

</script>

</body>
</html>
