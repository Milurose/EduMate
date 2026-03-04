<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>EduMate</title>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap + FontAwesome -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    body, html {
      margin: 0;
      padding: 0;
      font-family: 'Segoe UI', sans-serif;
    }

    .main {
      background: linear-gradient(to top, rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('1.PNG') center center/cover no-repeat;
      min-height: 100vh;
      color: white;
    }

    .navbar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 1rem 2rem;
      flex-wrap: wrap;
    }

    .logo {
      font-size: 2rem;
      font-weight: 700;
      background: linear-gradient(to right, #ff7200, #ffb366);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }

    .menu ul {
      list-style: none;
      display: flex;
      gap: 1.5rem;
      padding-left: 0;
      margin-bottom: 0;
    }

    .menu a {
      color: white;
      text-decoration: none;
      font-weight: 500;
      transition: color 0.3s;
    }

    .menu a:hover {
      color: #ffb366;
    }

    .search form {
      display: flex;
      gap: 0.5rem;
    }

    .search .form-control {
      border-radius: 30px;
    }

    .content {
      text-align: center;
      padding-top: 10vh;
    }

    .content h1 {
      font-size: 3rem;
      font-weight: bold;
    }

    .content span {
      background: linear-gradient(to right, #ff7200, #ffb366);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }

    .content .par {
      font-size: 1.2rem;
      margin-bottom: 2rem;
    }

    .cn {
      background: #ff7200;
      padding: 10px 25px;
      border-radius: 30px;
      border: none;
      font-weight: bold;
      transition: all 0.3s;
    }

    .cn:hover {
      background: #ff8c1a;
      box-shadow: 0 0 10px #ff7200b4;
    }

    .cn a {
      color: white;
      text-decoration: none;
    }

    .form {
      background: white;
      padding: 2rem;
      border-radius: 10px;
      margin: 2rem auto;
      width: 300px;
      color: black;
    }

    .form input {
      width: 100%;
      margin-bottom: 1rem;
    }

    .form button {
      width: 100%;
      background: #ff7200;
      border: none;
      color: white;
      font-weight: 600;
      border-radius: 25px;
      transition: background 0.3s;
    }

    .form button:hover {
      background: #ff8c1a;
    }

    .register-link {
      margin-top: 1rem;
      text-align: center;
    }

    @media (max-width: 768px) {
      .navbar {
        flex-direction: column;
        align-items: flex-start;
        gap: 1rem;
      }

      .menu ul {
        flex-direction: column;
        gap: 0.75rem;
      }

      .search {
        width: 100%;
      }
    }
  </style>
</head>
<body>
  <div class="main">
    <div class="navbar">
      <div class="logo">EduMate</div>
      <div class="menu">
        <ul>
          <li><a href="index.php">HOME</a></li>
          <li><a href="about.php">ABOUT</a></li>
          <li><a href="dashboard.php">DASHBOARD</a></li>
          <li><a href="profile.php">PROFILE</a></li>
          <li><a href="contact.php">CONTACT</a></li>
        </ul>
      </div>
      <div class="search">
        <form action="search_results.php" method="get" class="d-flex">
          <input class="form-control form-control-sm" type="search" name="query" placeholder="Search posts/users..." required>
          <button class="btn btn-outline-light btn-sm" type="submit"><i class="fas fa-search"></i></button>
        </form>
      </div>
    </div>

    <div class="content">
      <h1>Your Intelligent Partner For <br><span>Academic Collaboration</span></h1>
      <p class="par">A platform where students share project ideas, ask questions, and find teammates.</p>
      <button class="cn"><a href="dashboard.php">GET STARTED</a></button>

      <?php if (!isset($_SESSION['user_id'])): ?>
      <?php endif; ?>
    </div>
  </div>
</body>
</html>
