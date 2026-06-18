<?php include 'app/views/shares/header.php'; ?>

<style>
    .order-detail-page {
        background: #f4f6f9;
        min-height: 80vh;
        padding: 40px 0;
    }

    .order-card {
        background: #fff;
        border-radius: 18px;
        padding: 30px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    }

    .order-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 24px;
    }

    .order-title {
        font-size: 34px;
        font-weight: 800;
        margin: 0;
        color: #111827;
    }

    .status-badge {
        background: #dcfce7;
        color: #15803d;
        padding: 9px 16px;
        border-radius: 999px;
        font-weight: 800;
        font-size: 14px;
    }

    .info-box {
        background: #f8fafc;
        border-radius: 16px;
        padding: 22px;
        margin-bottom: 26px;
        border: 1px solid #e5e7eb;
    }

    .info-title {
        font-size: 20px;
        font-weight: 800;
        margin-bottom: 16px;
        color: #111827;
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px 20px;
    }

    .info-row {
        color: #374151;
        line-height: 1.5;
    }

    .info-row strong {
        color: #111827;
        display: block;
        margin-bottom: 3px;
    }

    .table {
        background: #fff;
        border-radius: 12px;
        overflow: hidden;
    }

    .table thead th {
        background: #d70018;
        color: #fff;
        border: none;
        vertical-align: middle;
        text-align: center;
        white-space: nowrap;
    }

    .table tbody td {
        vertical-align: middle;
        text-align: center;
    }

    .product-name {
        text-align: left !important;
        font-weight: 700;
        color: #111827;
    }

    .price-text {
        color: #d70018;
        font-weight: 800;
    }

    .total-box {
        margin-top: 22px;
        background: #fff1f2;
        border: 1px solid #fecdd3;
        border-radius: 14px;
        padding: 18px 22px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }

    .total-label {
        font-size: 20px;
        font-weight: 800;
        color: #111827;
    }

    .total-price {
        font-size: 28px;
        font-weight: 900;
        color: #d70018;
    }

    .action-group {
        margin-top: 24px;
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }

    .action-group .btn {
        border-radius: 10px;
        font-weight: 700;
        padding: 10px 18px;
    }

    .empty-detail {
        background: #f8fafc;
        border-radius: 14px;
        padding: 30px;
        text-align: center;
        color: #6b7280;
        font-weight: 600;
        border: 1px solid #e5e7eb;
    }

    @media (max-width: 768px) {
        .info-grid {
            grid-template-columns: 1fr;
        }

        .order-title {
            font-size: 28px;
        }

        .total-price {
            font-size: 24px;
        }
    }
</style>

<div class="order-detail-page">
    <div class="container">
        <div class="order-card">
            <?php if (!empty($order)): ?>

                <div class="order-header">
                    <h1 class="order-title">
                        Chi tiết đơn hàng #<?php echo htmlspecialchars($order->id ?? '', ENT_QUOTES, 'UTF-8'); ?>
                    </h1>

                    <span class="status-badge">
                        Đã đặt hàng
                    </span>
                </div>

                <div class="info-box">
                    <div class="info-title">Thông tin khách hàng</div>

                    <div class="info-grid">
                        <div class="info-row">
                            <strong>Khách hàng</strong>
                            <?php echo htmlspecialchars($order->customer_name ?? 'Chưa có thông tin', ENT_QUOTES, 'UTF-8'); ?>
                        </div>

                        <div class="info-row">
                            <strong>Số điện thoại</strong>
                            <?php echo htmlspecialchars($order->phone ?? 'Chưa có thông tin', ENT_QUOTES, 'UTF-8'); ?>
                        </div>

                        <div class="info-row">
                            <strong>Địa chỉ</strong>
                            <?php echo htmlspecialchars($order->address ?? 'Chưa có thông tin', ENT_QUOTES, 'UTF-8'); ?>
                        </div>

                        <div class="info-row">
                            <strong>Ngày đặt</strong>
                            <?php
                                if (!empty($order->created_at)) {
                                    echo date('d/m/Y H:i', strtotime($order->created_at));
                                } else {
                                    echo 'Chưa có thông tin';
                                }
                            ?>
                        </div>
                    </div>
                </div>

                <h4 class="font-weight-bold mb-3">Sản phẩm trong đơn hàng</h4>

                <?php if (!empty($orderDetails)): ?>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th style="width: 60px;">STT</th>
                                    <th>Sản phẩm</th>
                                    <th style="width: 160px;">Giá</th>
                                    <th style="width: 120px;">Số lượng</th>
                                    <th style="width: 180px;">Thành tiền</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php $index = 1; ?>
                                <?php foreach ($orderDetails as $item): ?>
                                    <tr>
                                        <td><?php echo $index++; ?></td>

                                        <td class="product-name">
                                            <?php echo htmlspecialchars($item->product_name ?? '', ENT_QUOTES, 'UTF-8'); ?>
                                        </td>

                                        <td>
                                            <?php echo number_format($item->price ?? 0, 0, ',', '.'); ?>đ
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars($item->quantity ?? 0, ENT_QUOTES, 'UTF-8'); ?>
                                        </td>

                                        <td class="price-text">
                                            <?php echo number_format($item->subtotal ?? 0, 0, ',', '.'); ?>đ
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="total-box">
                        <span class="total-label">Tổng tiền đơn hàng</span>
                        <span class="total-price">
                            <?php echo number_format($order->total ?? 0, 0, ',', '.'); ?>đ
                        </span>
                    </div>
                <?php else: ?>
                    <div class="empty-detail">
                        Đơn hàng này chưa có sản phẩm.
                    </div>
                <?php endif; ?>

                <div class="action-group">
                    <a href="/index.php?url=Product/orders" class="btn btn-secondary">
                        Quay lại danh sách đơn hàng
                    </a>

                    <a href="/index.php?url=Product" class="btn btn-primary">
                        Tiếp tục mua hàng
                    </a>
                </div>

            <?php else: ?>
                <div class="alert alert-danger">
                    Không tìm thấy đơn hàng.
                </div>

                <a href="/index.php?url=Product/orders" class="btn btn-secondary">
                    Quay lại
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>