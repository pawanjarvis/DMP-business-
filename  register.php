<?php
require 'config.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') json_response(['success'=>false,'message'=>'Invalid'], 405);

$name     = trim($_POST['name'] ?? '');
$mobile   = trim($_POST['mobile'] ?? '');
$email    = trim($_POST['email'] ?? '');
$address  = trim($_POST['address'] ?? '');
$password = $_POST['password'] ?? '';

if (!$name || !$mobile || !$password) json_response(['success'=>false,'message'=>'Name, mobile, password required'], 422);
if (strlen($password) < 6)            json_response(['success'=>false,'message'=>'Password min 6 chars'], 422);
if (!preg_match('/^[0-9]{10}$/', $mobile)) json_response(['success'=>false,'message'=>'Mobile must be 10 digits'], 422);

$c = $conn->prepare("SELECT id FROM users WHERE mobile = ?");
$c->bind_param("s", $mobile); $c->execute(); $c->store_result();
if ($c->num_rows > 0) json_response(['success'=>false,'message'=>'Mobile already registered'], 409);
$c->close();

$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $conn->prepare("INSERT INTO users (name, mobile, email, address, password) VALUES (?,?,?,?,?)");
$stmt->bind_param("sssss", $name, $mobile, $email, $address, $hash);

if ($stmt->execute()) {
    json_response(['success'=>true, 'message'=>'Registration successful', 'user_id'=>$stmt->insert_id]);
} else {
    json_response(['success'=>false, 'message'=>'Registration failed'], 500);
}