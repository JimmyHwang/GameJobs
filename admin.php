<?php
$file = 'data.json';
$data = file_exists($file) ? json_decode(file_get_contents($file), true) : [];

// 排序：按時間先後
usort($data, fn($a, $b) => strtotime($a['time']) - strtotime($b['time']));

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
  $userTz = $_POST['timezone'] ?? 'UTC';
  $date = new DateTime($_POST['date'] . ' ' . $_POST['time'], new DateTimeZone($userTz));
  $date->setTimezone(new DateTimeZone('UTC'));
  
  // admin.php 儲存區塊
  $data[] = [
    'id' => time(),
    'description' => $_POST['description'],
    'time' => $date->format('Y-m-d H:i:s'),
    'timezone' => $userTz // 新增此欄位
  ];
  file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));
  header('Location: admin.php');
  exit;
}

if (isset($_GET['delete'])) {
  $data = array_filter($data, fn($item) => $item['id'] != $_GET['delete']);
  file_put_contents($file, json_encode(array_values($data), JSON_PRETTY_PRINT));
  header('Location: admin.php');
  exit;
}
?>

<!DOCTYPE html>
<html>
<head>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'Roboto', sans-serif; padding: 20px; background: #fafafa; }
    .mat-card { background: white; padding: 16px; border-radius: 4px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); margin-bottom: 20px; }
    table { width: 100%; border-collapse: collapse; background: white; }
    th, td { padding: 12px; border-bottom: 1px solid #ddd; text-align: left; }
    .btn { padding: 8px 16px; border-radius: 4px; cursor: pointer; border: none; background: #3f51b5; color: white; }
  </style>
</head>
<body>
  <div class="mat-card">
    <h2>新增事件</h2>
    <form method="POST">
      <input type="date" name="date" required>
      <input type="time" name="time" required>
      <select name="timezone"><option value="Asia/Taipei">台北</option><option value="UTC">UTC</option></select>
      <input type="text" name="description" placeholder="描述" required>
      <button type="submit" name="add" class="btn">新增</button>
    </form>
  </div>

  <div class="mat-card">
    <table>
      <thead><tr><th>ID</th><th>描述</th><th>時間 (UTC)</th><th>Action</th></tr></thead>
      <tbody>
        <?php foreach ($data as $item): ?>
          <tr>
            <td><?= $item['id'] ?></td>
            <td><?= $item['description'] ?></td>
            <td><?= $item['time'] ?></td>
            <td><a href="?delete=<?= $item['id'] ?>" style="color:red;">刪除</a></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</body>
</html>