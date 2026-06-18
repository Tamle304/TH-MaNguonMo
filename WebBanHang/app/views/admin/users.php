<?php include 'app/views/shares/header.php'; ?>

<div class="admin-page">
    <div class="container">
        <div class="admin-card">
            <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
                <div>
                    <h1 class="admin-title">Quản lý người dùng</h1>
                    <p class="admin-subtitle">
                        Admin có thể xem danh sách, đổi vai trò, khóa hoặc mở khóa tài khoản người dùng.
                    </p>
                </div>

                <a href="/index.php?url=Product" class="btn btn-secondary" style="border-radius:14px;font-weight:800;">
                    <i class="fa-solid fa-arrow-left"></i> Về trang sản phẩm
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover admin-table">
                    <thead>
                        <tr>
                            <th>Avatar</th>
                            <th>Họ tên</th>
                            <th>Email</th>
                            <th>Vai trò</th>
                            <th>Đổi vai trò</th>
                            <th>Trạng thái</th>
                            <th>Ngày tạo</th>
                            <th>Khóa/Mở</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($users as $item): ?>
                            <tr>
                                <td class="text-center">
                                    <?php if (!empty($item->avatar)): ?>
                                        <img src="/<?php echo htmlspecialchars($item->avatar, ENT_QUOTES, 'UTF-8'); ?>" class="user-avatar-mini">
                                    <?php else: ?>
                                        <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($item->name ?? 'User'); ?>&background=d70018&color=fff" class="user-avatar-mini">
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <strong><?php echo htmlspecialchars($item->name ?? '', ENT_QUOTES, 'UTF-8'); ?></strong>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($item->email ?? '', ENT_QUOTES, 'UTF-8'); ?>
                                </td>

                                <td>
                                    <span class="role-badge">
                                        <?php echo htmlspecialchars($item->role ?? 'user', ENT_QUOTES, 'UTF-8'); ?>
                                    </span>
                                </td>

                                <td>
                                    <form method="POST" action="/index.php?url=Admin/updateRole" class="d-flex">
                                        <input type="hidden" name="id" value="<?php echo $item->id; ?>">

                                        <select name="role" class="form-control form-control-sm mr-2" <?php echo (($item->role ?? '') === 'admin') ? 'disabled' : ''; ?>>
                                            <option value="user" <?php echo (($item->role ?? '') === 'user') ? 'selected' : ''; ?>>User</option>
                                            <option value="admin" <?php echo (($item->role ?? '') === 'admin') ? 'selected' : ''; ?>>Admin</option>
                                        </select>

                                        <?php if (($item->role ?? '') !== 'admin'): ?>
                                            <button class="btn btn-primary btn-sm">Lưu</button>
                                        <?php endif; ?>
                                    </form>
                                </td>

                                <td>
                                    <?php if ((int)$item->is_active === 1): ?>
                                        <span class="status-active">Đang hoạt động</span>
                                    <?php else: ?>
                                        <span class="status-locked">Đã khóa</span>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <?php echo !empty($item->created_at) ? date('d/m/Y H:i', strtotime($item->created_at)) : 'Chưa có'; ?>
                                </td>

                                <td>
                                    <?php if (($item->role ?? '') !== 'admin'): ?>
                                        <?php if ((int)$item->is_active === 1): ?>
                                            <a href="/index.php?url=Admin/toggleLock/<?php echo $item->id; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Khóa tài khoản này?');">
                                                Khóa
                                            </a>
                                        <?php else: ?>
                                            <a href="/index.php?url=Admin/toggleLock/<?php echo $item->id; ?>" class="btn btn-success btn-sm" onclick="return confirm('Mở khóa tài khoản này?');">
                                                Mở khóa
                                            </a>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="text-muted">Không thao tác</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>

                </table>
            </div>
        </div>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>