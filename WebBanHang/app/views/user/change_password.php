<?php include 'app/views/shares/header.php'; ?>

<div class="auth-page">
    <div class="auth-card">
        <div class="auth-icon">
            <i class="fa-solid fa-key"></i>
        </div>

        <h1>Đổi mật khẩu</h1>
        <p class="auth-subtitle">Nhập mật khẩu hiện tại và mật khẩu mới.</p>

        <form method="POST" action="/index.php?url=User/handleChangePassword">
            <div class="form-group">
                <label>Mật khẩu hiện tại</label>
                <input type="password"
                       name="old_password"
                       class="form-control pretty-input"
                       required>
            </div>

            <div class="form-group">
                <label>Mật khẩu mới</label>
                <input type="password"
                       name="new_password"
                       class="form-control pretty-input"
                       required>
            </div>

            <div class="form-group">
                <label>Nhập lại mật khẩu mới</label>
                <input type="password"
                       name="confirm_password"
                       class="form-control pretty-input"
                       required>
            </div>

            <button type="submit" class="btn btn-red btn-block">
                <i class="fa-solid fa-floppy-disk"></i> Đổi mật khẩu
            </button>

            <a href="/index.php?url=User/profile" class="d-block text-center mt-3">
                Quay lại hồ sơ
            </a>
        </form>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>