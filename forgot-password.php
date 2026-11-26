<?php
require 'config.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') json_response(['success'=>false,'message'=>'Invalid'], 405);

$mobile = trim($_POST['mobile'] ?? '');
if (!$mobile) json_response(['success'=>false,'message'=>'Mobile required'], 422);

$stmt = $conn->prepare("SELECT id FROM users WHERE mobile = ?");
$stmt->bind_param("s", $mobile); $stmt->execute();
if ($stmt->get_result()->num_rows !== 1) json_response(['success'=>false,'message'=>'Mobile not registered'], 404);

$token   = bin2hex(random_bytes(32));
$expires = date('Y-m-d H:i:s', strtotime('+1 hour'));

$upd = $conn->prepare("UPDATE users SET reset_token=?, reset_expires=? WHERE mobile=?");
$upd->bind_param("sss", $token, $expires, $mobile); $upd->execute();

json_response([
    'success'=>true,
    'message'=>'Reset link generated. (In production, send via SMS/Email)',
    'reset_url'=> 'reset-password.html?token=' . $token
]);