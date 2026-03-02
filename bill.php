<?php
include 'db.php';

$order = null;
$orderId = null;

if (isset($_GET['order_id'])) {
    $orderId = intval($_GET['order_id']);
    $result = mysqli_query($conn, "SELECT * FROM orders WHERE id = $orderId");
    if ($result && mysqli_num_rows($result) > 0) {
        $order = mysqli_fetch_assoc($result);
    }
}

if (!$order) {
    // If no order found, we can either redirect or show a "demo" invoice
    // For this refactor, let's assuming we might want to show it even if mock
    // header('Location: cart.html');
    // exit;
}

// Parse items from JSON
$items = ($order) ? json_decode($order['items'], true) : [];
if (!is_array($items)) {
    $items = [];
}

$orderDate = isset($order['order_date']) ? $order['order_date'] : date('Y-m-d H:i:s');
$customerName = isset($order['customer_name']) ? $order['customer_name'] : 'Guest';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #<?= $orderId ?> - Future Living</title>

    <!-- FONTS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link
        href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Roboto:wght@300;400;700&display=swap"
        rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&display=swap" rel="stylesheet">


    <!-- STYLES -->
    <link rel="stylesheet" href="css/future-theme.css">

    <!-- 3D LIBRARIES -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    
    <style>
        .invoice-card {
            max-width: 800px;
            margin: 40px auto;
            background: var(--fp-bg-panel);
            backdrop-filter: var(--fp-glass-blur);
            border: var(--fp-border-light);
            border-radius: 20px;
            padding: 40px;
            position: relative;
            overflow: hidden;
        }

        .invoice-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            padding-bottom: 20px;
            margin-bottom: 30px;
        }

        .invoice-logo {
            font-family: 'Orbitron';
            font-size: 1.5rem;
            color: white;
        }

        .invoice-details {
            text-align: right;
            color: var(--fp-text-muted);
        }

        .bill-to {
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
        }

        .bill-section h3 {
            color: var(--fp-neon-cyan);
            font-family: 'Orbitron';
            margin-bottom: 10px;
            font-size: 1rem;
        }

        .bill-section p {
            color: white;
            margin: 5px 0;
            font-size: 0.95rem;
        }

        .invoice-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }

        .invoice-table th {
            text-align: left;
            padding: 15px;
            color: var(--fp-neon-cyan);
            border-bottom: 1px solid rgba(255,255,255,0.2);
            font-family: 'Orbitron';
            text-transform: uppercase;
        }

        .invoice-table td {
            padding: 15px;
            border-bottom: 1px solid rgba(255,255,255,0.05);
            color: white;
        }

        .total-section {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 30px;
        }

        .total-box {
            width: 300px;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            color: var(--fp-text-muted);
        }

        .grand-total {
            border-top: 1px solid rgba(255,255,255,0.2);
            padding-top: 15px;
            margin-top: 10px;
            font-size: 1.5rem;
            color: white;
            font-weight: bold;
        }

        .action-buttons {
            display: flex;
            justify-content: center;
            gap: 20px;
        }

        @media print {
            body { background: white; color: black; }
            #bg-canvas, .fp-container > nav { display: none; }
            .invoice-card { border: none; box-shadow: none; backdrop-filter: none; background: white; color: black; }
            h1, h2, h3, p, td, th { color: black !important; }
            .btn-3d, .btn-3d-secondary { display: none; }
        }
    </style>
    <link rel='stylesheet' href='css/ai-chat.css'>
</head>

<body>
    <!-- 3D BACKGROUND CANVAS -->
    <canvas id="bg-canvas"></canvas>

    <div class="fp-container">
        <!-- Navigation -->
        <nav
            style="padding: 20px 0; display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px; border-bottom: 1px solid rgba(255,255,255,0.1);">
            <div class="logo">
                <i class="fas fa-microchip"
                    style="color: var(--fp-neon-cyan); font-size: 1.5rem; margin-right: 10px;"></i>
                <a href="index.html"
                    style="font-family: 'Orbitron', sans-serif; font-weight: 900; font-size: 1.2rem; color: white; text-decoration: none;">NSP
                    GADGETS</a>
            </div>

            <div class="nav-links" style="display: flex; gap: 30px; font-weight: bold;">
                <a href="index.html" style="color: white; text-decoration: none;">HOME</a>
                <a href="order_history.html" style="color: white; text-decoration: none;">ORDERS</a>
            </div>
        </nav>

        <div class="invoice-card">
            <div class="invoice-header">
                <div class="invoice-logo">
                    <i class="fas fa-microchip" style="color: var(--fp-neon-cyan);"></i> NSP GADGETS
                </div>
                <div class="invoice-details">
                    <h2 style="font-family: 'Orbitron'; margin: 0; color: white;">INVOICE</h2>
                    <p>#INV-<?= $orderId ?></p>
                    <p>Date: <?= date('M j, Y', strtotime($orderDate)) ?></p>
                </div>
            </div>

            <div class="bill-to">
                <div class="bill-section">
                    <h3>BILL TO</h3>
                    <p><?= htmlspecialchars($customerName) ?></p>
                    <p>123 Smart Street</p>
                    <p>Tech City, TC 90210</p>
                    <p><?= isset($order['customer_email']) ? htmlspecialchars($order['customer_email']) : '' ?></p>
                </div>
                <div class="bill-section" style="text-align: right;">
                    <h3>PAYMENT METHOD</h3>
                    <p>Online Payment</p>
                    <p>Status: <span style="color: var(--fp-neon-green);">PAID</span></p>
                </div>
            </div>

            <table class="invoice-table">
                <thead>
                    <tr>
                        <th>Item</th>
                        <th>Qty</th>
                        <th>Price</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $grandTotal = 0;
                    foreach ($items as $item): 
                        $itemTotal = $item['price'] * ($item['quantity'] ?? 1);
                        $grandTotal += $itemTotal;
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($item['name']) ?></td>
                        <td><?= $item['quantity'] ?? 1 ?></td>
                        <td>₹<?= number_format($item['price'], 2) ?></td>
                        <td>₹<?= number_format($itemTotal, 2) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div class="total-section">
                <div class="total-box">
                    <div class="total-row">
                        <span>Subtotal</span>
                        <span>₹<?= number_format($grandTotal, 2) ?></span>
                    </div>
                    <div class="total-row">
                        <span>Tax (Incl.)</span>
                        <span>₹0</span>
                    </div>
                    <div class="total-row grand-total">
                        <span>TOTAL</span>
                        <span>₹<?= number_format($grandTotal, 2) ?></span>
                    </div>
                </div>
            </div>

            <div class="action-buttons">
                <button onclick="window.print()" class="btn-3d-secondary"><i class="fas fa-print"></i> Print Invoice</button>
                <a href="index.html" class="btn-3d-primary">Back to Home</a>
            </div>

            <div style="text-align: center; margin-top: 40px; color: var(--fp-text-muted); font-size: 0.8rem;">
                <p>Thank you for shopping with NSP Gadgets. For support, contact support@nspgadgets.com</p>
            </div>
        </div>

    </div>

    <!-- Scripts -->
    <script src="js/3d-background.js"></script>
    <script src='js/ai-chat.js'></script>
</body>
</html>
