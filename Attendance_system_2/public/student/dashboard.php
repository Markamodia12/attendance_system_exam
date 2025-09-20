
<?php
require_once __DIR__.'/../../helpers/functions.php';
require_once __DIR__.'/../../models/User.php';
require_once __DIR__.'/../../models/Attendance.php';
requireLogin();
$userModel = new User();
$attModel = new Attendance();
$user = $userModel->findById($_SESSION['user_id']);
$history = $attModel->historyForStudent($user['id']);
?>
<!doctype html>
<html><head>
<script src="https://cdn.tailwindcss.com"></script>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Student Dashboard</title>
</head><body class="bg-gray-50 p-6">
  <div class="max-w-4xl mx-auto bg-white p-4 rounded shadow">
    <div class="flex justify-between items-center mb-4">
      <h1 class="text-xl">Welcome, <?php echo htmlspecialchars($user['name']); ?></h1>
      <div class="flex gap-2">
        <a href="../logout.php" class="text-red-600">Logout</a>
        <a href="mark_attendance.php" class="px-3 py-1 bg-blue-600 text-white rounded">Mark Attendance</a>
        <a href="excuse_letters.php" class="px-3 py-1 bg-indigo-600 text-white rounded">Excuse Letters</a>
      </div>
    </div>
    <p class="text-sm mb-3">Program: <?php echo htmlspecialchars($user['program_name'] ?? 'N/A'); ?> — Year: <?php echo htmlspecialchars($user['year_level'] ?? 'N/A'); ?></p>

    <h2 class="font-semibold mb-2">Attendance History</h2>
    <table class="w-full border-collapse">
      <thead><tr><th class="border p-2">Date</th><th class="border p-2">Time</th><th class="border p-2">Course</th><th class="border p-2">Status</th></tr></thead>
      <tbody>
        <?php if(empty($history)): ?>
          <tr><td class="p-2" colspan="4">No attendance history yet.</td></tr>
        <?php else: foreach($history as $h): ?>
          <tr>
            <td class="border p-2"><?php echo $h['date']; ?></td>
            <td class="border p-2"><?php echo $h['time']; ?></td>
            <td class="border p-2"><?php echo htmlspecialchars($h['program_name']); ?></td>
            <td class="border p-2"><?php echo $h['status']; ?></td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</body></html>
