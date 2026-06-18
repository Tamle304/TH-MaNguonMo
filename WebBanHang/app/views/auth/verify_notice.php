<?php include 'app/views/shares/header.php'; ?>

<div class="auth-page">
    <div class="auth-card text-center">
        <div class="auth-icon">
            <i class="fa-solid fa-envelope-circle-check"></i>
        </div>

        <h1>Xác thực email</h1>

        <p class="auth-subtitle">
            Vì đang chạy localhost nên hệ thống hiển thị link xác thực trực tiếp.
            Khi làm thực tế có thể gửi link này qua email.
        </p>

        <a href="<?php echo htmlspecialchars($verifyLink, ENT_QUOTES, 'UTF-8'); ?>" class="btn btn-red btn-block">
            Bấm để xác thực tài khoản
        </a>

        <a href="/Auth/login" class="d-block mt-3">
            Quay lại đăng nhập
        </a>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>