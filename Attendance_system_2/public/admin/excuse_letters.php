<?php
require_once __DIR__.'/../../helpers/functions.php';
require_once __DIR__.'/../../models/Course.php';
require_once __DIR__.'/../../models/ExcuseLetter.php';
requireAdmin();

$courseModel = new Course();
$excuseModel = new ExcuseLetter();
$courses = $courseModel->all();

if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['action'], $_POST['id'])){
    $id = (int)$_POST['id'];
    $status = $_POST['action'] === 'approve' ? 'approved' : 'rejected';
    $excuseModel->updateStatus($id,$status);
    flash('success','Updated status to '.$status.'.');
    header('Location: excuse_letters.php?course_id='.(int)($_GET['course_id'] ?? 0));
    exit;
}

$selectedCourse = isset($_GET['course_id']) ? (int)$_GET['course_id'] : 0;
$list = $selectedCourse ? $excuseModel->byCourse($selectedCourse) : [];
$success = flash('success');
?>
<!doctype html>
<html><head>
<script src="https://cdn.tailwindcss.com"></script>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Excuse Letters (Admin)</title>
</head><body class="bg-gray-50 p-6">
  <div class="max-w-5xl mx-auto bg-white p-4 rounded shadow">
    <div class="flex justify-between items-center mb-4">
      <h1 class="text-xl">Excuse Letters (Admin)</h1>
      <a href="dashboard.php" class="text-blue-600">← Back</a>
    </div>
    <form method="get" class="flex gap-2 mb-4">
      <select name="course_id" class="p-2 border rounded" required>
        <option value="">Select Program</option>
        <?php foreach($courses as $c): ?>
          <option value="<?php echo $c['id']; ?>" <?php echo $selectedCourse===$c['id']?'selected':''; ?>><?php echo htmlspecialchars($c['program_code'].' - '.$c['program_name']); ?></option>
        <?php endforeach; ?>
      </select>
      <button class="bg-blue-600 text-white px-4 py-2 rounded">Filter</button>
    </form>
    <?php if($success): ?><div class="bg-green-100 text-green-700 p-2 rounded mb-3"><?php echo htmlspecialchars($success); ?></div><?php endif; ?>

    <?php if($selectedCourse): ?>
    <table class="w-full border-collapse">
      <thead><tr><th class="border p-2">Submitted</th><th class="border p-2">Student</th><th class="border p-2">Year</th><th class="border p-2">Date</th><th class="border p-2">Reason</th><th class="border p-2">Status</th><th class="border p-2">Action</th></tr></thead>
      <tbody>
        <?php if(empty($list)): ?>
          <tr><td class="p-2" colspan="7">No excuse letters for this program.</td></tr>
        <?php else: foreach($list as $row): ?>
          <tr>
            <td class="border p-2"><?php echo htmlspecialchars($row['created_at']); ?></td>
            <td class="border p-2"><?php echo htmlspecialchars($row['name']); ?></td>
            <td class="border p-2"><?php echo htmlspecialchars($row['year_level']); ?></td>
            <td class="border p-2"><?php echo htmlspecialchars($row['date']); ?></td>
            <td class="border p-2 align-top"><?php echo nl2br(htmlspecialchars($row['reason'])); ?></td>
            <td class="border p-2 capitalize"><?php echo htmlspecialchars($row['status']); ?></td>
            <td class="border p-2">
              <form method="post" class="flex gap-2">
                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                <button name="action" value="approve" class="bg-green-600 text-white px-3 py-1 rounded" <?php echo $row['status']!=='pending'?'disabled':''; ?>>Approve</button>
                <button name="action" value="reject" class="bg-red-600 text-white px-3 py-1 rounded" <?php echo $row['status']!=='pending'?'disabled':''; ?>>Reject</button>
              </form>
            </td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
    <?php endif; ?>
  </div>
</body></html>


