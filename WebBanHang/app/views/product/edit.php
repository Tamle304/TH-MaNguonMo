<?php include 'app/views/shares/header.php'; ?>

<style>
    .edit-product-page {
        background: #f4f7fb;
        padding: 40px 0;
        min-height: 80vh;
    }

    .edit-card {
        max-width: 850px;
        margin: 0 auto;
        background: #ffffff;
        border-radius: 18px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        overflow: hidden;
    }

    .edit-card-header {
        background: linear-gradient(135deg, #0d6efd, #0a58ca);
        color: white;
        padding: 28px;
        text-align: center;
    }

    .edit-card-header h1 {
        margin: 0;
        font-weight: 700;
    }

    .edit-card-header p {
        margin: 8px 0 0;
        opacity: 0.9;
    }

    .edit-card-body {
        padding: 32px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        font-weight: 600;
        margin-bottom: 8px;
        display: block;
        color: #333;
    }

    .form-control {
        border-radius: 10px;
        padding: 12px 14px;
        border: 1px solid #ced4da;
    }

    textarea.form-control {
        min-height: 120px;
    }

    .current-image-box {
        width: 240px;
        height: 180px;
        background: #eef3f8;
        border-radius: 14px;
        border: 1px solid #ddd;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        margin-bottom: 12px;
    }

    .current-image-box img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        padding: 8px;
    }

    .no-image {
        color: #777;
        font-weight: 600;
    }

    .upload-box {
        border: 2px dashed #0d6efd;
        background: #f0f6ff;
        border-radius: 14px;
        padding: 22px;
    }

    .button-group {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        margin-top: 24px;
    }

    .button-group .btn {
        border-radius: 10px;
        padding: 11px 22px;
        font-weight: 600;
    }
</style>

<div class="edit-product-page">
    <div class="container">
        <div class="edit-card">
            <div class="edit-card-header">
                <h1>Sửa sản phẩm</h1>
                <p>Cập nhật thông tin và hình ảnh sản phẩm</p>
            </div>

            <div class="edit-card-body">
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($errors as $error): ?>
                                <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <?php if (!empty($product)): ?>
                    <form method="POST"
                          action="/index.php?url=Product/update"
                          enctype="multipart/form-data"
                          onsubmit="return validateForm();">

                        <input type="hidden" name="id" value="<?php echo htmlspecialchars($product->id, ENT_QUOTES, 'UTF-8'); ?>">

                        <div class="form-group">
                            <label for="name">Tên sản phẩm:</label>
                            <input type="text"
                                   id="name"
                                   name="name"
                                   class="form-control"
                                   value="<?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?>"
                                   required>
                        </div>

                        <div class="form-group">
                            <label for="description">Mô tả:</label>
                            <textarea id="description"
                                      name="description"
                                      class="form-control"
                                      required><?php echo htmlspecialchars($product->description, ENT_QUOTES, 'UTF-8'); ?></textarea>
                        </div>

                        <div class="form-group">
                            <label for="price">Giá:</label>
                            <input type="number"
                                   id="price"
                                   name="price"
                                   class="form-control"
                                   step="0.01"
                                   min="0"
                                   value="<?php echo htmlspecialchars($product->price, ENT_QUOTES, 'UTF-8'); ?>"
                                   required>
                        </div>

                        <div class="form-group">
                            <label for="category_id">Danh mục:</label>
                            <select id="category_id" name="category_id" class="form-control" required>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?php echo htmlspecialchars($category->id, ENT_QUOTES, 'UTF-8'); ?>"
                                        <?php echo $category->id == $product->category_id ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($category->name, ENT_QUOTES, 'UTF-8'); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Ảnh hiện tại:</label>

                            <div class="current-image-box">
                                <?php if (!empty($product->image) && file_exists($product->image)): ?>
                                    <img src="/<?php echo htmlspecialchars($product->image, ENT_QUOTES, 'UTF-8'); ?>"
                                         alt="<?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?>">
                                <?php else: ?>
                                    <span class="no-image">Không có ảnh</span>
                                <?php endif; ?>
                            </div>

                            <input type="hidden"
                                   name="old_image"
                                   value="<?php echo htmlspecialchars($product->image ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                        </div>

                        <div class="form-group">
                            <label for="image">Chọn ảnh mới:</label>
                            <div class="upload-box">
                                <input type="file"
                                       id="image"
                                       name="image"
                                       class="form-control"
                                       accept="image/*">
                                <small class="text-muted">
                                    Nếu không chọn ảnh mới, hệ thống sẽ giữ ảnh cũ.
                                </small>
                            </div>
                        </div>

                        <div class="button-group">
                            <button type="submit" class="btn btn-primary">
                                Lưu thay đổi
                            </button>

                            <a href="/index.php?url=Product" class="btn btn-secondary">
                                Quay lại danh sách sản phẩm
                            </a>
                        </div>
                    </form>
                <?php else: ?>
                    <div class="alert alert-danger text-center">
                        Không tìm thấy sản phẩm.
                    </div>

                    <a href="/index.php?url=Product" class="btn btn-secondary">
                        Quay lại danh sách sản phẩm
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
function validateForm() {
    const name = document.getElementById('name');
    const price = document.getElementById('price');

    if (!name.value.trim()) {
        alert('Vui lòng nhập tên sản phẩm.');
        name.focus();
        return false;
    }

    if (parseFloat(price.value) < 0) {
        alert('Giá sản phẩm không hợp lệ.');
        price.focus();
        return false;
    }

    return true;
}
</script>

<?php include 'app/views/shares/footer.php'; ?>