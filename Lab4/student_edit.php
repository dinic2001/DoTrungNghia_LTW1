<?php
require_once __DIR__ . "/dao/StudentDAO.php";
require_once __DIR__ . "/includes/header.php";

$studentDAO = new StudentDAO();
$errors = [];
$db_error = "";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ID sinh viên không hợp lệ. <a href='student_index.php'>Quay lại danh sách</a>");
}

$id = (int)$_GET['id'];
$studentData = $studentDAO->getById($id);

if (!$studentData) {
    die("Không tìm thấy sinh viên! <a href='student_index.php'>Quay lại danh sách</a>");
}

$studentCode = $studentData->studentCode;
$fullName    = $studentData->fullName;
$phone       = $studentData->phone;
$gender      = $studentData->gender;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $studentCode = trim($_POST["studentCode"] ?? "");
    $fullName    = trim($_POST["fullName"] ?? "");
    $phone       = trim($_POST["phone"] ?? "");
    $gender      = trim($_POST["gender"] ?? "");

    // 2. Validation dữ liệu mới
    if (empty($studentCode)) {
        $errors[] = "Mã sinh viên không được để trống.";
    }

    if (empty($fullName)) {
        $errors[] = "Họ và tên không được để trống.";
    }

    if (empty($phone)) {
        $errors[] = "Số điện thoại không được để trống.";
    } elseif (!preg_match('/^[0-9]{9,11}$/', $phone)) {
        $errors[] = "Số điện thoại không hợp lệ (chỉ gồm 9-11 chữ số).";
    }

    if (empty($gender)) {
        $errors[] = "Vui lòng chọn giới tính.";
    }

    if (empty($errors)) {
        $student = new Student($studentCode, $fullName, $phone, $gender);
        $student->id = $id;

        if ($studentDAO->update($student)) {
            header("Location: student_index.php");
            exit();
        } else {
            $db_error = "Cập nhật sinh viên thất bại! Vui lòng thử lại.";
        }
    }
}
?>

<div class="container mt-4">
    <h2>Cập nhật thông tin sinh viên</h2>

    <?php if (!empty($errors)): ?>
        <div class="error-box">
            <ul>
                <?php foreach ($errors as $err): ?>
                    <li><?= htmlspecialchars($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if (!empty($db_error)): ?>
        <div class="error-box"><?= htmlspecialchars($db_error) ?></div>
    <?php endif; ?>

    <form method="post">
        <div class="mb-3">
            <label for="studentCode">Mã sinh viên</label>
            <input
                type="text"
                name="studentCode"
                id="studentCode"
                class="form-control"
                value="<?= htmlspecialchars($studentCode) ?>">
        </div>
        <div class="mb-3">
            <label for="fullName">Họ và tên</label>
            <input
                type="text"
                name="fullName"
                id="fullName"
                class="form-control"
                value="<?= htmlspecialchars($fullName) ?>">
        </div>
        <div class="mb-3">
            <label for="phone">Số điện thoại</label>
            <input
                type="text"
                name="phone"
                id="phone"
                class="form-control"
                value="<?= htmlspecialchars($phone) ?>">
        </div>
        <div class="mb-3">
            <label>Giới tính</label>
            <div class="form-check">
                <input
                    class="form-check-input"
                    type="radio"
                    name="gender"
                    value="Nam"
                    <?= ($gender === 'Nam') ? 'checked' : '' ?>>
                <label class="form-check-label">
                    Nam
                </label>
            </div>
            <div class="form-check">
                <input
                    class="form-check-input"
                    type="radio"
                    name="gender"
                    value="Nữ"
                    <?= ($gender === 'Nữ') ? 'checked' : '' ?>>
                <label class="form-check-label">
                    Nữ
                </label>
            </div>
        </div>
        <div class="mb-3">
            <button class="btn btn-primary">
                Cập nhật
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