<?php
require_once __DIR__ . "/../models/Student.php";

$host = 'localhost';
$dbname = 'dotrungnghia_mydb1';
$username = 'root';
$password = '';

$students = [];
$keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';
$message = '';
$messageType = 'success'; // 'success' hoặc 'danger'
$editStudent = null;

try {
    $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";
    $pdo = new PDO($dsn, $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // 1. XỬ LÝ XÓA SINH VIÊN (DELETE)
    if (isset($_GET['action']) && $_GET['action'] === 'delete' && !empty($_GET['code'])) {
        $sql = "DELETE FROM students WHERE studentcode = :studentcode";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':studentcode' => $_GET['code']]);

        if ($stmt->rowCount() > 0) {
            $message = "Đã xóa sinh viên có mã " . htmlspecialchars($_GET['code']) . " thành công!";
        } else {
            $message = "Không tìm thấy sinh viên để xóa.";
            $messageType = 'warning';
        }
    }

    // 2. XỬ LÝ THÊM HOẶC CẬP NHẬT SINH VIÊN (INSERT / UPDATE)
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $actionType = $_POST['action_type'] ?? 'add';
        $studentCode = trim($_POST['studentcode'] ?? '');
        $fullName = trim($_POST['fullname'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $gender = $_POST['gender'] ?? 'Nam';

        // Khởi tạo đối tượng Student từ dữ liệu form
        $svObj = new Student($studentCode, $fullName, $phone, $gender);

        if ($actionType === 'add') {
            // Kiểm tra trùng mã sinh viên trước khi thêm
            $checkStmt = $pdo->prepare("SELECT COUNT(*) FROM students WHERE studentcode = :studentcode");
            $checkStmt->execute([':studentcode' => $svObj->studentCode]);

            if ($checkStmt->fetchColumn() > 0) {
                $message = "Lỗi: Mã sinh viên '" . htmlspecialchars($svObj->studentCode) . "' đã tồn tại!";
                $messageType = 'danger';
            } else {
                $sql = "INSERT INTO students (studentcode, fullname, phone, gender) 
                        VALUES (:studentcode, :fullname, :phone, :gender)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    ':studentcode' => $svObj->studentCode,
                    ':fullname'    => $svObj->fullName,
                    ':phone'       => $svObj->phone,
                    ':gender'      => $svObj->gender
                ]);
                $message = "Thêm sinh viên '" . htmlspecialchars($svObj->fullName) . "' thành công!";
            }
        } elseif ($actionType === 'update') {
            $sql = "UPDATE students 
                    SET fullname = :fullname, phone = :phone, gender = :gender 
                    WHERE studentcode = :studentcode";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':fullname'    => $svObj->fullName,
                ':phone'       => $svObj->phone,
                ':gender'      => $svObj->gender,
                ':studentcode' => $svObj->studentCode
            ]);
            $message = "Cập nhật thông tin sinh viên '" . htmlspecialchars($svObj->studentCode) . "' thành công!";
        }
    }

    // 3. LẤY THÔNG TIN SINH VIÊN CẦN SỬA ĐỂ ĐỔ LÊN FORM
    if (isset($_GET['action']) && $_GET['action'] === 'edit' && !empty($_GET['code'])) {
        $stmt = $pdo->prepare("SELECT * FROM students WHERE studentcode = :studentcode");
        $stmt->execute([':studentcode' => $_GET['code']]);
        if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $editStudent = new Student(
                $row['studentcode'],
                $row['fullname'],
                $row['phone'],
                $row['gender']
            );
        }
    }

    // 4. TÌM KIẾM VÀ HIỂN THỊ DANH SÁCH SINH VIÊN (SELECT)
    if ($keyword !== '') {
        $sql = "SELECT * FROM students WHERE fullname LIKE :keyword";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':keyword' => "%$keyword%"]);
    } else {
        $sql = "SELECT * FROM students";
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
    }

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $students[] = new Student(
            $row['studentcode'],
            $row['fullname'],
            $row['phone'],
            $row['gender']
        );
    }
} catch (PDOException $e) {
    $message = "Lỗi kết nối hoặc truy vấn CSDL: " . $e->getMessage();
    $messageType = 'danger';
} finally {
    $pdo = null;
}
?>

<?php
require_once __DIR__ . "/../includes/header.php";
?>

<main>
    <div class="container my-4">
        <h3 class="mb-3">QUẢN LÝ SINH VIÊN</h3>

        <!-- Thông báo kết quả thao tác -->
        <?php if ($message): ?>
            <div class="alert alert-<?= $messageType ?> alert-dismissible fade show" role="alert">
                <?= $message ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- Form Thêm / Sửa sinh viên -->
        <div class="card mb-4">
            <div class="card-header bg-light fw-bold">
                <?= $editStudent ? 'Cập nhật thông tin sinh viên' : 'Thêm sinh viên mới' ?>
            </div>
            <div class="card-body">
                <form method="POST" action="test-pdo4.php" class="row g-3">
                    <input type="hidden" name="action_type" value="<?= $editStudent ? 'update' : 'add' ?>">

                    <div class="col-md-3">
                        <label class="form-label">Mã SV</label>
                        <input type="text"
                            name="studentcode"
                            class="form-control"
                            required
                            value="<?= $editStudent ? htmlspecialchars($editStudent->studentCode) : '' ?>"
                            <?= $editStudent ? 'readonly' : '' ?>>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Họ tên</label>
                        <input type="text"
                            name="fullname"
                            class="form-control"
                            required
                            value="<?= $editStudent ? htmlspecialchars($editStudent->fullName) : '' ?>">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Điện thoại</label>
                        <input type="text"
                            name="phone"
                            class="form-control"
                            value="<?= $editStudent ? htmlspecialchars($editStudent->phone) : '' ?>">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Giới tính</label>
                        <select name="gender" class="form-select">
                            <option value="Nam" <?= ($editStudent && $editStudent->gender === 'Nam') ? 'selected' : '' ?>>Nam</option>
                            <option value="Nữ" <?= ($editStudent && $editStudent->gender === 'Nữ') ? 'selected' : '' ?>>Nữ</option>
                        </select>
                    </div>

                    <div class="col-12 d-flex justify-content-end">
                        <?php if ($editStudent): ?>
                            <button type="submit" class="btn btn-warning">Cập nhật</button>
                            <a href="test-pdo4.php" class="btn btn-secondary mx-1">Hủy</a>
                        <?php else: ?>
                            <button type="submit" class="btn btn-success">Thêm sinh viên</button>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>

        <!-- Form tìm kiếm sử dụng phương thức GET -->
        <form method="GET" action="test-pdo4.php" class="d-flex gap-2 mb-3">
            <input type="text"
                name="keyword"
                class="form-control"
                placeholder="Nhập họ tên sinh viên..."
                value="<?= htmlspecialchars($keyword) ?>">
            <button type="submit" class="btn btn-primary text-nowrap">Tìm kiếm</button>
            <?php if ($keyword !== ''): ?>
                <a href="test-pdo4.php" class="btn btn-outline-secondary text-nowrap">Tất cả</a>
            <?php endif; ?>
        </form>

        <p class="text-muted">Tìm thấy <?= count($students) ?> sinh viên</p>

        <!-- Bảng hiển thị danh sách sinh viên -->
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>STT</th>
                    <th>Mã SV</th>
                    <th>Họ tên</th>
                    <th>Điện thoại</th>
                    <th>Giới tính</th>
                    <th class="text-center" style="width: 150px;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($students) > 0): ?>
                    <?php foreach ($students as $index => $sv): ?>
                        <tr>
                            <td class="text-center"><?= $index + 1 ?></td>
                            <td><?= htmlspecialchars($sv->studentCode) ?></td>
                            <td><?= htmlspecialchars($sv->fullName) ?></td>
                            <td><?= htmlspecialchars($sv->phone) ?></td>
                            <td><?= htmlspecialchars($sv->gender) ?></td>
                            <td class="text-center">
                                <a href="test-pdo4.php?action=edit&code=<?= urlencode($sv->studentCode) ?>"
                                    class="btn btn-sm btn-warning">Sửa</a>
                                <a href="test-pdo4.php?action=delete&code=<?= urlencode($sv->studentCode) ?>"
                                    class="btn btn-sm btn-danger"
                                    onclick="return confirm('Bạn có chắc chắn muốn xóa sinh viên <?= htmlspecialchars($sv->fullName) ?> không?');">Xóa</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted">Không tìm thấy sinh viên nào phù hợp.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

<?php
require_once __DIR__ . "/../includes/footer.php";
?>