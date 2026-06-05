<?php
function customerId(): int {
  return isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : 0;
}
function requireCustomer() {
  if (!customerId()) {
    http_response_code(401);
    echo json_encode(['status'=>'error','message'=>'Please login first','redirect'=>'login.html']);
    exit;
  }
}
function esc($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
?>
