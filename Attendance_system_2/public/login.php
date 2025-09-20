
<?php
require_once __DIR__.'/../models/User.php';
require_once __DIR__.'/../helpers/functions.php';

$userModel = new User();
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $user = $userModel->findByEmail($email);
    if($user && password_verify($password, $user['password'])){
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        header('Location: dashboard.php');
        exit;
    } else {
        flash('error', 'Invalid credentials');
    }
}
$error = flash('error');
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <script src="https://cdn.tailwindcss.com"></script>
  <title>Login - Attendance</title>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
  <div class="bg-white p-8 rounded shadow-md w-full max-w-md">
    <h1 class="text-2xl mb-4">Login</h1>
    <?php if(!empty($error)): ?>
      <div class="bg-red-100 text-red-700 p-2 rounded mb-3"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    <form method="post" class="space-y-3">
      <div>
        <label class="block mb-1">Email</label>
        <input name="email" type="email" required class="w-full p-2 border rounded">
      </div>
      <div>
        <label class="block mb-1">Password</label>
        <input type="password" name="password" required class="w-full p-2 border rounded">
      </div>
      <button class="w-full bg-blue-600 text-white p-2 rounded">Login</button>
    </form>
    <div class="mt-4 text-sm text-gray-600">
      Don't have an account? <a href="register.php" class="text-blue-600">Register here</a>.
    </div>
  </div>
</body>
</html>
