<?php
require_once __DIR__ . "/dao/StudentDAO.php";
require_once __DIR__ . "/includes/header.php";

$studentDAO = new StudentDAO();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student = new Student(
        $_POST["studentCode"],
        $_POST["fullName"],
        $_POST["phone"],
        $_POST["gender"]
    );
    if ($studentDAO->insert($student)) {
        // điều hướng
        header("Location: student_index.php");
        exit;
    } else {
        // Gán lỗi vào biến $message
        $message = "Thêm sinh viên thất bại!";
    }
}
?>
<div class="container mt-4">
    <h2>Thêm sinh viên</h2>
    <?php if (isset($message)) { ?>
        <div class="alert alert-danger">
            <?= $message ?>
        </div>
    <?php } ?>
    <form method="post">
        <div class="mb-3">
            <label for="studentCode">Mã sinh viên</label>
            <input
                type="text"
                name="studentCode"
                id="studentCode"
                class="form-control"
                placeholder="Nhập mã sinh viên"
                required>
        </div>
        <div class="mb-3">
            <label for="fullName">Họ và tên</label>
            <input
                type="text"
                name="fullName"
                id="fullName"
                class="form-control"
                placeholder="Nhập họ và tên"
                required>
        </div>
        <div class="mb-3">
            <label for="phone">Số điện thoại</label>
            <input
                type="text"
                name="phone"
                id="phone"
                placeholder="Nhập số điện thoại"
                class="form-control">
        </div>
        <div class="mb-3">
            <label>Giới tính</label>
            <div class="form-check">
                <input
                    class="form-check-input"
                    type="radio"
                    name="gender"
                    value="Nam"
                    checked>
                <label class="form-check-label">
                    Nam
                </label>
            </div>
            <div class="form-check">
                <input
                    class="form-check-input"
                    type="radio"
                    name="gender"
                    value="Nữ">
                <label class="form-check-label">
                    Nữ
                </label>
            </div>
        </div>
        <div class="mb-3">
            <button class="btn btn-primary">
            Lưu
        </button>
        <a href="student_index.php"
            class="btn btn-secondary">
            Quay lại
        </a>
        </div>
    </form>
</div>

<?php
require_once __DIR__ . "/includes/footer.php";
?>