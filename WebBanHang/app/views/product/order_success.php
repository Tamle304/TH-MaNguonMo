<?php include 'app/views/shares/header.php'; ?>

<style>
    .success-page {
        background: #f4f7fb;
        min-height: 80vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 0;
    }

    .success-card {
        background: white;
        border-radius: 20px;
        box-shadow: 0 10px 35px rgba(0,0,0,0.08);
        padding: 45px;
        text-align: center;
        max-width: 650px;
        width: 100%;
    }

    .success-icon {
        font-size: 70px;
        color: #22c55e;
        margin-bottom: 20px;
    }

    .success-title {
        font-size: 36px;
        font-weight: 800;
        color: #1f2937;
    }

    .success-text {
        color: #555;
        font-size: 18px;
        margin: 15px 0 30px;
    }

    .btn-custom {
        border-radius: 10px;
        font-weight: 700;
        padding: 12px 22px;
    }
</style>

<div class="success-page">
    <div class="success-card">
        <div class="success-icon">✔</div>

        <h1 class="success-title">Đặt hàng thành công!</h1>

        <p class="success-text">
            Cảm ơn bạn đã đặt hàng. Đơn hàng của bạn đã được ghi nhận.
        </p>

        <a href="/index.php?url=Product" class="btn btn-primary btn-custom">
            Tiếp tục mua hàng
        </a>

        <?php if (isset($_SESSION['user']) && ($_SESSION['user']->role ?? '') === 'admin'): ?>
            <a href="/index.php?url=Product/orders" class="btn btn-success btn-custom ml-2">
                Xem đơn hàng
            </a>
        <?php endif; ?>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>