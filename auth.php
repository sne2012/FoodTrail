<?php
if (session_status() === PHP_SESSION_NONE) session_start();

function cid(): int {
  return isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : 0;
}
function require_login_json() {
  if (!cid()) {
    header('Content-Type: application/json');
    http_response_code(401);
    echo json_encode(['status'=>'error','message'=>'Please log in to continue','redirect'=>'login.html']);
    exit;
  }
}
function require_login_page() {
  if (!cid()) {
    header("Location: login.html");
    exit;
  }
}
function esc($s=''){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
