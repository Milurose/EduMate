<?php
include 'db.php';
session_start();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $role = $_POST['role'];

    $stmt = $conn->prepare("SELECT id, name, password FROM users WHERE email = ? AND role = ?");
    $stmt->bind_param("ss", $email, $role);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {
        $stmt->bind_result($id, $name, $hashed_password);
        $stmt->fetch();

        if (password_verify($password, $hashed_password)) {
            $_SESSION['user_id'] = $id;
            $_SESSION['user_name'] = $name;
            $_SESSION['user_role'] = $role;
            header("Location: dashboard.php");
            exit();
        } else {
            $error = 'Incorrect password.';
        }
    } else {
        $error = 'No account found with that email and role.';
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login - EduMate</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(to right, #ff7200, #ffb366);
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      font-family: 'Segoe UI', sans-serif;
    }
    .form-box {
      background: #fff;
      padding: 2.5rem;
      border-radius: 12px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.1);
      width: 350px;
    }
    h2 {
      text-align: center;
      color: #ff7200;
      margin-bottom: 1.5rem;
    }
    .form-select, .form-control, button {
      margin-bottom: 1rem;
    }
    button {
      background: #ff7200;
      border: none;
    }
    button:hover {
      background: #e55b00;
    }
    .register-link {
      text-align: center;
      margin-top: 1rem;
      font-size: 0.9rem;
    }
  </style>
</head>
<body>

<div class="form-box">
  <h2>Login</h2>

  <?php if ($error): ?>
    <div class="alert alert-danger"><?php echo $error; ?></div>
  <?php endif; ?>

  <form method="POST" action="login.php">
    <select name="role" class="form-select" required>
      <option value="">Select Role</option>
      <option value="admin">Admin</option>
      <option value="faculty">Faculty</option>
      <option value="student">Student</option>
    </select>

    <input type="email" name="email" class="form-control" placeholder="Email Address" required>
    <div class="position-relative">
    <input type="password" name="password" id="password" class="form-control" placeholder="Password" required>
    <button type="button" class="btn btn-outline-secondary btn-sm position-absolute end-0 top-0 mt-1 me-1 border-0" onclick="togglePassword('password', this)">
    <i class="bi bi-eye-slash"></i>
    </button>
   </div>

    <button type="submit" class="btn btn-primary w-100">Login</button>
  </form>

  <div class="register-link">
    Don't have an account? <a href="register.php">Register here</a>
  </div>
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
