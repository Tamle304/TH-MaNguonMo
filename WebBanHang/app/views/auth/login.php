<?php include 'app/views/shares/header.php'; ?>

<div class="auth-page">
    <div class="auth-card">
        <div class="auth-icon">
            <i class="fa-solid fa-user-lock"></i>
        </div>

        <h1>Đăng nhập</h1>
        <p class="auth-subtitle">Đăng nhập để sử dụng đầy đủ chức năng hệ thống.</p>

        <form method="POST" action="/index.php?url=Auth/handleLogin">
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control pretty-input" required>
            </div>

            <div class="form-group">
                <label>Mật khẩu</label>
                <input type="password" name="password" class="form-control pretty-input" required>
            </div>

            <div class="form-group d-flex justify-content-between align-items-center">
                <label class="mb-0">
                    <input type="checkbox" name="remember"> Ghi nhớ đăng nhập
                </label>

                <a href="/index.php?url=Auth/forgotPassword">Quên mật khẩu?</a>
            </div>

            <button type="submit" class="btn btn-red btn-block">
                Đăng nhập
            </button>

            <div class="text-center mt-3">
                Chưa có tài khoản?
                <a href="/index.php?url=Auth/register">Đăng ký ngay</a>
            </div>
        </form>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>