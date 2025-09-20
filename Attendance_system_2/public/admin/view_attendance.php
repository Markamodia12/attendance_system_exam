<?php
require_once __DIR__.'/../../helpers/functions.php';
require_once __DIR__.'/../../models/Attendance.php';
require_once __DIR__.'/../../models/Course.php';
requireAdmin();

$att = new Attendance();

$results = $att->allAttendance();
?>
<!doctype html>
<html>
<head>
  <script src="https://cdn.tailwindcss.com"></script>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>View Attendance</title>
</head>
<body class="bg-gray-50 p-6">
  <div class="max-w-5xl mx-auto bg-white p-6 rounded shadow">
    <h1 class="text-2xl mb-4">All Attendance Records</h1>
    <a href="dashboard.php" class="text-blue-600 mb-4 inline-block"><- Back</a>
    <table class="w-full mt-4 border-collapse">
      <thead>
        <tr class="bg-gray-100">
          <th class="border p-2">Student</th>
          <th class="border p-2">Course</th>
          <th class="border p-2">Year</th>
          <th class="border p-2">Date</th>
          <th class="border p-2">Time</th>
          <th class="border p-2">Status</th>
        </tr>
      </thead>
      <tbody>
        <?php if(empty($results)): ?>
          <tr><td class="p-2 text-center" colspan="6">No attendance records found.</td></tr>
        <?php else: foreach($results as $r): ?>
          <tr>
            <td class="border p-2"><?php echo htmlspecialchars($r['name']); ?></td>
            <td class="border p-2"><?php echo htmlspecialchars($r['program_name']); ?></td>
            <td class="border p-2"><?php echo htmlspecialchars($r['year_level']); ?></td>
            <td class="border p-2"><?php echo $r['date']; ?></td>
            <td class="border p-2"><?php echo $r['time']; ?></td>
            <td class="border p-2"><?php echo $r['status']; ?></td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</body>
</html>