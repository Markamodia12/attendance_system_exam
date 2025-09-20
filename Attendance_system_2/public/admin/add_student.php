<?php
require_once __DIR__ . '/../../helpers/functions.php';
require_once __DIR__ . '/../../models/User.php';
require_once __DIR__ . '/../../models/Course.php';

requireAdmin();

$userModel = new User();
$courseModel = new Course();
$courses = $courseModel->all();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $course_id = !empty($_POST['course_id']) ? (int)$_POST['course_id'] : null;
    $year_level = !empty($_POST['year_level']) ? (int)$_POST['year_level'] : null;

    if ($name && $email && $password) {
        // Try to create user
        if ($userModel->create($name, $email, $password, 'student', $course_id, $year_level)) {
            flash('success', 'Student added successfully!');
            header('Location: dashboard.php');
            exit;
        } else {
            flash('error', 'Email already exists. Please use a different email.');
        }
    } else {
        flash('error', 'All fields are required.');
    }
}
?>
<!doctype html>
<html>
<head>
<script src="https://cdn.tailwindcss.com"></script>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Add Student</title>
</head>
<body class="bg-gray-100 p-6">
  <div class="max-w-md mx-auto bg-white p-4 rounded shadow">
    <h1 class="text-xl mb-3">Add Student</h1>

    <?php if ($msg = flash('error')): ?>
      <div class="bg-red-100 text-red-700 p-2 mb-3 rounded"><?php echo $msg; ?></div>
    <?php endif; ?>

    <?php if ($msg = flash('success')): ?>
      <div class="bg-green-100 text-green-700 p-2 mb-3 rounded"><?php echo $msg; ?></div>
    <?php endif; ?>

    <form method="post" class="space-y-2">
      <input name="name" placeholder="Full name" class="w-full p-2 border rounded" required>
      <input name="email" placeholder="Email" class="w-full p-2 border rounded" type="email" required>
      <input name="password" placeholder="Password" class="w-full p-2 border rounded" type="password" required>
      <select name="course_id" class="w-full p-2 border rounded" required>
        <option value="">Select course</option>
        <?php foreach ($courses as $c): ?>
          <option value="<?php echo $c['id']; ?>"><?php echo htmlspecialchars($c['program_name']); ?></option>
        <?php endforeach; ?>
      </select>
      <select name="year_level" class="w-full p-2 border rounded" required>
        <option value="">Select year</option>
        <option>1</option><option>2</option><option>3</option><option>4</option>
      </select>
      <button class="bg-green-600 text-white p-2 rounded w-full">Create</button>
    </form>
    <a href="dashboard.php" class="text-blue-600 mt-3 block">← Back</a>
  </div>
</body>
</html>
