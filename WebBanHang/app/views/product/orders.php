<?php include 'app/views/shares/header.php'; ?>

<style>
    .orders-page {
        background: #f4f6f9;
        min-height: 80vh;
        padding: 40px 0;
    }

    .orders-card {
        background: #fff;
        border-radius: 18px;
        padding: 30px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    }

    .orders-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 25px;
    }

    .orders-title {
        font-size: 36px;
        font-weight: 800;
        color: #111827;
        margin: 0;
    }

    .orders-subtitle {
        color: #6b7280;
        margin-top: 6px;
        margin-bottom: 0;
    }

    .btn-back {
        border-radius: 10px;
        font-weight: 700;
        padding: 10px 18px;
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

    .customer-info {
        text-align: left !important;
    }

    .customer-name {
        font-weight: 800;
        color: #111827;
    }

    .customer-phone {
        color: #6b7280;
        font-size: 14px;
    }

    .address-cell {
        text-align: left !important;
        max-width: 260px;
        color: #374151;
    }

    .order-total {
        color: #d70018;
        font-weight: 900;
        font-size: 17px;
        white-space: nowrap;
    }

    .status-badge {
        display: inline-block;
        background: #dcfce7;
        color: #15803d;
        padding: 6px 12px;
        border-radius: 999px;
        font-weight: 800;
        font-size: 13px;
        white-space: nowrap;
    }

    .btn-detail {
        border-radius: 10px;
        font-weight: 700;
        padding: 7px 14px;
    }

    .empty-box {
        background: #f8fafc;
        border-radius: 14px;
        padding: 40px;
        text-align: center;
        color: #6b7280;
        font-size: 18px;
        font-weight: 600;
        border: 1px solid #e5e7eb;
    }

    .empty-box h3 {
        color: #111827;
        font-weight: 800;
        margin-bottom: 10px;
    }
</style>

<div class="orders-page">
    <div class="container">
        <div class="orders-card">
            <div class="orders-header">
                <div>
                    <h1 class="orders-title">Danh sách đơn hàng</h1>
                    <p class="orders-subtitle">
                        Theo dõi các đơn hàng khách đã đặt trong hệ thống.
                    </p>
                </div>

                <a href="/index.php?url=Product" class="btn btn-secondary btn-back">
                    Quay lại sản phẩm
                </a>
            </div>

            <?php if (!empty($orders)): ?>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>STT</th>
                                <th>Mã đơn</th>
                                <th>Khách hàng</th>
                                <th>Địa chỉ</th>
                                <th>Tổng tiền</th>
                                <th>Ngày đặt</th>
                                <th>Trạng thái</th>
                                <th>Chi tiết</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php $index = 1; ?>
                            <?php foreach ($orders as $order): ?>
                                <tr>
                                    <td><?php echo $index++; ?></td>

                                    <td>
                                        <strong>#<?php echo htmlspecialchars($order->id, ENT_QUOTES, 'UTF-8'); ?></strong>
                                    </td>

                                    <td class="customer-info">
                                        <div class="customer-name">
                                            <?php echo htmlspecialchars($order->customer_name ?? '', ENT_QUOTES, 'UTF-8'); ?>
                                        </div>

                                        <div class="customer-phone">
                                            <?php echo htmlspecialchars($order->phone ?? '', ENT_QUOTES, 'UTF-8'); ?>
                                        </div>
                                    </td>

                                    <td class="address-cell">
                                        <?php echo htmlspecialchars($order->address ?? '', ENT_QUOTES, 'UTF-8'); ?>
                                    </td>

                                    <td class="order-total">
                                        <?php echo number_format($order->total ?? 0, 0, ',', '.'); ?>đ
                                    </td>

                                    <td>
                                        <?php
                                            if (!empty($order->created_at)) {
                                                echo date('d/m/Y H:i', strtotime($order->created_at));
                                            } else {
                                                echo 'Chưa có';
                                            }
                                        ?>
                                    </td>

                                    <td>
                                        <span class="status-badge">Đã đặt</span>
                                    </td>

                                    <td>
                                        <a href="/index.php?url=Product/orderDetail/<?php echo $order->id; ?>"
                                           class="btn btn-primary btn-sm btn-detail">
                                            Xem
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="empty-box">
                    <h3>Chưa có đơn hàng nào</h3>
                    <p>Hãy thêm sản phẩm vào giỏ hàng và đặt hàng để xem tại đây.</p>

                    <a href="/index.php?url=Product" class="btn btn-primary mt-2">
                        Mua hàng ngay
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>