<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit;
}

$user_id = $_SESSION['user_id'];
$alert = "";

// Fetch current user role
$stmt = $conn->prepare("SELECT role, faculty_id_card FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($role, $existing_id);
$stmt->fetch();
$stmt->close();

// Only allow users with 'user' role to upload
if ($role !== 'student') {
  echo "<script>alert('Only users can apply as faculty.'); window.location='profile.php';</script>";
  exit;
}

// Handle upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['faculty_id'])) {
    $file = $_FILES['faculty_id'];

    if ($file['error'] === 0) {
        $uploadDir = "uploads/";
        $fileName = uniqid("id_") . "_" . basename($file['name']);
        $targetFile = $uploadDir . $fileName;

        if (move_uploaded_file($file["tmp_name"], $targetFile)) {
            $stmt = $conn->prepare("UPDATE users SET faculty_id_card = ? WHERE id = ?");
            $stmt->bind_param("si", $fileName, $user_id);
            $stmt->execute();
            $stmt->close();

            $alert = "<div class='alert alert-success'>ID card uploaded successfully. Awaiting admin approval.</div>";
            $existing_id = $fileName; // update for display
        } else {
            $alert = "<div class='alert alert-danger'>Upload failed. Try again.</div>";
        }
    } else {
        $alert = "<div class='alert alert-warning'>Invalid file selected.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Upload Faculty ID - EduMate</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: #f8f9fa;
      font-family: 'Segoe UI', sans-serif;
    }
    .upload-container {
      max-width: 450px;
      margin: 4rem auto;
      background: #fff;
      padding: 2rem;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0,0,0,0.05);
    }
    .form-label {
      font-weight: 500;
    }
    .uploaded-preview {
      max-width: 100%;
      border-radius: 6px;
      margin-top: 1rem;
      border: 1px solid #ccc;
    }
  </style>
</head>
<body>

<div class="upload-container">
  <h4 class="mb-3 text-center text-primary">Upload College ID Card</h4>
  <?php echo $alert; ?>

  <form action="upload_faculty_id.php" method="POST" enctype="multipart/form-data">
    <div class="mb-3">
      <label for="faculty_id" class="form-label">Choose an image file</label>
      <input class="form-control" type="file" id="faculty_id" name="faculty_id" accept="image/*" required>
    </div>
    <button type="submit" class="btn btn-primary w-100">Upload</button>
  </form>

  <?php if ($existing_id): ?>
    <div class="mt-4">
      <p class="text-muted mb-1">Previously uploaded:</p>
      <img src="uploads/<?php echo htmlspecialchars($existing_id); ?>" alt="Uploaded ID" class="uploaded-preview">
    </div>
  <?php endif; ?>

  <div class="mt-4 text-center">
    <a href="profile.php" class="btn btn-secondary btn-sm">← Back to Profile</a>
  </div>
</div>

</body>
</html>
