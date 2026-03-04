<?php
include 'db.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];  // Capture the confirm password value
    $role = 'student';

    // Check if password and confirm password match
    if ($password !== $confirm_password) {
        $error = 'Passwords do not match!';  // Set the error message if passwords don't match
    } else {
        // Hash the password if they match
        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        // Prepare the SQL statement to insert the user
        $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $email, $password_hash, $role);

        // Execute the statement and handle success or failure
        if ($stmt->execute()) {
            $success = 'Registration successful!';
        } else {
            $error = 'Error: This email may already be registered.';  // Error message if something goes wrong
        }

        $stmt->close();
    }

    $conn->close();
}
?>


<!DOCTYPE html>
<html>
<head>
  <title>Register - EduMate</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body { background: #ffe0cc; display: flex; justify-content: center; align-items: center; height: 100vh; }
    .form-box { background: #fff; padding: 2rem; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); width: 350px; }
    h2 { color: #ff7200; text-align: center; margin-bottom: 1.5rem; }
  </style>
</head>
<body>
  <div class="form-box">
    <h2>Register</h2>
    <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert alert-success"><?= $success ?></div><script>setTimeout(() => window.location='login.php', 2000);</script><?php endif; ?>
    <form method="POST">
      <input type="text" name="name" class="form-control" placeholder="Full Name" required>
      <input type="email" name="email" class="form-control mt-2" placeholder="Email Address" required>
      <!-- Password Field with Eye Icon -->
    <div class="position-relative mt-2">
    <input type="password" name="password" id="password" class="form-control" placeholder="Password" required>
    <button type="button" class="btn btn-outline-secondary btn-sm position-absolute end-0 top-0 mt-1 me-1 border-0" onclick="togglePassword('password', this)">
    <i class="bi bi-eye-slash"></i>
    </button>
    </div>

    <!-- Confirm Password Field with Eye Icon -->
  <div class="position-relative mt-2">
  <input type="password" name="confirm_password" id="confirm_password" class="form-control" placeholder="Confirm Password" required>
  <button type="button" class="btn btn-outline-secondary btn-sm position-absolute end-0 top-0 mt-1 me-1 border-0" onclick="togglePassword('confirm_password', this)">
    <i class="bi bi-eye-slash"></i>
  </button>
  </div>

      <button class="btn btn-warning w-100 mt-3">Register</button>
    </form>
    <div class="text-center mt-3">Already have an account? <a href="login.php">Login here</a></div>
  </div>

<script>
  function togglePassword(fieldId, btn) {
    const input = document.getElementById(fieldId);
    const icon = btn.querySelector('i');
    if (input.type === 'password') {
      input.type = 'text';
      icon.classList.remove('bi-eye-slash');
      icon.classList.add('bi-eye');
    } else {
      input.type = 'password';
      icon.classList.remove('bi-eye');
      icon.classList.add('bi-eye-slash');
    }
  }
</script>

</body>
</html>
