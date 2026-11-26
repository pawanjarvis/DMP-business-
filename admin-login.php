<?php
require 'config.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') json_response(['success'=>false,'message'=>'Invalid'], 405);

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

$stmt = $conn->prepare("SELECT id, username, password FROM admins WHERE username = ?");
$stmt->bind_param("s", $username); $stmt->execute();
$res = $stmt->get_result();
if ($res->num_rows !== 1) json_response(['success'=>false,'message'=>'Admin not found'], 404);

$admin = $res->fetch_assoc();
if (!password_verify($password, $admin['password']))
    json_response(['success'=>false,'message'=>'Invalid password'], 401);

$_SESSION['admin_id'] = $admin['id'];
$_SESSION['admin']    = $admin['username'];
json_response(['success'=>true,'message'=>'Admin login successful']);