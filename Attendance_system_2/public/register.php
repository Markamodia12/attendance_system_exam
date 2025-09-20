<?php
require_once __DIR__.'/../models/User.php';
require_once __DIR__.'/../models/Course.php';
require_once __DIR__.'/../helpers/functions.php';

$courseModel = new Course();
$userModel = new User();
$courses = $courseModel->all();

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'student';
    $course_id = !empty($_POST['course_id']) ? (int)$_POST['course_id'] : null;
    $year_level = !empty($_POST['year_level']) ? (int)$_POST['year_level'] : null;

    if(empty($name) || empty($email) || empty($password)){
        flash('error', 'Please fill required fields');
        header('Location: register.php');
        exit;
    }

    $ok = $userModel->create($name,$email,$password,$role,$course_id,$year_level);
    if($ok){
        flash('success','Registration successful. You may login.');
        header('Location: login.php');
        exit;
    } else {
        flash('error','Registration failed. Email might already exist.');
        header('Location: register.php');
        exit;
    }
}
$error = flash('error');
$success = flash('success');
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <script src="https://cdn.tailwindcss.com"></script>
  <title>Register - Attendance</title>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
  <div class="bg-white p-8 rounded shadow-md w-full max-w-lg">
    <h1 class="text-2xl mb-4">Register</h1>
    <?php if(!empty($error)): ?>
      <div class="bg-red-100 text-red-700 p-2 rounded mb-3"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    <?php if(!empty($success)): ?>
      <div class="bg-green-100 text-green-700 p-2 rounded mb-3"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>

    <form method="post" class="space-y-3">
      <div>
        <label class="block mb-1">Full Name</label>
        <input name="name" required class="w-full p-2 border rounded">
      </div>
      <div>
        <label class="block mb-1">Email</label>
        <input type="email" name="email" required class="w-full p-2 border rounded">
      </div>
      <div>
        <label class="block mb-1">Password</label>
        <input type="password" name="password" required class="w-full p-2 border rounded">
      </div>
      <div>
        <label class="block mb-1">Role</label>
        <select name="role" id="roleSelect" class="w-full p-2 border rounded">
          <option value="student">Student</option>
          <option value="admin">Admin</option>
        </select>
      </div>

      <div id="studentFields">
        <div>
          <label class="block mb-1">Course/Program</label>
          <select name="course_id" class="w-full p-2 border rounded">
            <option value="">Select course</option>
            <?php foreach($courses as $c): ?>
              <option value="<?php echo $c['id']; ?>"><?php echo htmlspecialchars($c['program_name']); ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div>
          <label class="block mb-1">Year Level</label>
          <select name="year_level" class="w-full p-2 border rounded">
            <option value="">Select year</option>
            <option>1</option>
            <option>2</option>
            <option>3</option>
            <option>4</option>
          </select>
        </div>
      </div>

      <button class="w-full bg-green-600 text-white p-2 rounded">Register</button>
    </form>
    <div class="mt-4 text-sm text-gray-600">
      Already have an account? <a href="login.php" class="text-blue-600">Login here</a>.
    </div>
  </div>

  <script>
    const roleSelect = document.getElementById('roleSelect');
    const studentFields = document.getElementById('studentFields');
    function toggle(){
      if(roleSelect.value === 'student') studentFields.style.display = 'block';
      else studentFields.style.display = 'none';
    }
    roleSelect.addEventListener('change', toggle);
    toggle();
  </script>
</body>
</html>