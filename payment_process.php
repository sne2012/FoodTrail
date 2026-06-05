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
$razorpayOrderId = $checkout['razorpay_order_id'];
$totalAmount = $checkout['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>FlavorFindr | Payment</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
/* ===== Background with gradient animation ===== */
body {
  margin: 0;
  font-family: 'Poppins', sans-serif;
  background: linear-gradient(-45deg, #27ae60, #219150, #1abc9c, #16a085);
  background-size: 400% 400%;
  animation: gradientBG 12s ease infinite;
  display: flex;
  align-items: center;
  justify-content: center;
  height: 100vh;
}
@keyframes gradientBG {
  0% {background-position: 0% 50%;}
  50% {background-position: 100% 50%;}
  100% {background-position: 0% 50%;}
}

/* ===== Card ===== */
.card {
  background: rgba(255,255,255,0.1);
  backdrop-filter: blur(15px);
  -webkit-backdrop-filter: blur(15px);
  border-radius: 20px;
  box-shadow: 0 8px 30px rgba(0,0,0,.2);
  padding: 40px 30px;
  text-align: center;
  color: #fff;
  width: 90%;
  max-width: 420px;
  animation: fadeInUp 1s ease;
}
@keyframes fadeInUp {
  from {opacity: 0; transform: translateY(20px);}
  to {opacity: 1; transform: translateY(0);}
}

/* ===== Heading ===== */
.card h2 {
  font-size: 26px;
  margin-bottom: 15px;
  color: #fff;
}
.card p {
  font-size: 15px;
  opacity: 0.85;
  margin-bottom: 25px;
}

/* ===== Pay Button ===== */
.pay-btn {
  background: #27ae60;
  color: #fff;
  border: none;
  border-radius: 12px;
  padding: 14px 22px;
  font-size: 18px;
  cursor: pointer;
  transition: all 0.3s ease;
  box-shadow: 0 6px 15px rgba(39,174,96,.4);
}
.pay-btn:hover {
  background: #219150;
  transform: translateY(-2px);
  box-shadow: 0 8px 20px rgba(39,174,96,.6);
}
.pay-btn i {
  margin-right: 8px;
}

/* ===== Amount Tag ===== */
.amount-tag {
  font-size: 22px;
  font-weight: 600;
  margin-bottom: 20px;
}
</style>
</head>
<body>

<div class="card">
  <h2><i class="fa fa-credit-card"></i> Secure Payment</h2>
  <p>Complete your order securely using Razorpay</p>
  <div class="amount-tag">Pay ₹<?= $totalAmount ?></div>
  <button id="rzp-button1" class="pay-btn">
    <i class="fa fa-lock"></i> Pay Now
  </button>
</div>

<script>
var options = {
    "key": "<?= $razorpayKeyId ?>",
    "amount": <?= $totalAmount*100 ?>,
    "currency": "INR",
    "name": "FlavorFindr",
    "description": "Order Payment",
    "order_id": "<?= $razorpayOrderId ?>",
    "handler": function (response){
        window.location.href = "payment_success.php?razorpay_payment_id=" 
                                + response.razorpay_payment_id
                                + "&razorpay_order_id=" + response.razorpay_order_id;
    },
    "theme": {"color": "#27ae60"}
};
document.getElementById('rzp-button1').onclick = function(e){
    rzp1 = new Razorpay(options);
    rzp1.open();
    e.preventDefault();
}
</script>

</body>
</html>
