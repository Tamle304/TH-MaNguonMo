<?php include 'app/views/shares/header.php'; ?>

<style>
    .category-form-page {
        background: #f4f7fb;
        min-height: 80vh;
        padding: 40px 0;
    }

    .category-form-card {
        max-width: 750px;
        margin: 0 auto;
        background: #fff;
        border-radius: 18px;
        padding: 32px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    }

    .form-title {
        font-size: 34px;
        font-weight: 900;
        margin-bottom: 20px;
    }

    .form-control {
        border-radius: 12px;
        padding: 12px 14px;
    }

    .btn-custom {
        border-radius: 12px;
        font-weight: 800;
        padding: 11px 20px;
    }
</style>

<div class="category-form-page">
    <div class="container">
        <div class="category-form-card">
            <h1 class="form-title">Sửa danh mục</h1>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <?php foreach ($errors as $error): ?>
                        <div><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="/index.php?url=Category/update">
                <input type="hidden"
                       name="id"
                       value="<?php echo htmlspecialchars($category->id ?? '', ENT_QUOTES, 'UTF-8'); ?>">

                <div class="form-group">
                    <label><strong>Tên danh mục</strong></label>
                    <input type="text"
                           name="name"
                           class="form-control"
                           value="<?php echo htmlspecialchars($category->name ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                           required>
                </div>

                <div class="form-group">
                    <label><strong>Mô tả</strong></label>
                    <textarea name="description"
                              class="form-control"
                              rows="4"><?php echo htmlspecialchars($category->description ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
                </div>

                <button type="submit" class="btn btn-primary btn-custom">
                    Lưu thay đổi
                </button>

                <a href="/index.php?url=Category" class="btn btn-secondary btn-custom">
                    Quay lại
                </a>
            </form>
        </div>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>