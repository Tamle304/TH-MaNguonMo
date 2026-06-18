<?php include 'app/views/shares/header.php'; ?>

<div class="auth-page">
    <div class="auth-card">
        <div class="auth-icon">
            <i class="fa-solid fa-lock"></i>
        </div>

        <h1>Đặt lại mật khẩu</h1>
        <p class="auth-subtitle">Nhập mật khẩu mới cho tài khoản của bạn.</p>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger">
                <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="/index.php?url=Auth/handleResetPassword">
            <input type="hidden"
                   name="token"
                   value="<?php echo htmlspecialchars($token ?? ($_POST['token'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>">

            <div class="form-group">
                <label>Mật khẩu mới</label>
                <input type="password"
                       name="password"
                       class="form-control pretty-input"
                       required>
            </div>

            <div class="form-group">
                <label>Nhập lại mật khẩu</label>
                <input type="password"
                       name="confirm_password"
                       class="form-control pretty-input"
                       required>
            </div>

            <button type="submit" class="btn btn-red btn-block">
                Lưu mật khẩu mới
            </button>

            <a href="/index.php?url=Auth/login" class="d-block text-center mt-3">
                Quay lại đăng nhập
            </a>
        </form>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>