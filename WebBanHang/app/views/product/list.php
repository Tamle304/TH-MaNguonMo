<?php include 'app/views/shares/header.php'; ?>

<style>
    body {
        background: #f3f4f6;
    }

    .shop-page {
        padding: 28px 0 50px;
        min-height: 80vh;
    }

    .shop-banner {
        background: linear-gradient(135deg, #d70018, #ef4444);
        border-radius: 18px;
        padding: 34px 28px;
        color: white;
        margin-bottom: 22px;
        box-shadow: 0 12px 28px rgba(215, 0, 24, 0.22);
    }

    .shop-banner h1 {
        font-size: 42px;
        font-weight: 900;
        margin: 0;
    }

    .shop-banner p {
        margin: 10px 0 0;
        font-size: 17px;
        opacity: 0.95;
    }

    .category-box {
        background: #ffffff;
        border-radius: 18px;
        padding: 20px;
        margin-bottom: 24px;
        border: 1px solid #e5e7eb;
        box-shadow: 0 8px 22px rgba(0, 0, 0, 0.04);
    }

    .category-title {
        font-size: 22px;
        font-weight: 900;
        margin-bottom: 14px;
        color: #111827;
    }

    .category-list {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .category-chip {
        background: #f9fafb;
        border: 1px solid #e5e7eb;
        border-radius: 999px;
        padding: 10px 17px;
        font-weight: 700;
        color: #374151;
        text-decoration: none;
        transition: 0.25s;
    }

    .category-chip:hover,
    .category-chip.active {
        background: #fee2e2;
        color: #d70018;
        border-color: #fecaca;
        text-decoration: none;
    }

    .product-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(235px, 1fr));
        gap: 20px;
    }

    .product-card {
        background: #ffffff;
        border-radius: 18px;
        overflow: hidden;
        border: 1px solid #e5e7eb;
        box-shadow: 0 8px 22px rgba(0, 0, 0, 0.06);
        transition: 0.25s;
        height: 100%;
    }

    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 16px 34px rgba(0, 0, 0, 0.12);
    }

    .product-image-box {
        height: 215px;
        background: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 18px;
        border-bottom: 1px solid #f1f5f9;
    }

    .product-image-box img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
        transition: 0.25s;
    }

    .product-card:hover .product-image-box img {
        transform: scale(1.05);
    }

    .no-image-box {
        width: 100%;
        height: 100%;
        background: #f1f5f9;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #6b7280;
        font-weight: 700;
    }

    .product-body {
        padding: 16px;
    }

    .product-name {
        font-size: 20px;
        font-weight: 900;
        line-height: 1.35;
        min-height: 52px;
        margin-bottom: 8px;
    }

    .product-name a {
        color: #111827;
        text-decoration: none;
    }

    .product-name a:hover {
        color: #d70018;
        text-decoration: none;
    }

    .product-description {
        color: #6b7280;
        font-size: 14px;
        min-height: 40px;
        margin-bottom: 10px;
    }

    .product-price {
        color: #d70018;
        font-size: 25px;
        font-weight: 900;
        margin-bottom: 12px;
    }

    .product-category {
        font-size: 14px;
        margin-bottom: 14px;
    }

    .category-badge {
        display: inline-block;
        background: #fee2e2;
        color: #d70018;
        padding: 5px 11px;
        border-radius: 999px;
        font-size: 13px;
        font-weight: 800;
    }

    .product-actions {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 8px;
    }

    .product-actions.admin-actions {
        grid-template-columns: repeat(4, 1fr);
    }

    .product-actions .btn {
        border-radius: 10px;
        font-weight: 800;
        padding: 8px 6px;
        font-size: 13px;
    }

    .empty-box {
        background: #ffffff;
        padding: 45px;
        text-align: center;
        border-radius: 18px;
        border: 1px solid #e5e7eb;
        box-shadow: 0 8px 22px rgba(0, 0, 0, 0.06);
        color: #6b7280;
        font-size: 18px;
        font-weight: 600;
    }

    @media (max-width: 576px) {
        .shop-banner h1 {
            font-size: 30px;
        }

        .product-actions,
        .product-actions.admin-actions {
            grid-template-columns: repeat(2, 1fr);
        }
    }
</style>

<div class="shop-page">
    <div class="container">


        <?php $current_cat_id = isset($_GET['category_id']) ? (int)$_GET['category_id'] : 0; ?>

        <div class="category-box">
            <div class="category-title">Danh mục nổi bật</div>

            <div class="category-list">
                <a href="/index.php?url=Product" 
                   class="category-chip <?php echo $current_cat_id === 0 ? 'active' : ''; ?>">
                   Tất cả
                </a>

                <?php if (!empty($categories)): ?>
                    <?php foreach ($categories as $cat): ?>
                        <a href="/index.php?url=Product&category_id=<?php echo $cat->id; ?>" 
                           class="category-chip <?php echo $current_cat_id === (int)$cat->id ? 'active' : ''; ?>">
                           <?php echo htmlspecialchars($cat->name, ENT_QUOTES, 'UTF-8'); ?>
                        </a>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <?php if (!empty($products)): ?>
            <div class="product-grid">
                <?php foreach ($products as $product): ?>
                    <div class="product-card">

                        <div class="product-image-box">
                            <?php if (!empty($product->image) && file_exists($product->image)): ?>
                                <img src="/<?php echo htmlspecialchars($product->image, ENT_QUOTES, 'UTF-8'); ?>"
                                     alt="<?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?>">
                            <?php else: ?>
                                <div class="no-image-box">Không có ảnh</div>
                            <?php endif; ?>
                        </div>

                        <div class="product-body">
                            <div class="product-name">
                                <a href="/index.php?url=Product/show/<?php echo $product->id; ?>">
                                    <?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?>
                                </a>
                            </div>

                            <div class="product-description">
                                <?php echo htmlspecialchars($product->description, ENT_QUOTES, 'UTF-8'); ?>
                            </div>

                            <div class="product-price">
                                <?php echo number_format($product->price, 0, ',', '.'); ?>đ
                            </div>

                            <div class="product-category">
                                <strong>Danh mục:</strong>
                                <span class="category-badge">
                                    <?php echo !empty($product->category_name)
                                        ? htmlspecialchars($product->category_name, ENT_QUOTES, 'UTF-8')
                                        : 'Chưa có'; ?>
                                </span>
                            </div>

                            <?php
                                $isAdmin = isset($_SESSION['user']) && ($_SESSION['user']->role ?? '') === 'admin';
                            ?>

                            <div class="product-actions <?php echo $isAdmin ? 'admin-actions' : ''; ?>">
                                <a href="/index.php?url=Product/show/<?php echo $product->id; ?>" class="btn btn-primary">
                                    Xem
                                </a>

                                <a href="/index.php?url=Product/addToCart/<?php echo $product->id; ?>" class="btn btn-success">
                                    Giỏ
                                </a>

                                <?php if ($isAdmin): ?>
                                    <a href="/index.php?url=Product/edit/<?php echo $product->id; ?>" class="btn btn-warning text-white">
                                        Sửa
                                    </a>

                                    <a href="/index.php?url=Product/delete/<?php echo $product->id; ?>"
                                       class="btn btn-danger"
                                       onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này?');">
                                        Xóa
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>

                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-box">
                Không tìm thấy sản phẩm nào thuộc danh mục này.
            </div>
        <?php endif; ?>

    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>