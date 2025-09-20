<?php
require_once __DIR__ . '/../../helpers/functions.php';
require_once __DIR__ . '/../../models/Course.php';
requireAdmin();

$courseModel = new Course();

if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit;
}

$id = (int)$_GET['id'];
$course = $courseModel->find($id);

if (!$course) {
    die("Course not found!");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['program_name']);
    $code = trim($_POST['program_code']);

    if ($courseModel->update($id, $name, $code)) {
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Failed to update course.";
    }
}
?>
<!doctype html>
<html>
<head>
  <script src="https://cdn.tailwindcss.com"></script>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Edit Course</title>
</head>
<body class="bg-gray-50 p-6">
  <div class="max-w-md mx-auto bg-white p-6 rounded shadow">
    <h1 class="text-xl mb-4">Edit Course</h1>
    <?php if (!empty($error)): ?>
      <p class="text-red-600 mb-2"><?php echo $error; ?></p>
    <?php endif; ?>
    <form method="post" class="space-y-3">
      <div>
        <label class="block font-medium">Program Name</label>
        <input type="text" name="program_name" value="<?php echo htmlspecialchars($course['program_name']); ?>" required class="w-full p-2 border rounded">
      </div>
      <div>
        <label class="block font-medium">Program Code</label>
        <input type="text" name="program_code" value="<?php echo htmlspecialchars($course['program_code']); ?>" required class="w-full p-2 border rounded">
      </div>
      <div class="flex justify-between mt-4">
        <a href="dashboard.php" class="px-3 py-2 bg-gray-500 text-white rounded">Cancel</a>
        <button type="submit" class="px-3 py-2 bg-blue-600 text-white rounded">Update</button>
      </div>
    </form>
  </div>
</body>
</html>