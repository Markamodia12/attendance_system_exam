<?php
require_once __DIR__.'/../../helpers/functions.php';
require_once __DIR__.'/../../models/User.php';
require_once __DIR__.'/../../models/Course.php';
require_once __DIR__.'/../../models/ExcuseLetter.php';
requireLogin();

$userModel = new User();
$courseModel = new Course();
$excuseModel = new ExcuseLetter();
$user = $userModel->findById($_SESSION['user_id']);

$courses = [];
if($user['course_id']){
    $courses[] = ['id'=>$user['course_id'],'program_name'=>$user['program_name']];
}

if($_SERVER['REQUEST_METHOD']==='POST'){
    $date = $_POST['date'] ?? '';
    $reason = trim($_POST['reason'] ?? '');
    $course_id = (int)($_POST['course_id'] ?? 0);
    if($date && $reason && $course_id){
        if($excuseModel->submit($user['id'],$course_id,$date,$reason)){
            flash('success','Excuse letter submitted.');
            header('Location: excuse_letters.php');
            exit;
        } else {
            flash('error','Failed to submit.');
        }
    } else {
        flash('error','Please fill all fields.');
    }
}

$list = $excuseModel->forStudent($user['id']);
$error = flash('error');
$success = flash('success');
?>
<!doctype html>
<html><head>
<script src="https://cdn.tailwindcss.com"></script>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Excuse Letters</title>
</head><body class="bg-gray-50 p-6">
  <div class="max-w-3xl mx-auto bg-white p-4 rounded shadow">
    <div class="flex justify-between items-center mb-4">
      <h1 class="text-xl">Excuse Letters</h1>
      <a href="dashboard.php" class="text-blue-600">← Back</a>
    </div>
    <?php if($error): ?><div class="bg-red-100 text-red-700 p-2 rounded mb-3"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
    <?php if($success): ?><div class="bg-green-100 text-green-700 p-2 rounded mb-3"><?php echo htmlspecialchars($success); ?></div><?php endif; ?>

    <form method="post" class="space-y-3 mb-6">
      <div>
        <label class="block">Course/Program</label>
        <select name="course_id" class="w-full p-2 border rounded" required>
          <?php foreach($courses as $c): ?>
            <option value="<?php echo $c['id']; ?>"><?php echo htmlspecialchars($c['program_name']); ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div>
        <label class="block">Date</label>
        <input type="date" name="date" class="w-full p-2 border rounded" required>
      </div>
      <div>
        <label class="block">Reason</label>
        <textarea name="reason" rows="3" class="w-full p-2 border rounded" required placeholder="Explain your absence or tardiness..."></textarea>
      </div>
      <button class="bg-blue-600 text-white px-4 py-2 rounded">Submit</button>
    </form>

    <h2 class="font-semibold mb-2">My Submissions</h2>
    <table class="w-full border-collapse">
      <thead><tr><th class="border p-2">Submitted</th><th class="border p-2">Date</th><th class="border p-2">Program</th><th class="border p-2">Reason</th><th class="border p-2">Status</th></tr></thead>
      <tbody>
        <?php if(empty($list)): ?>
          <tr><td class="p-2" colspan="5">No excuse letters yet.</td></tr>
        <?php else: foreach($list as $row): ?>
          <tr>
            <td class="border p-2"><?php echo htmlspecialchars($row['created_at']); ?></td>
            <td class="border p-2"><?php echo htmlspecialchars($row['date']); ?></td>
            <td class="border p-2"><?php echo htmlspecialchars($row['program_name']); ?></td>
            <td class="border p-2 align-top"><?php echo nl2br(htmlspecialchars($row['reason'])); ?></td>
            <td class="border p-2 capitalize"><?php echo htmlspecialchars($row['status']); ?></td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</body></html>


