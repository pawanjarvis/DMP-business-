<?php
require 'config.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') json_response(['success'=>false,'message'=>'Invalid'], 405);
if (!is_logged_in()) json_response(['success'=>false,'message'=>'Please login first'], 401);

$name    = trim($_POST['customer_name'] ?? '');
$mobile  = trim($_POST['mobile'] ?? '');
$address = trim($_POST['address'] ?? '');
$items   = $_POST['items'] ?? '';
$total   = (float)($_POST['total'] ?? 0);

if (!$name || !$items || $total <= 0) json_response(['success'=>false,'message'=>'Missing fields'], 422);

$uid  = $_SESSION['user_id'];
$stmt = $conn->prepare("INSERT INTO orders (user_id, customer_name, mobile, address, items_json, total) VALUES (?,?,?,?,?,?)");
$stmt->bind_param("issssd", $uid, $name, $mobile, $address, $items, $total);

if ($stmt->execute()) {
    json_response(['success'=>true,'order_id'=>$stmt->insert_id]);
} else {
    json_response(['success'=>false,'message'=>'Order failed'], 500);
}