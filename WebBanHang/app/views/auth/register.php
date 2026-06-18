<?php include 'app/views/shares/header.php'; ?>

<div class="auth-page">
    <div class="auth-card">
        <div class="auth-icon">
            <i class="fa-solid fa-user-plus"></i>
        </div>

        <h1>Đăng ký</h1>
        <p class="auth-subtitle">Tạo tài khoản mới để mua hàng và quản lý hồ sơ.</p>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <?php foreach ($errors as $err): ?>
                    <div><?php echo htmlspecialchars($err, ENT_QUOTES, 'UTF-8'); ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="/index.php?url=Auth/handleRegister">
            <div class="form-group">
                <label>Họ tên</label>
                <input type="text" name="name" class="form-control pretty-input" required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control pretty-input" required>
            </div>

            <div class="form-group">
                <label>Mật khẩu</label>
                <input type="password" name="password" class="form-control pretty-input" required>
            </div>

            <div class="form-group">
                <label>Nhập lại mật khẩu</label>
                <input type="password" name="confirm_password" class="form-control pretty-input" required>
            </div>

            <button type="submit" class="btn btn-red btn-block">
                Đăng ký
            </button>

            <div class="text-center mt-3">
                Đã có tài khoản?
                <a href="/index.php?url=Auth/login">Đăng nhập</a>
            </div>
        </form>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>