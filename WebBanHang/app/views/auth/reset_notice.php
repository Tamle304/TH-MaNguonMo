<?php include 'app/views/shares/header.php'; ?>

<div class="auth-page">
    <div class="auth-card text-center">
        <div class="auth-icon">
            <i class="fa-solid fa-unlock-keyhole"></i>
        </div>

        <h1>Đặt lại mật khẩu</h1>

        <p class="auth-subtitle">
            Vì đang chạy localhost nên hệ thống hiển thị link đặt lại mật khẩu trực tiếp.
        </p>

        <a href="<?php echo htmlspecialchars($resetLink, ENT_QUOTES, 'UTF-8'); ?>" class="btn btn-red btn-block">
            Bấm để đặt lại mật khẩu
        </a>

        <a href="/Auth/login" class="d-block mt-3">
            Quay lại đăng nhập
        </a>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>