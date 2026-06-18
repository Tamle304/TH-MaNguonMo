<?php include 'app/views/shares/header.php'; ?>

<div class="profile-page">
    <div class="container">
        <div class="profile-card">
            <h1 class="profile-title">Hồ sơ cá nhân</h1>
            <p class="profile-subtitle">Xem và cập nhật thông tin tài khoản của bạn.</p>

            <div class="profile-grid">
                <div class="avatar-box">
                    <?php if (!empty($user->avatar) && file_exists($user->avatar)): ?>
                        <img src="/<?php echo htmlspecialchars($user->avatar, ENT_QUOTES, 'UTF-8'); ?>"
                             class="avatar-large"
                             alt="Avatar">
                    <?php else: ?>
                        <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($user->name ?? 'User'); ?>&background=d70018&color=fff&size=200"
                             class="avatar-large"
                             alt="Avatar">
                    <?php endif; ?>

                    <h4 class="mt-3 mb-1 font-weight-bold">
                        <?php echo htmlspecialchars($user->name ?? '', ENT_QUOTES, 'UTF-8'); ?>
                    </h4>

                    <div class="info-pill">
                        <?php echo htmlspecialchars(strtoupper($user->role ?? 'user'), ENT_QUOTES, 'UTF-8'); ?>
                    </div>
                </div>

                <div>
                    <form method="POST"
                          action="/index.php?url=User/updateProfile"
                          enctype="multipart/form-data">

                        <div class="form-group">
                            <label class="pretty-label">Họ tên</label>
                            <input type="text"
                                   name="name"
                                   class="form-control pretty-input"
                                   value="<?php echo htmlspecialchars($user->name ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                   required>
                        </div>

                        <div class="form-group">
                            <label class="pretty-label">Email</label>
                            <input type="email"
                                   class="form-control pretty-input"
                                   value="<?php echo htmlspecialchars($user->email ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                   readonly>
                        </div>

                        <div class="form-group">
                            <label class="pretty-label">Số điện thoại</label>
                            <input type="text"
                                   name="phone"
                                   class="form-control pretty-input"
                                   value="<?php echo htmlspecialchars($user->phone ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                   placeholder="Nhập số điện thoại">
                        </div>

                        <div class="form-group">
                            <label class="pretty-label">Địa chỉ</label>
                            <input type="text"
                                   name="address"
                                   class="form-control pretty-input"
                                   value="<?php echo htmlspecialchars($user->address ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                   placeholder="Nhập địa chỉ">
                        </div>

                        <div class="form-group">
                            <label class="pretty-label">Đổi ảnh đại diện</label>
                            <input type="file"
                                   name="avatar"
                                   class="form-control"
                                   accept="image/*">
                        </div>

                        <button type="submit" class="btn btn-red">
                            <i class="fa-solid fa-floppy-disk"></i> Lưu hồ sơ
                        </button>

                        <a href="/index.php?url=User/changePassword"
                           class="btn btn-outline-secondary ml-2"
                           style="border-radius:14px;font-weight:800;padding:12px 18px;">
                            <i class="fa-solid fa-key"></i> Đổi mật khẩu
                        </a>

                        <a href="/index.php?url=Product"
                           class="btn btn-secondary ml-2"
                           style="border-radius:14px;font-weight:800;padding:12px 18px;">
                            <i class="fa-solid fa-arrow-left"></i> Quay lại
                        </a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>