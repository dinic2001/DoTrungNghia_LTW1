<?php
require_once __DIR__ . "/../models/Student.php";

$host = 'localhost';
$dbname = 'dotrungnghia_mydb1';
$username = 'root';
$password = '';

$students = [];
$keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';
$error = '';

try {
    $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";
    $pdo = new PDO($dsn, $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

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
    $error = "Lỗi kết nối hoặc truy vấn CSDL: " . $e->getMessage();
} finally {
    $pdo = null;
}
?>

<?php
require_once __DIR__ . "/../includes/header.php";
?>

<main>
    <div class="container mt-4">
        <h3 class="mb-3">DANH SÁCH SINH VIÊN</h3>

        <!-- Form tìm kiếm sử dụng phương thức GET -->
        <form method="GET" action="" class="d-flex gap-2 mb-3">
            <input type="text"
                name="keyword"
                class="form-control"
                placeholder="Nhập họ tên sinh viên..."
                value="<?= htmlspecialchars($keyword) ?>">
            <button type="submit" class="btn btn-primary text-nowrap">Tìm kiếm</button>
        </form>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php else: ?>
            <p class="text-muted">Tìm thấy <?= count($students) ?> sinh viên</p>

            <table class="table">
                <thead>
                    <tr>
                        <th>STT</th>
                        <th>Mã SV</th>
                        <th>Họ tên</th>
                        <th>Điện thoại</th>
                        <th>Giới tính</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($students) > 0): ?>
                        <?php foreach ($students as $index => $sv): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><?= htmlspecialchars($sv->studentCode) ?></td>
                                <td><?= htmlspecialchars($sv->fullName) ?></td>
                                <td><?= htmlspecialchars($sv->phone) ?></td>
                                <td><?= htmlspecialchars($sv->gender) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted">Không tìm thấy sinh viên nào phù hợp.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</main>

<?php
require_once __DIR__ . "/../includes/footer.php";
?>