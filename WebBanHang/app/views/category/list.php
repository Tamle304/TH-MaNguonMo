<?php include 'app/views/shares/header.php'; ?>

<style>
    .category-page {
        background: #f4f7fb;
        min-height: 80vh;
        padding: 40px 0;
    }

    .category-card {
        background: #fff;
        border-radius: 18px;
        padding: 30px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    }

    .category-title {
        font-size: 36px;
        font-weight: 900;
        color: #111827;
        margin-bottom: 8px;
    }

    .category-subtitle {
        color: #6b7280;
        margin-bottom: 25px;
    }

    .table thead th {
        background: #d70018;
        color: #fff;
        text-align: center;
        vertical-align: middle;
        border: none;
    }

    .table tbody td {
        vertical-align: middle;
        text-align: center;
    }

    .text-left-custom {
        text-align: left !important;
    }

    .btn-custom {
        border-radius: 10px;
        font-weight: 800;
        padding: 9px 16px;
    }
</style>

<div class="category-page">
    <div class="container">
        <div class="category-card">
            <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
                <div>
                    <h1 class="category-title">Quản lý danh mục</h1>
                    <p class="category-subtitle">
                        Admin có thể thêm, sửa và xóa danh mục sản phẩm.
                    </p>
                </div>

                <a href="/index.php?url=Category/add" class="btn btn-success btn-custom">
                    <i class="fa-solid fa-plus"></i> Thêm danh mục
                </a>
            </div>

            <?php if (!empty($categories)): ?>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th style="width: 80px;">ID</th>
                                <th>Tên danh mục</th>
                                <th>Mô tả</th>
                                <th style="width: 190px;">Thao tác</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($categories as $category): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($category->id, ENT_QUOTES, 'UTF-8'); ?></td>

                                    <td class="text-left-custom">
                                        <strong>
                                            <?php echo htmlspecialchars($category->name, ENT_QUOTES, 'UTF-8'); ?>
                                        </strong>
                                    </td>

                                    <td class="text-left-custom">
                                        <?php echo htmlspecialchars($category->description ?? '', ENT_QUOTES, 'UTF-8'); ?>
                                    </td>

                                    <td>
                                        <a href="/index.php?url=Category/edit/<?php echo $category->id; ?>"
                                           class="btn btn-warning btn-sm text-white">
                                            Sửa
                                        </a>

                                        <a href="/index.php?url=Category/delete/<?php echo $category->id; ?>"
                                           class="btn btn-danger btn-sm"
                                           onclick="return confirm('Bạn có chắc chắn muốn xóa danh mục này?');">
                                            Xóa
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert alert-info">
                    Chưa có danh mục nào.
                </div>
            <?php endif; ?>

            <a href="/index.php?url=Product" class="btn btn-secondary btn-custom mt-3">
                Quay lại sản phẩm
            </a>
        </div>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>