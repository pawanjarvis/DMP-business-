<?php
require 'config.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') json_response(['success'=>false,'message'=>'Invalid'], 405);

$token    = trim($_POST['token'] ?? '');
$password = $_POST['password'] ?? '';
if (!$token || !$password) json_response(['success'=>false,'message'=>'Token & password required'], 422);
if (strlen($password) < 6) json_response(['success'=>false,'message'=>'Password min 6 chars'], 422);

$stmt = $conn->prepare("SELECT id FROM users WHERE reset_token=? AND reset_expires > NOW()");
$stmt->bind_param("s", $token); $stmt->execute();
$res = $stmt->get_result();
if ($res->num_rows !== 1) json_response(['success'=>false,'message'=>'Invalid or expired token'], 400);

$user = $res->fetch_assoc();
$hash = password_hash($password, PASSWORD_DEFAULT);
$upd = $conn->prepare("UPDATE users SET password=?, reset_token=NULL, reset_expires=NULL WHERE id=?");
$upd->bind_param("si", $hash, $user['id']); $upd->execute();

json_response(['success'=>true,'message'=>'Password reset successful']);