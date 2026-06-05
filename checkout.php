<?php
session_start();
include "db.php";
require_once 'razorpay-php-master/Razorpay.php'; // path to extracted SDK
use Razorpay\Api\Api;

$razorpayKeyId = "rzp_test_RFzu8DqVhaSxzS";     //API KEY ID
$razorpayKeySecret = "Na5MBrcVGC9VmvPlS2ddkhs6"; // API SECRET KEY

include "auth.php";

$cart = $_SESSION['cart'] ?? [];
if (!$cart) {
    header("Location: cart.php");
    exit;
}

$grand = 0;
foreach ($cart as $c) {
    $grand += $c['price'] * $c['qty'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $payment = $_POST['payment'] ?? 'COD';

    if ($name && $address && $phone) {
        $_SESSION['checkout'] = [
            "name" => $name,
            "address" => $address,
            "phone" => $phone,
            "payment" => $payment,
            "total" => $grand,   // ✅ use "total"
            "cart" => $cart,
            "customer_id" => $_SESSION['user_id'] ?? 0
        ];

        if ($payment === "COD") {
            $cid = $_SESSION['checkout']['customer_id'];
            $stmt = $conn->prepare("INSERT INTO orders 
                (customer_id, name, address, phone, payment_method, status, delivery_status, amount, created_at) 
                VALUES (?, ?, ?, ?, ?, 'pending', 'Placed', ?, NOW())");
            $stmt->bind_param("issssd", $cid, $name, $address, $phone, $payment, $grand);
            $stmt->execute();
            $orderId = $stmt->insert_id;
            $stmt->close();

           foreach ($cart as $item) {
    $stmt = $conn->prepare("INSERT INTO order_items 
        (order_id, dish_id, dish_name, variant, qty, price, status) 
        VALUES (?, ?, ?, ?, ?, ?, 'Pending')");
    $stmt->bind_param("iissid", $orderId, $item['id'], $item['name'], $item['variant'], $item['qty'], $item['price']);
    $stmt->execute();
    $stmt->close();
}


            $_SESSION['cart'] = [];
            unset($_SESSION['checkout']);
            header("Location: orders.php?success=1");
            exit;
        } else {
            $api = new Api($razorpayKeyId, $razorpayKeySecret);

            $orderData = [
                'receipt'         => 'order_rcptid_'.time(),
                'amount'          => $grand * 100, // in paise
                'currency'        => 'INR',
                'payment_capture' => 1
            ];
            $razorpayOrder = $api->order->create($orderData);

            $_SESSION['checkout']['razorpay_order_id'] = $razorpayOrder['id'];

            // Redirect to payment page
            header("Location: payment_process.php");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Checkout - FlavorFindr</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
:root { --accent:#27ae60; --bg-light:#f0f2f5; --bg-dark:#0f0f0f;
--card-light:rgba(255,255,255,0.65); --card-dark:rgba(30,30,30,0.65); --blur:20px; }
body { font-family:'Poppins',sans-serif; margin:0; padding:0; background:var(--bg-light); color:#222; transition:.3s; }
body.dark { background:var(--bg-dark); color:#eee; }
header { display:flex; justify-content:space-between; align-items:center; padding:14px 24px;
background:var(--card-light); backdrop-filter: blur(var(--blur)); -webkit-backdrop-filter: blur(var(--blur));
border-radius:0 0 18px 18px; box-shadow:0 4px 12px rgba(0,0,0,.15);}
body.dark header { background:var(--card-dark);}
.theme-btn { background:transparent; border:none; font-size:18px; cursor:pointer; color:inherit;}
.page { max-width:1000px; margin:30px auto; padding:20px; display:grid; grid-template-columns:2fr 1fr; gap:24px;}
h2 {text-align:center;margin-bottom:20px;}
.form-box, .summary { background:var(--card-light); border-radius:20px; padding:24px; backdrop-filter: blur(var(--blur));
-webkit-backdrop-filter: blur(var(--blur)); box-shadow:0 6px 20px rgba(0,0,0,.15);}
body.dark .form-box, body.dark .summary { background:var(--card-dark);}
label {font-weight:600;display:block;margin-top:12px;}
input, textarea, select { width:100%;padding:10px;margin-top:6px; border-radius:10px;border:1px solid #ccc;
background:#fff;color:#222;}
body.dark input, body.dark textarea, body.dark select { background:#222;color:#eee;border-color:#333;}
.btn { background:var(--accent);color:#fff; padding:12px;border:none;border-radius:12px; font-size:16px;cursor:pointer;width:100%;
margin-top:20px;transition:.3s; box-shadow:0 6px 14px rgba(39,174,96,.3);}
.btn:hover {background:#219150;}
.total-line { display:flex;justify-content:space-between; margin:10px 0;font-weight:600;font-size:16px;}
.error {color:#e74c3c;font-size:13px;margin-top:4px;}
</style>
</head>
<body>
<header>
  <a href="cart.php" style="color:var(--accent);text-decoration:none;font-weight:600;">
    <i class="fa fa-arrow-left"></i> Back to Cart
  </a>
  <button id="themeToggle" class="theme-btn"><i class="fa fa-moon"></i></button>
</header>

<h2>Checkout</h2>
<div class="page">
  <div class="form-box">
    <form method="post" id="checkoutForm" novalidate>
      <label>Full Name*</label>
      <input type="text" name="name" id="name" required>
      <div class="error" id="nameError"></div>

      <label>Address*</label>
      <textarea name="address" id="address" required></textarea>
      <div class="error" id="addressError"></div>

      <label>Phone*</label>
      <input type="text" name="phone" id="phone" required>
      <div class="error" id="phoneError"></div>

      <label>Payment Method</label>
      <select name="payment">
        <option value="COD">Cash on Delivery</option>
        <option value="Online">Online Payment (Razorpay)</option>
      </select>
      <button type="submit" class="btn"><i class="fa fa-check"></i> Place Order</button>
    </form>
  </div>

  <div class="summary">
    <h3>Order Summary</h3>
    <?php foreach ($cart as $c): ?>
      <div class="total-line">
        <span><?= htmlspecialchars($c['name']) ?> × <?= $c['qty'] ?></span>
        <span>₹<?= $c['price']*$c['qty'] ?></span>
      </div>
    <?php endforeach; ?>
    <hr>
    <div class="total-line" style="font-size:18px;">
      <span>Total</span>
      <span>₹<?= $grand ?></span>
    </div>
  </div>
</div>

<script>
const form = document.getElementById("checkoutForm");

const nameInput = document.getElementById("name");
const addressInput = document.getElementById("address");
const phoneInput = document.getElementById("phone");

const nameError = document.getElementById("nameError");
const addressError = document.getElementById("addressError");
const phoneError = document.getElementById("phoneError");

// Helper → set error or success styles
function setError(input, errorDiv, message) {
  input.style.borderColor = "#e74c3c";
  errorDiv.textContent = message;
}
function clearError(input, errorDiv) {
  input.style.borderColor = "#27ae60";
  errorDiv.textContent = "";
}

// Name validation → required + only alphabets
function validateName() {
  const value = nameInput.value.trim();
  const regex = /^[A-Za-z\s]+$/;

  if (value === "") {
    setError(nameInput, nameError, "⚠️ Full name is required");
    return false;
  } else if (!regex.test(value)) {
    setError(nameInput, nameError, "⚠️ Name must contain only letters and spaces");
    return false;
  }
  clearError(nameInput, nameError);
  return true;
}

// Address validation → required + minimum 10 chars
function validateAddress() {
  const value = addressInput.value.trim();

  if (value === "") {
    setError(addressInput, addressError, "⚠️ Address is required");
    return false;
  } else if (value.length < 10) {
    setError(addressInput, addressError, "⚠️ Address must be at least 10 characters");
    return false;
  }
  clearError(addressInput, addressError);
  return true;
}

// Phone validation → required + valid Indian format
function validatePhone() {
  const value = phoneInput.value.trim();
  const regex = /^[6-9]\d{9}$/;

  if (value === "") {
    setError(phoneInput, phoneError, "⚠️ Phone number is required");
    return false;
  } else if (!regex.test(value)) {
    setError(phoneInput, phoneError, "⚠️ Enter a valid 10-digit phone number");
    return false;
  }
  clearError(phoneInput, phoneError);
  return true;
}

// Live validation (as user types)
nameInput.addEventListener("input", validateName);
addressInput.addEventListener("input", validateAddress);
phoneInput.addEventListener("input", validatePhone);

// Final check on submit
form.addEventListener("submit", function(e) {
  let valid = validateName() & validateAddress() & validatePhone();
  if (!valid) {
    e.preventDefault();
  }
});

// Dark mode toggle
const toggle=document.getElementById('themeToggle');
const body=document.body;
if(localStorage.getItem("theme")==="dark"){
  body.classList.add("dark");
  toggle.innerHTML='<i class="fa fa-sun"></i>';
}
toggle.addEventListener("click",()=>{
  body.classList.toggle("dark");
  if(body.classList.contains("dark")){
    localStorage.setItem("theme","dark");
    toggle.innerHTML='<i class="fa fa-sun"></i>';
  } else {
    localStorage.setItem("theme","light");
    toggle.innerHTML='<i class="fa fa-moon"></i>';
  }
});
</script>

</body>
</html>
