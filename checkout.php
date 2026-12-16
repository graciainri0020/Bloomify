
<?php
ob_start();

require_once 'includes/header.php';

// Pastikan pengguna sudah login
if (!user()) {
    flash('Login atau buat akun dahulu untuk checkout.');
    header('Location: login.php');
    exit;
}

// Ambil data keranjang
$cart = $_SESSION['cart'] ?? [];

if (empty($cart)) {
    flash('Keranjang masih kosong.');
    header('Location: shop.php');
    exit;
}

// Hitung subtotal
$subtotal = 0;

foreach ($cart as $item) {
    $subtotal += (float)$item['price'] * (int)$item['qty'];
}

$fee = 20000;
$total = $subtotal + $fee;
$err = '';

// Proses checkout
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    csrf_check();

    // Validasi persetujuan
    if (empty($_POST['agree'])) {
        $err = 'Mohon setujui detail pesanan.';
    } else {

        // Ambil data form
        $phone = trim($_POST['phone'] ?? '');
        $recipient = trim($_POST['recipient'] ?? '');
        $recipient_phone = trim($_POST['recipient_phone'] ?? '');
        $address = trim($_POST['address'] ?? '');
        $city = trim($_POST['city'] ?? '');
        $postal = trim($_POST['postal'] ?? '');
        $date = $_POST['date'] ?? '';
        $time = $_POST['time'] ?? '';
        $delivery = $_POST['delivery'] ?? '';
        $payment = $_POST['payment'] ?? '';
        $notes = trim($_POST['notes'] ?? '');

        if (
            $phone === '' ||
            $recipient === '' ||
            $recipient_phone === '' ||
            $address === '' ||
            $city === '' ||
            $postal === '' ||
            $date === ''
        ) {
            $err = 'Mohon lengkapi seluruh data pengiriman.';
        } else {

            try {

                $pdo->beginTransaction();

                // Nomor pesanan
                $num = 'BLM' . date('ymd') .
                    strtoupper(bin2hex(random_bytes(3)));

                // Simpan pesanan utama
                $sql = "INSERT INTO orders (
                    order_number,
                    user_id,
                    customer_name,
                    customer_email,
                    customer_phone,
                    recipient_name,
                    recipient_phone,
                    delivery_address,
                    city,
                    postal_code,
                    delivery_date,
                    delivery_time,
                    delivery_method,
                    payment_method,
                    delivery_notes,
                    subtotal,
                    delivery_fee,
                    total_price
                ) VALUES (
                    ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?
                )";

                $stmt = $pdo->prepare($sql);

                $stmt->execute([
                    $num,
                    user()['id'],
                    user()['name'],
                    user()['email'],
                    $phone,
                    $recipient,
                    $recipient_phone,
                    $address,
                    $city,
                    $postal,
                    $date,
                    $time,
                    $delivery,
                    $payment,
                    $notes,
                    $subtotal,
                    $fee,
                    $total
                ]);

                $order_id = $pdo->lastInsertId();

                // Simpan detail produk pesanan
                $item_stmt = $pdo->prepare("
                    INSERT INTO order_items (
                        order_id,
                        product_id,
                        product_name,
                        quantity,
                        price,
                        subtotal
                    ) VALUES (?, ?, ?, ?, ?, ?)
                ");

                foreach ($cart as $item) {

                    $product_id = is_numeric($item['id'])
                        ? (int)$item['id']
                        : null;

                    $quantity = (int)$item['qty'];
                    $price = (float)$item['price'];
                    $item_subtotal = $quantity * $price;

                    $item_stmt->execute([
                        $order_id,
                        $product_id,
                        $item['name'],
                        $quantity,
                        $price,
                        $item_subtotal
                    ]);

                    // Kurangi stok jika produk memiliki ID database
                    if ($product_id !== null) {

                        $stock_stmt = $pdo->prepare("
                            UPDATE products
                            SET stock = GREATEST(0, stock - ?)
                            WHERE id = ?
                        ");

                        $stock_stmt->execute([
                            $quantity,
                            $product_id
                        ]);
                    }
                }

                // Simpan transaksi
                $pdo->commit();

                // Kosongkan keranjang setelah transaksi berhasil
                unset($_SESSION['cart']);

                $_SESSION['last_order'] = $num;

                // Arahkan ke halaman sukses
                header(
                    'Location: order_success.php?order=' .
                    urlencode($num)
                );

                exit;

            } catch (Throwable $e) {

                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }

                $err = 'Pesanan gagal disimpan. Silakan periksa database dan coba kembali.';

                // Catat error untuk debugging lokal
                error_log($e->getMessage());
            }
        }
    }
}
?>

<div class="page-banner">
    <h1 class="page-title">Checkout</h1>
    <p>Let's send a little happiness.</p>
</div>

<div class="container section">

    <div class="row g-4">

        <div class="col-lg-7">

            <div class="summary-box">

                <h3 class="content-title">Delivery Details</h3>

                <?php if ($err): ?>
                    <div class="alert alert-danger">
                        <?= e($err) ?>
                    </div>
                <?php endif; ?>

                <form method="post">

                    <?php csrf_field(); ?>

                    <div class="row">

                        <div class="col-md-6">
                            <label class="form-label">Your Phone</label>
                            <input
                                class="form-control mb-3"
                                name="phone"
                                required
                            >
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Recipient Name</label>
                            <input
                                class="form-control mb-3"
                                name="recipient"
                                value="<?= e(user()['name']) ?>"
                                required
                            >
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Recipient Phone</label>
                            <input
                                class="form-control mb-3"
                                name="recipient_phone"
                                required
                            >
                        </div>

                        <div class="col-12">
                            <label class="form-label">Delivery Address</label>
                            <textarea
                                class="form-control mb-3"
                                name="address"
                                required
                            ></textarea>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">City</label>
                            <input
                                class="form-control mb-3"
                                name="city"
                                required
                            >
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Postal Code</label>
                            <input
                                class="form-control mb-3"
                                name="postal"
                                required
                            >
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Delivery Date</label>
                            <input
                                class="form-control mb-3"
                                type="date"
                                name="date"
                                min="<?= date('Y-m-d') ?>"
                                required
                            >
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Delivery Time</label>
                            <select class="form-select mb-3" name="time">
                                <option>09:00–12:00</option>
                                <option>12:00–15:00</option>
                                <option>15:00–18:00</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Delivery Method</label>
                            <select class="form-select mb-3" name="delivery">
                                <option>Standard Delivery</option>
                                <option>Same-Day Delivery (simulation)</option>
                                <option>Store Pickup</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Payment Method</label>
                            <select class="form-select mb-3" name="payment">
                                <option>Bank Transfer (simulation)</option>
                                <option>Cash on Delivery</option>
                                <option>QRIS (simulation)</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Delivery Notes</label>
                            <textarea
                                class="form-control mb-3"
                                name="notes"
                            ></textarea>
                        </div>

                    </div>

                    <div class="alert alert-warning small">
                        Prototype: pembayaran hanya simulasi.
                    </div>

                    <label>
                        <input
                            type="checkbox"
                            name="agree"
                            value="1"
                            required
                        >
                        I agree to the order details.
                    </label>

                    <button class="btn btn-bloom w-100 mt-3" type="submit">
                        Place Order
                    </button>

                </form>

            </div>

        </div>

        <div class="col-lg-5">

            <div class="summary-box">

                <h4>Order Summary</h4>

                <?php foreach ($cart as $item): ?>

                    <div class="d-flex justify-content-between py-2">

                        <span>
                            <?= e($item['name']) ?>
                            × <?= (int)$item['qty'] ?>
                        </span>

                        <span>
                            <?= rupiah(
                                $item['price'] * $item['qty']
                            ) ?>
                        </span>

                    </div>

                <?php endforeach; ?>

                <hr>

                <div class="d-flex justify-content-between">
                    <span>Subtotal</span>
                    <span><?= rupiah($subtotal) ?></span>
                </div>

                <div class="d-flex justify-content-between">
                    <span>Delivery</span>
                    <span><?= rupiah($fee) ?></span>
                </div>

                <hr>

                <div class="d-flex justify-content-between">
                    <b>Total</b>
                    <b><?= rupiah($total) ?></b>
                </div>

            </div>

        </div>

    </div>

</div>

<?php require 'includes/footer.php'; ?>
