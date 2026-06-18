<?php include 'app/views/shares/header.php'; ?>

<style>
    .product-detail-page {
        background: #f4f7fb;
        padding: 40px 0;
        min-height: 80vh;
    }

    .product-detail-card {
        border: none;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 10px 35px rgba(0, 0, 0, 0.08);
        background: #ffffff;
    }

    .product-detail-header {
        background: linear-gradient(135deg, #d70018, #ef4444);
        color: white;
        padding: 24px;
        text-align: center;
    }

    .product-detail-header h2 {
        margin: 0;
        font-weight: 900;
    }

    .product-image-box {
        width: 100%;
        height: 360px;
        background: #eef3f8;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .product-image-box img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        padding: 12px;
    }

    .no-image-text {
        color: #777;
        font-size: 18px;
        font-weight: 700;
    }

    .product-name {
        font-size: 34px;
        font-weight: 900;
        color: #111827;
    }

    .product-description {
        color: #4b5563;
        font-size: 16px;
        line-height: 1.6;
    }

    .product-price {
        font-size: 30px;
        font-weight: 900;
        color: #d70018;
    }

    .product-category {
        display: inline-block;
        padding: 7px 14px;
        border-radius: 999px;
        background: #fee2e2;
        color: #d70018;
        font-weight: 800;
    }

    .btn-custom {
        border-radius: 12px;
        padding: 11px 22px;
        font-weight: 800;
    }
</style>

<div class="product-detail-page">
    <div class="container">
        <div class="card product-detail-card">
            <div class="product-detail-header">
                <h2>Chi tiết sản phẩm</h2>
            </div>

            <div class="card-body p-4">
                <?php if (!empty($product)): ?>
                    <div class="row align-items-center">
                        <div class="col-md-6 mb-4 mb-md-0">
                            <div class="product-image-box">
                                <?php if (!empty($product->image) && file_exists($product->image)): ?>
                                    <img src="/<?php echo htmlspecialchars($product->image, ENT_QUOTES, 'UTF-8'); ?>"
                                         alt="<?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?>">
                                <?php else: ?>
                                    <div class="no-image-text">Không có ảnh</div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <h3 class="product-name">
                                <?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?>
                            </h3>

                            <p class="product-description mt-3">
                                <?php echo nl2br(htmlspecialchars($product->description, ENT_QUOTES, 'UTF-8')); ?>
                            </p>

                            <p class="product-price mt-3">
                                <?php echo number_format($product->price, 0, ',', '.'); ?> VND
                            </p>

                            <p>
                                <strong>Danh mục:</strong>
                                <span class="product-category">
                                    <?php echo !empty($product->category_name)
                                        ? htmlspecialchars($product->category_name, ENT_QUOTES, 'UTF-8')
                                        : 'Chưa có danh mục'; ?>
                                </span>
                            </p>

                            <div class="mt-4">
                                <a href="/index.php?url=Product/addToCart/<?php echo $product->id; ?>"
                                   class="btn btn-success btn-custom">
                                    Thêm vào giỏ hàng
                                </a>

                                <?php if (isset($_SESSION['user']) && ($_SESSION['user']->role ?? '') === 'admin'): ?>
                                    <a href="/index.php?url=Product/edit/<?php echo $product->id; ?>"
                                       class="btn btn-warning btn-custom ml-2 text-white">
                                        Sửa
                                    </a>
                                <?php endif; ?>

                                <a href="/index.php?url=Product"
                                   class="btn btn-secondary btn-custom ml-2">
                                    Quay lại
                                </a>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="alert alert-danger text-center">
                        <h4>Không tìm thấy sản phẩm!</h4>
                    </div>

                    <div class="text-center">
                        <a href="/index.php?url=Product" class="btn btn-secondary btn-custom">
                            Quay lại danh sách
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>