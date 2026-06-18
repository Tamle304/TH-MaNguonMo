<?php include 'app/views/shares/header.php'; ?>

<div class="auth-page">
    <div class="auth-card">
        <div class="auth-icon">
            <i class="fa-solid fa-key"></i>
        </div>

        <h1>Quên mật khẩu</h1>
        <p class="auth-subtitle">Nhập email để tạo link đặt lại mật khẩu.</p>

        <form method="POST" action="/index.php?url=Auth/sendResetLink">
            <div class="form-group">
                <label>Email</label>
                <input type="email"
                       name="email"
                       class="form-control pretty-input"
                       placeholder="Nhập email tài khoản"
                       required>
            </div>

            <button type="submit" class="btn btn-red btn-block">
                Gửi link đặt lại mật khẩu
            </button>

            <a href="/index.php?url=Auth/login" class="d-block text-center mt-3">
                Quay lại đăng nhập
            </a>
        </form>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>