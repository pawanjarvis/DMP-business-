<?php
require 'config.php';
if (!is_admin()) { header('Location: admin-login.html'); exit; }

if (isset($_POST['update_status'], $_POST['order_id'])) {
    $stmt = $conn->prepare("UPDATE orders SET status=? WHERE id=?");
    $stmt->bind_param("si", $_POST['status'], $_POST['order_id']);
    $stmt->execute();
    header('Location: admin-dashboard.php'); exit;
}
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM orders WHERE id = $id");
    header('Location: admin-dashboard.php'); exit;
}

$usersCount  = $conn->query("SELECT COUNT(*) c FROM users")->fetch_assoc()['c'];
$ordersCount = $conn->query("SELECT COUNT(*) c FROM orders")->fetch_assoc()['c'];
$salesTotal  = $conn->query("SELECT IFNULL(SUM(total),0) s FROM orders")->fetch_assoc()['s'];
$orders      = $conn->query("SELECT * FROM orders ORDER BY id DESC LIMIT 100");
$users       = $conn->query("SELECT id, name, mobile, email, created_at FROM users ORDER BY id DESC LIMIT 50");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Admin Dashboard — RCM KD GROUP</title>
<script src="https://cdn.tailwindcss.com"></script>
<script>tailwind.config={theme:{extend:{colors:{brand:{DEFAULT:'#0F766E',dark:'#115E59'},gold:{DEFAULT:'#D4AF37',dark:'#AA771C'},ink:'#0F172A',mist:'#F8FAFC'}},}};</script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>body{font-family:Inter,sans-serif}</style>
</head>
<body class="bg-mist text-ink">

<header class="bg-ink text-white shadow-lg">
  <div class="mx-auto max-w-7xl px-4 py-4 flex items-center justify-between">
    <div class="flex items-center gap-3">
      <span class="h-10 w-10 rounded-full bg-gold flex items-center justify-center font-extrabold text-ink">A</span>
      <div>
        <h1 class="font-extrabold">RCM KD Admin</h1>
        <p class="text-xs text-white/60">Signed in as <?= htmlspecialchars($_SESSION['admin']) ?></p>
      </div>
    </div>
    <a href="logout.php" class="text-sm font-bold bg-red-600 hover:bg-red-700 px-4 py-2 rounded-lg">Logout</a>
  </div>
</header>

<main class="mx-auto max-w-7xl px-4 py-8">
  <div class="grid gap-4 sm:grid-cols-3 mb-8">
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-ink/5">
      <p class="text-sm text-ink/50 font-bold">Total Users</p>
      <p class="text-4xl font-extrabold text-brand mt-2"><?= $usersCount ?></p>
    </div>
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-ink/5">
      <p class="text-sm text-ink/50 font-bold">Total Orders</p>
      <p class="text-4xl font-extrabold text-gold-dark mt-2"><?= $ordersCount ?></p>
    </div>
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-ink/5">
      <p class="text-sm text-ink/50 font-bold">Total Sales</p>
      <p class="text-4xl font-extrabold text-green-600 mt-2">₹<?= number_format($salesTotal) ?></p>
    </div>
  </div>

  <div class="bg-white rounded-2xl shadow-sm border border-ink/5 overflow-hidden mb-8">
    <div class="px-6 py-4 border-b border-ink/10 flex justify-between items-center">
      <h2 class="text-lg font-extrabold">Recent Orders</h2>
      <span class="text-xs text-ink/50"><?= $ordersCount ?> total</span>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead class="bg-mist text-left">
          <tr><th class="p-3">ID</th><th class="p-3">Customer</th><th class="p-3">Mobile</th><th class="p-3">Items</th><th class="p-3">Total</th><th class="p-3">Status</th><th class="p-3">Date</th><th class="p-3">Actions</th></tr>
        </thead>
        <tbody>
        <?php while($o = $orders->fetch_assoc()):
          $items = json_decode($o['items_json'], true) ?: []; ?>
          <tr class="border-b border-ink/5 hover:bg-mist/50">
            <td class="p-3 font-mono text-xs">#<?= $o['id'] ?></td>
            <td class="p-3 font-semibold"><?= htmlspecialchars($o['customer_name']) ?></td>
            <td class="p-3"><?= htmlspecialchars($o['mobile']) ?></td>
            <td class="p-3 text-xs"><?= count($items) ?> item(s)</td>
            <td class="p-3 font-bold text-brand">₹<?= number_format($o['total'], 2) ?></td>
            <td class="p-3">
              <form method="POST" class="inline">
                <input type="hidden" name="order_id" value="<?= $o['id'] ?>">
                <select name="status" onchange="this.form.submit()" class="text-xs font-bold rounded px-2 py-1 border">
                  <?php foreach(['pending','processing','delivered','cancelled'] as $s): ?>
                    <option value="<?= $s ?>" <?= $o['status']===$s?'selected':'' ?>><?= ucfirst($s) ?></option>
                  <?php endforeach; ?>
                </select>
              </form>
            </td>
            <td class="p-3 text-xs text-ink/60"><?= date('d M, H:i', strtotime($o['created_at'])) ?></td>
            <td class="p-3">
              <a href="?delete=<?= $o['id'] ?>" onclick="return confirm('Delete order?')" class="text-red-600 text-xs font-bold hover:underline">Delete</a>
            </td>
          </tr>
        <?php endwhile; if($ordersCount === 0): ?>
          <tr><td colspan="8" class="p-8 text-center text-ink/40">No orders yet</td></tr>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <div class="bg-white rounded-2xl shadow-sm border border-ink/5 overflow-hidden">
    <div class="px-6 py-4 border-b border-ink/10"><h2 class="text-lg font-extrabold">Registered Users</h2></div>
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead class="bg-mist text-left">
          <tr><th class="p-3">ID</th><th class="p-3">Name</th><th class="p-3">Mobile</th><th class="p-3">Email</th><th class="p-3">Joined</th></tr>
        </thead>
        <tbody>
        <?php while($u = $users->fetch_assoc()): ?>
          <tr class="border-b border-ink/5 hover:bg-mist/50">
            <td class="p-3 font-mono text-xs">#<?= $u['id'] ?></td>
            <td class="p-3 font-semibold"><?= htmlspecialchars($u['name']) ?></td>
            <td class="p-3"><?= htmlspecialchars($u['mobile']) ?></td>
            <td class="p-3 text-ink/60"><?= htmlspecialchars($u['email'] ?: '—') ?></td>
            <td class="p-3 text-xs text-ink/60"><?= date('d M Y', strtotime($u['created_at'])) ?></td>
          </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</main>
</body>
</html>