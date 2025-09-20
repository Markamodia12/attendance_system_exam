<?php
require_once __DIR__.'/../../helpers/functions.php';
require_once __DIR__.'/../../models/Course.php';
require_once __DIR__.'/../../models/Attendance.php';
require_once __DIR__.'/../../models/User.php';
requireAdmin();
$courseModel = new Course();
$attModel = new Attendance();
$userModel = new User();
$courses = $courseModel->all();
$students = $userModel->allStudents();
?>
<!doctype html>
<html>
<head>
  <script src="https://cdn.tailwindcss.com"></script>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Admin Dashboard</title>
</head>
<body class="bg-gray-50 p-6">
  <div class="max-w-6xl mx-auto">

    <div class="flex justify-between items-center mb-6">
      <h1 class="text-2xl font-bold">Admin Dashboard</h1>
      <div class="flex gap-2">
        <a href="../logout.php" class="px-3 py-1 bg-red-500 text-white rounded">Logout</a>
        <a href="add_student.php" class="px-3 py-1 bg-blue-600 text-white rounded">Add Student</a>
        <a href="view_attendance.php" class="px-3 py-1 bg-blue-600 text-white rounded">View Attendance</a>
        <a href="excuse_letters.php" class="px-3 py-1 bg-indigo-600 text-white rounded">Excuse Letters</a>
      </div>
    </div>

    <div class="grid grid-cols-3 gap-4">

      <div class="col-span-1 bg-white p-4 rounded shadow">
        <h2 class="font-semibold mb-2">Add Course</h2>
        <form method="post" action="add_course.php" class="space-y-2">
          <input name="program_name" placeholder="Program name" required class="w-full p-2 border rounded">
          <input name="program_code" placeholder="Code" required class="w-full p-2 border rounded">
          <button class="w-full bg-blue-600 text-white p-2 rounded">Add</button>
        </form>
      </div>

      <div class="col-span-2 bg-white p-4 rounded shadow">
        <h2 class="font-semibold mb-2">List of Courses</h2>
        <table class="w-full border-collapse">
          <thead>
            <tr class="bg-gray-100">
              <th class="border p-2 text-left">Program Name</th>
              <th class="border p-2 text-left">Program Code</th>
              <th class="border p-2 text-center">Action</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($courses)): ?>
              <tr><td colspan="3" class="p-2 text-center">No courses added yet.</td></tr>
            <?php else: ?>
              <?php foreach ($courses as $course): ?>
                <tr>
                  <td class="border p-2"><?php echo htmlspecialchars($course['program_name']); ?></td>
                  <td class="border p-2"><?php echo htmlspecialchars($course['program_code']); ?></td>
                  <td class="border p-2 text-center">
                    <a href="edit_course.php?id=<?php echo $course['id']; ?>" 
                       class="px-2 py-1 bg-green-600 text-white rounded">Edit</a>
                    <a href="delete_course.php?id=<?php echo $course['id']; ?>" 
                       onclick="return confirm('Are you sure you want to delete this course?')" 
                       class="px-2 py-1 bg-red-600 text-white rounded">Delete</a>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</body>
</html>