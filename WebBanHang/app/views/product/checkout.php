<?php include 'app/views/shares/header.php'; ?>

<style>
    .checkout-page {
        background: #f4f7fb;
        min-height: 80vh;
        padding: 40px 0;
    }

    .checkout-card {
        background: white;
        border-radius: 18px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        padding: 30px;
    }

    .checkout-title {
        font-size: 36px;
        font-weight: 800;
        margin-bottom: 25px;
    }

    .form-control {
        border-radius: 10px;
        padding: 12px 14px;
    }

    .btn-custom {
        border-radius: 10px;
        font-weight: 700;
        padding: 11px 20px;
    }

    .order-summary {
        background: #f8fafc;
        border-radius: 14px;
        padding: 20px;
    }

    .total-price {
        color: #dc3545;
        font-size: 24px;
        font-weight: 800;
    }
</style>

<div class="checkout-page">
    <div class="container">
        <div class="checkout-card">
            <h1 class="checkout-title">Thanh toán</h1>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger">
                    <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
                </div>
            <?php endif; ?>

            <?php if (empty($cart)): ?>
                <div class="alert alert-info">
                    Giỏ hàng đang trống.
                </div>

                <a href="/index.php?url=Product" class="btn btn-primary btn-custom">
                    Quay lại mua hàng
                </a>
            <?php else: ?>
                <div class="row">
                    <div class="col-md-7">
                        <form method="POST" action="/index.php?url=Product/placeOrder">
                            <div class="form-group">
                                <label>Họ tên khách hàng:</label>
                                <input type="text"
                                       name="customer_name"
                                       class="form-control"
                                       value="<?php echo htmlspecialchars($_SESSION['user']->name ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                       required>
                            </div>

                            <div class="form-group">
                                <label>Số điện thoại:</label>
                                <input type="text"
                                       name="phone"
                                       class="form-control"
                                       value="<?php echo htmlspecialchars($_SESSION['user']->phone ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                       required>
                            </div>

                            <div class="form-group">
                                <label>Địa chỉ giao hàng:</label>
                                <textarea name="address"
                                          class="form-control"
                                          rows="4"
                                          required><?php echo htmlspecialchars($_SESSION['user']->address ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
                            </div>

                            <div class="form-group">
                                <label>Phương thức thanh toán:</label>
                                <select class="form-control" name="payment_method">
                                    <option value="cod">Thanh toán khi nhận hàng</option>
                                </select>
                            </div>

                            <button type="submit" class="btn btn-success btn-custom">
                                Xác nhận đặt hàng
                            </button>

                            <a href="/index.php?url=Product/cart" class="btn btn-secondary btn-custom">
                                Quay lại giỏ hàng
                            </a>
                        </form>
                    </div>

                    <div class="col-md-5">
                        <div class="order-summary">
                            <h4>Đơn hàng của bạn</h4>
                            <hr>

                            <?php $total = 0; ?>

                            <?php foreach ($cart as $item): ?>
                                <?php
                                    $subtotal = $item['price'] * $item['quantity'];
                                    $total += $subtotal;
                                ?>

                                <div class="d-flex justify-content-between mb-2">
                                    <span>
                                        <?php echo htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8'); ?>
                                        x <?php echo $item['quantity']; ?>
                                    </span>

                                    <strong>
                                        <?php echo number_format($subtotal, 0, ',', '.'); ?> VND
                                    </strong>
                                </div>
                            <?php endforeach; ?>

                            <hr>

                            <div class="d-flex justify-content-between">
                                <strong>Tổng cộng:</strong>

                                <span class="total-price">
                                    <?php echo number_format($total, 0, ',', '.'); ?> VND
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

        </div>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>