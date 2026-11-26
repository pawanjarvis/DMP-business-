<?php
require 'config.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') json_response(['success'=>false,'message'=>'Invalid'], 405);

$mobile   = trim($_POST['mobile'] ?? '');
$password = $_POST['password'] ?? '';
if (!$mobile || !$password) json_response(['success'=>false,'message'=>'Mobile & password required'], 422);

$stmt = $conn->prepare("SELECT id, name, mobile, email, password FROM users WHERE mobile = ?");
$stmt->bind_param("s", $mobile); $stmt->execute();
$res = $stmt->get_result();
if ($res->num_rows !== 1) json_response(['success'=>false,'message'=>'User not found'], 404);

$user = $res->fetch_assoc();
if (!password_verify($password, $user['password']))
    json_response(['success'=>false,'message'=>'Invalid password'], 401);

$_SESSION['user_id'] = $user['id'];
$_SESSION['user']    = $user['name'];
$_SESSION['mobile']  = $user['mobile'];

json_response([
    'success'=>true,
    'message'=>'Login successful',
    'user'=>['id'=>$user['id'],'name'=>$user['name'],'mobile'=>$user['mobile'],'email'=>$user['email']]
]);