
<?php
require_once __DIR__.'/../../helpers/functions.php';
require_once __DIR__.'/../../models/Attendance.php';
require_once __DIR__.'/../../models/User.php';
requireLogin();
$att = new Attendance();
$userModel = new User();
$user = $userModel->findById($_SESSION['user_id']);
$courses = [];
if($user['course_id']){
    $courses[] = ['id'=>$user['course_id'],'program_name'=>$user['program_name']];
}

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $student_id = $user['id'];
    $course_id = (int)($_POST['course_id'] ?? 0);

    // current Manila time
    $now = new DateTime('now', new DateTimeZone('Asia/Manila'));
    $date = $now->format('Y-m-d');
    $time = $now->format('H:i:s');

    // lateness threshold - customize here
    $threshold = new DateTime($date . ' 08:10:00');
    $status = ($now > $threshold) ? 'Late' : 'On Time';

    $ok = $att->add($student_id,$course_id,$date,$time,$status);
    if($ok){
        flash('success','Attendance marked ('.$status.')');
        header('Location: dashboard.php');
        exit;
    } else {
        flash('error','Failed to mark attendance');
        header('Location: mark_attendance.php');
        exit;
    }
}
$error = flash('error');
$success = flash('success');
?>
<!doctype html>
<html><head>
<script src="https://cdn.tailwindcss.com"></script>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Mark Attendance</title>
</head><body class="bg-gray-100 p-6">
  <div class="max-w-md mx-auto bg-white p-4 rounded shadow">
    <h1 class="text-xl mb-3">Mark Attendance</h1>
    <?php if($error): ?><div class="bg-red-100 text-red-700 p-2 rounded mb-3"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
    <?php if($success): ?><div class="bg-green-100 text-green-700 p-2 rounded mb-3"><?php echo htmlspecialchars($success); ?></div><?php endif; ?>

    <form method="post" class="space-y-2">
      <label class="block">Course</label>
      <select name="course_id" class="w-full p-2 border rounded" required>
        <?php foreach($courses as $c): ?>
          <option value="<?php echo $c['id']; ?>"><?php echo htmlspecialchars($c['program_name']); ?></option>
        <?php endforeach; ?>
      </select>
      <button class="bg-green-600 text-white p-2 rounded">Mark Now</button>
    </form>
    <a href="dashboard.php" class="text-blue-600 mt-3 block">← Back</a>
  </div>
</body></html>
