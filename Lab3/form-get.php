<?php require __DIR__ . "/includes/header.php" ?>

<main>
    <section class="mt-5 mb-5 shadow p-3 mx-auto" style="max-width: 500px;">
        <h2>Thông tin sinh viên</h2>
        <form action="form-get.php" method="get">
            <div class="mb-3">
                <label for="fullname">Họ và tên</label>
                <input type="text" class="form-control"
                    id="fullname" name="fullname" required>
            </div>
            <div class="mb-3">
                <label for="age">Tuổi</label>
                <input type="number" class="form-control"
                    id="age" name="age" required>
            </div>
            <div class="mb-3">
                <label for="email">Email</label>
                <input type="email" class="form-control"
                    id="email" name="email" required>
            </div>
            <div class="mb-3">
                <label class="form-label d-block">Giới tính</label>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="gender" id="male" value="Nam" checked>
                    <label class="form-check-label" for="male">Nam</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="gender" id="female" value="Nữ">
                    <label class="form-check-label" for="female">Nữ</label>
                </div>
            </div>
            <div class="mb-3">
                <label for="class" class="form-label">Lớp</label>
                <select class="form-select" id="class" name="class" required>
                    <option value="" selected disabled>-- Chọn lớp --</option>
                    <option value="CCQ2511C">CCQ2511C</option>
                    <option value="CCQ2511D">CCQ2511D</option>
                </select>
            </div>
            <div class="d-flex justify-content-center gap-3">
                <button type="submit" class="btn btn-primary">
                    Gửi
                </button>
                <button type="reset" class="btn btn-secondary">
                    Làm lại
                </button>
            </div>
        </form>
    </section>
</main>

<?php require __DIR__ . "/includes/footer.php" ?>