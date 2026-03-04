<?php
session_start();
include 'db.php';
include 'layout.php';

if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}

$stmt = $conn->prepare("SELECT is_admin FROM users WHERE id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$stmt->bind_result($is_admin);
$stmt->fetch();
$stmt->close();

if (!$is_admin) {
  echo "<script>alert('Access Denied'); window.location='dashboard.php';</script>";
  exit();
}

renderHeader("Admin Analytics");

// Fetch data
$monthlyData = function($table) use ($conn) {
  $data = [];
  for ($i = 5; $i >= 0; $i--) {
    $month = date('Y-m', strtotime("-$i months"));
    $label = date('M Y', strtotime("-$i months"));
    $stmt = $conn->prepare("SELECT COUNT(*) FROM $table WHERE DATE_FORMAT(created_at, '%Y-%m') = ?");
    $stmt->bind_param("s", $month);
    $stmt->execute();
    $stmt->bind_result($count);
    $stmt->fetch();
    $stmt->close();
    $data['labels'][] = $label;
    $data['counts'][] = $count;
  }
  return $data;
};

$posts = $monthlyData('posts');
$users = $monthlyData('users');
$comments = $monthlyData('comments');
$likes = $monthlyData('likes');
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="container my-5">
  <h4 class="mb-4">📊 Analytics Overview</h4>

  <div class="row g-4">
    <div class="col-md-6">
      <div class="p-3 bg-white rounded shadow-sm">
        <h6>Monthly Posts</h6>
        <canvas id="postsChart"></canvas>
      </div>
    </div>

    <div class="col-md-6">
      <div class="p-3 bg-white rounded shadow-sm">
        <h6>Monthly Users</h6>
        <canvas id="usersChart"></canvas>
      </div>
    </div>

    <div class="col-md-6">
      <div class="p-3 bg-white rounded shadow-sm">
        <h6>Monthly Comments</h6>
        <canvas id="commentsChart"></canvas>
      </div>
    </div>

    <div class="col-md-6">
      <div class="p-3 bg-white rounded shadow-sm">
        <h6>Monthly Likes</h6>
        <canvas id="likesChart"></canvas>
      </div>
    </div>
  </div>
</div>

<script>
  const createChart = (id, label, labels, data, color) => {
    new Chart(document.getElementById(id), {
      type: 'bar',
      data: {
        labels,
        datasets: [{
          label,
          data,
          backgroundColor: color,
          borderRadius: 6
        }]
      },
      options: {
        responsive: true,
        scales: {
          y: {
            beginAtZero: true,
            ticks: { stepSize: 1 }
          }
        }
      }
    });
  };

  createChart('postsChart', 'Posts', <?= json_encode($posts['labels']) ?>, <?= json_encode($posts['counts']) ?>, '#007bff');
  createChart('usersChart', 'Users', <?= json_encode($users['labels']) ?>, <?= json_encode($users['counts']) ?>, '#28a745');
  createChart('commentsChart', 'Comments', <?= json_encode($comments['labels']) ?>, <?= json_encode($comments['counts']) ?>, '#ff6f00');
  createChart('likesChart', 'Likes', <?= json_encode($likes['labels']) ?>, <?= json_encode($likes['counts']) ?>, '#6f42c1');
</script>

<?php renderFooter(); ?>
