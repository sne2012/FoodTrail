<?php
session_start();
include "db.php";
require_once 'razorpay-php-master/Razorpay.php';
use Razorpay\Api\Api;

$checkout = $_SESSION['checkout'] ?? null;
if (!$checkout) {
    header("Location: checkout.php");
    exit;
}

$razorpayKeyId = "rzp_test_RFzu8DqVhaSxzS";
$razorpayKeySecret = "Na5MBrcVGC9VmvPlS2ddkhs6";
$api = new Api($razorpayKeyId, $razorpayKeySecret);

// ✅ Razorpay se payment id POST bhi aa sakta hai
$razorpay_payment_id = $_POST['razorpay_payment_id'] ?? $_GET['razorpay_payment_id'] ?? '';
$razorpay_order_id   = $_POST['razorpay_order_id'] ?? $_GET['razorpay_order_id'] ?? '';

try {
    if ($razorpay_payment_id) {
        $payment = $api->payment->fetch($razorpay_payment_id);

        if ($payment && $payment->status === 'captured') {
            $cid = $checkout['customer_id'];

            $stmt = $conn->prepare("INSERT INTO orders 
                (customer_id, name, address, phone, payment_method, status, delivery_status, amount, created_at) 
                VALUES (?, ?, ?, ?, ?, 'paid', 'Placed', ?, NOW())");
            $stmt->bind_param("issssd", $cid, $checkout['name'], $checkout['address'], $checkout['phone'], $checkout['payment'], $checkout['total']);
            $stmt->execute();
            $orderId = $stmt->insert_id;
            $stmt->close();

            foreach ($checkout['cart'] as $item) {
                $stmt = $conn->prepare("INSERT INTO order_items (order_id, dish_id, dish_name, variant, qty, price) 
                                        VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->bind_param("iissid", $orderId, $item['id'], $item['name'], $item['variant'], $item['qty'], $item['price']);
                $stmt->execute();
                $stmt->close();
            }

            $_SESSION['cart'] = [];
            unset($_SESSION['checkout']);
            header("Location: orders.php?success=1");
            exit;
        } else {
            echo "Payment not captured. Status: " . ($payment->status ?? 'unknown');
        }
    } else {
        echo "Payment ID not found!";
    }
} catch (Exception $e) {
    echo "Payment verification failed: " . $e->getMessage();
}
?>
