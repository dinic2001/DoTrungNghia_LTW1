<?php
require_once __DIR__ . "/../config/Database.php";
require_once __DIR__ . "/../models/Student.php";

class StudentDAO
{
    // kết nối
    private mysqli $conn;
    // Constructor
    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
    }
    // Lấy danh sách sinh viên
    public function getAll()
    {
        // viết câu lệnh
        $sql = "SELECT * FROM students ORDER BY id DESC";
        // thực thi câu lệnh
        $result = $this->conn->query($sql);
        $students = [];
        // Đọc từng dòng dữ liệu
        while ($row = $result->fetch_assoc()) {
            $student = new Student(
                $row["studentcode"],
                $row["fullname"],
                $row["phone"],
                $row["gender"]
            );
            $student->id = $row["id"];
            $student->createdAt = $row["created_at"];
            $students[] = $student;
        }
        return $students;
    }
}
