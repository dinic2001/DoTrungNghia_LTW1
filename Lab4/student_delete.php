<?php
require_once __DIR__ . "/dao/StudentDAO.php";

// 5. Chỉ cho phép gửi yêu cầu xóa bằng phương thức POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Phương thức không hợp lệ! <a href='student_index.php'>Quay lại danh sách</a>");
}

// 6. Kiểm tra id gửi lên từ POST
if (!isset($_POST["id"]) || !is_numeric($_POST["id"])) {
    die("ID sinh viên không hợp lệ! <a href='student_index.php'>Quay lại danh sách</a>");
}

$id = (int)$_POST["id"];
$studentDAO = new StudentDAO();

// 6. Kiểm tra sự tồn tại của sinh viên trước khi xóa
$student = $studentDAO->getById($id);
if (!$student) {
    die("Không tìm thấy sinh viên cần xóa! <a href='student_index.php'>Quay lại danh sách</a>");
}

// 7. Thực hiện xóa: thành công thì chuyển về student_index.php, ngược lại báo lỗi
if ($studentDAO->delete($id)) {
    header("Location: student_index.php");
    exit();
} else {
    echo "Xóa sinh viên thất bại! Vui lòng thử lại. <a href='student_index.php'>Quay lại danh sách</a>";
}
?>