<?php include 'app/views/shares/header.php'; ?>

<style>
    .cart-page {
        background: #f4f7fb;
        min-height: 80vh;
        padding: 40px 0;
    }

    .cart-card {
        background: #fff;
        border-radius: 18px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    }

    .cart-title {
        font-size: 36px;
        font-weight: 800;
        margin-bottom: 25px;
    }

    .cart-img {
        width: 80px;
        height: 80px;
        object-fit: contain;
        background: #eef3f8;
        border-radius: 10px;
        padding: 6px;
    }

    .total-box {
        font-size: 24px;
        font-weight: 800;
        color: #d70018;
        text-align: right;
        margin-top: 20px;
    }

    .btn-custom {
        border-radius: 10px;
        font-weight: 700;
        padding: 10px 18px;
    }
</style>

<div class="cart-page">
    <div class="container">
        <div class="cart-card">
            <h1 class="cart-title">Giỏ hàng</h1>

            <?php if (!empty($cart)): ?>
                <form method="POST" action="/index.php?url=Product/updateCart">
                    <table class="table table-bordered table-hover">
                        <thead class="thead-dark">
                            <tr>
                                <th>Ảnh</th>
                                <th>Sản phẩm</th>
                                <th>Giá</th>
                                <th>Số lượng</th>
                                <th>Thành tiền</th>
                                <th>Xóa</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php $total = 0; ?>

                            <?php foreach ($cart as $item): ?>
                                <?php
                                    $subtotal = $item['price'] * $item['quantity'];
                                    $total += $subtotal;
                                ?>

                                <tr>
                                    <td>
                                        <?php if (!empty($item['image']) && file_exists($item['image'])): ?>
                                            <img src="/<?php echo htmlspecialchars($item['image'], ENT_QUOTES, 'UTF-8'); ?>" class="cart-img" alt="Ảnh sản phẩm">
                                        <?php else: ?>
                                            <div class="cart-img d-flex align-items-center justify-content-center">No</div>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <strong><?php echo htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8'); ?></strong>
                                    </td>

                                    <td>
                                        <?php echo number_format($item['price'], 0, ',', '.'); ?> VND
                                    </td>

                                    <td style="width: 130px;">
                                        <input type="number"
                                               name="quantity[<?php echo $item['id']; ?>]"
                                               value="<?php echo $item['quantity']; ?>"
                                               min="1"
                                               class="form-control">
                                    </td>

                                    <td>
                                        <strong><?php echo number_format($subtotal, 0, ',', '.'); ?> VND</strong>
                                    </td>

                                    <td>
                                        <a href="/index.php?url=Product/removeFromCart/<?php echo $item['id']; ?>"
                                           class="btn btn-danger btn-sm"
                                           onclick="return confirm('Xóa sản phẩm khỏi giỏ hàng?');">
                                            Xóa
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>

                    <div class="total-box">
                        Tổng tiền: <?php echo number_format($total, 0, ',', '.'); ?> VND
                    </div>

                    <div class="mt-4 d-flex justify-content-between flex-wrap">
                        <a href="/index.php?url=Product" class="btn btn-secondary btn-custom">
                            Tiếp tục mua hàng
                        </a>

                        <div>
                            <button type="submit" class="btn btn-warning btn-custom">
                                Cập nhật giỏ hàng
                            </button>

                            <a href="/index.php?url=Product/checkout" class="btn btn-success btn-custom">
                                Thanh toán
                            </a>
                        </div>
                    </div>
                </form>
            <?php else: ?>
                <div class="alert alert-info">
                    Giỏ hàng đang trống.
                </div>

                <a href="/index.php?url=Product" class="btn btn-primary btn-custom">
                    Quay lại mua hàng
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>