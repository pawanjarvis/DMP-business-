<?php
require 'config.php';
if (!is_logged_in()) { header('Location: login.html'); exit; }

$uid = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT name, mobile, email, address, created_at FROM users WHERE id=?");
$stmt->bind_param("i", $uid); $stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

$ordersStmt = $conn->prepare("SELECT * FROM orders WHERE user_id=? ORDER BY id DESC");
$ordersStmt->bind_param("i", $uid); $ordersStmt->execute();
$orders = $ordersStmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>My Account — RCM KD GROUP</title>
<script src="https://cdn.tailwindcss.com"></script>
<script>tailwind.config={theme:{extend:{colors:{brand:{DEFAULT:'#0F766E',dark:'#115E59'},gold:{DEFAULT:'#D4AF37',dark:'#AA771C'},ink:'#0F172A',mist:'#F8FAFC'}},}};</script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>body{font-family:Inter,sans-serif}</style>
</head>
<body class="bg-mist text-ink">

<header class="bg-white shadow-sm sticky top-0 z-40">
  <div class="mx-auto max-w-7xl px-4 py-4 flex items-center justify-between">
    <a href="index.html" class="flex items-center gap-3">
      <img src="logo.png" class="h-10 w-10 object-contain" onerror="this.style.display='none'">
      <span class="font-extrabold text-xl text-brand">RCM KD GROUP</span>
    </a>
    <nav class="flex items-center gap-3">
      <a href="index.html" class="text-sm font-bold text-ink/60 hover:text-brand">Home</a>
      <a href="logout.php" class="text-sm font-bold bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg">Logout</a>
    </nav>
  </div>
</header>

<main class="mx-auto max-w-5xl px-4 py-10">
  <h1 class="text-3xl font-extrabold mb-2">My Account</h1>
  <p class="text-ink/50 mb-8">Manage your profile and orders</p>

  <div class="grid md:grid-cols-3 gap-6">
    <!-- Profile -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-ink/5">
      <div class="flex items-center gap-4 mb-6">
        <div class="h-16 w-16 rounded-full bg-brand text-white flex items-center justify-center font-extrabold text-2xl"><?= strtoupper(substr($user['name'],0,1)) ?></div>
        <div>
          <h2 class="font-extrabold text-lg"><?= htmlspecialchars($user['name']) ?></h2>
          <p class="text-xs text-ink/50">Member since <?= date('M Y', strtotime($user['created_at'])) ?></p>
        </div>
      </div>
      <div class="space-y-3 text-sm">
        <div><p class="text-ink/50 text-xs font-bold uppercase">Mobile</p><p class="font-semibold"><?= htmlspecialchars($user['mobile']) ?></p></div>
        <div><p class="text-ink/50 text-xs font-bold uppercase">Email</p><p class="font-semibold"><?= htmlspecialchars($user['email'] ?: '—') ?></p></div>
        <div><p class="text-ink/50 text-xs font-bold uppercase">Address</p><p class="font-semibold"><?= htmlspecialchars($user['address'] ?: '—') ?></p></div>
      </div>
    </div>

    <!-- Orders -->
    <div class="md:col-span-2 bg-white p-6 rounded-2xl shadow-sm border border-ink/5">
      <h2 class="font-extrabold text-lg mb-4">My Orders</h2>
      <?php if ($orders->num_rows === 0): ?>
        <div class="text-center py-12 text-ink/40">
          <p class="text-lg font-bold">No orders yet</p>
          <a href="index.html#products" class="inline-block mt-4 bg-brand text-white font-bold px-6 py-2 rounded-lg hover:bg-brand-dark">Start Shopping</a>
        </div>
      <?php else: ?>
        <div class="space-y-3">
        <?php while($o = $orders->fetch_assoc()):
          $items = json_decode($o['items_json'], true) ?: []; ?>
          <div class="border border-ink/10 rounded-xl p-4">
            <div class="flex justify-between items-start mb-2">
              <div>
                <p class="font-bold text-brand text-sm">Order #<?= $o['id'] ?></p>
                <p class="text-xs text-ink/50"><?= date('d M Y, H:i', strtotime($o['created_at'])) ?></p>
              </div>
              <span class="text-xs font-bold px-2 py-1 rounded-full
                <?= $o['status']==='delivered'?'bg-green-100 text-green-700':
                   ($o['status']==='cancelled'?'bg-red-100 text-red-700':
                   ($o['status']==='processing'?'bg-blue-100 text-blue-700':'bg-yellow-100 text-yellow-700')) ?>">
                <?= ucfirst($o['status']) ?>
              </span>
            </div>
            <div class="text-xs text-ink/60 mb-2">
              <?php foreach($items as $it): ?>
                <div class="flex justify-between py-0.5"><span><?= htmlspecialchars($it['name']) ?> × <?= $it['qty'] ?></span><span>₹<?= $it['price']*$it['qty'] ?></span></div>
              <?php endforeach; ?>
            </div>
            <div class="flex justify-between pt-2 border-t border-ink/10 font-extrabold text-brand">
              <span>Total</span><span>₹<?= number_format($o['total'], 2) ?></span>
            </div>
          </div>
        <?php endwhile; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>
</main>
</body>
</html>