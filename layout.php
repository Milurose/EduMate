<?php
include 'db.php';

function renderHeader($pageTitle = "EduMate") {
  global $conn;
  $notifCount = 0;
  $showFacultyHelp = false;
  $showFacultyResponses = false;

  if (isset($_SESSION['user_id'])) {
    $userId = $_SESSION['user_id'];
    
    // Notification count
    $stmt = $conn->prepare("SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 0");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $stmt->bind_result($notifCount);
    $stmt->fetch();
    $stmt->close();
    
    // Check user role to determine which button to show
    $role_stmt = $conn->prepare("SELECT role, is_admin FROM users WHERE id = ?");
    $role_stmt->bind_param("i", $userId);
    $role_stmt->execute();
    $role_stmt->bind_result($role, $is_admin);
    $role_stmt->fetch();
    $role_stmt->close();
    
    if ($role === 'student' && !$is_admin) {
        $showFacultyHelp = true;
    }
    if ($role === 'faculty' && !$is_admin) {
        $showFacultyResponses = true;
    }
  }

  echo <<<HTML
  <!DOCTYPE html>
  <html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>{$pageTitle} - EduMate</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
      body {
        margin: 0;
        font-family: 'Inter', sans-serif;
        background: #f5f7fa;
        color: #333;
      }
      header {
        background: linear-gradient(to right, #ff7200, #ffb366);
        padding: 1rem 2rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        color: white;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        flex-wrap: wrap;
      }
      header h1 { margin: 0; font-size: 1.8rem; }
      nav {
        display: flex;
        gap: 1rem;
        align-items: center;
        flex-wrap: wrap;
        position: relative;
      }
      nav a {
        color: white;
        text-decoration: none;
        font-weight: 500;
        position: relative;
      }
      nav a:hover { text-decoration: underline; }
      .notif-badge {
        position: absolute;
        top: -6px;
        right: -10px;
        background: red;
        color: white;
        border-radius: 50%;
        padding: 2px 6px;
        font-size: 0.7rem;
      }
      .search-form {
        display: flex;
        align-items: center;
        background-color: rgba(255, 255, 255, 0.2);
        border-radius: 25px;
        padding: 4px 12px;
        margin-left: 1rem;
        position: relative;
        min-width: 180px;
      }
      .search-form input {
        border: none;
        background: transparent;
        color: white;
        padding: 6px 10px;
        outline: none;
        font-size: 0.9rem;
        width: 160px;
      }
      .search-form button {
        background: none;
        border: none;
        color: white;
        cursor: pointer;
        font-size: 1rem;
      }
      /* Suggestions dropdown */
      .suggestions-list {
        position: absolute;
        top: 38px;
        left: 0;
        width: 100%;
        background: white;
        border-radius: 5px;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        display: none;
        z-index: 1000;
        max-height: 220px;
        overflow-y: auto;
      }
      .suggestions-list li {
        list-style: none;
        padding: 8px 12px;
        cursor: pointer;
        color: #333;
      }
      .suggestions-list li:hover,
      .suggestions-list li.active-suggestion {
        background: #f2f2f2;
      }
      main {
        max-width: 1100px;
        margin: 2rem auto;
        padding: 1.5rem;
        background: white;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
      }
      footer {
        text-align: center;
        padding: 1rem;
        color: #666;
        font-size: 0.9rem;
        margin-top: 3rem;
      }
      @media (max-width: 768px) {
        header { flex-direction: column; align-items: flex-start; }
        nav { width: 100%; justify-content: space-between; margin-top: 1rem; }
        .search-form input { width: 120px; }
      }
    </style>
  </head>
  <body>
    <header>
      <h1>EduMate</h1>
      <nav>
        <a href="index.php"><i class="fas fa-home"></i> Home</a>
        <a href="about.php"><i class="fas fa-info-circle"></i> About</a>
        <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
        <a href="profile.php"><i class="fas fa-user"></i> Profile</a>
        <a href="contact.php"><i class="fas fa-envelope"></i> Contact</a>
HTML;

  if ($showFacultyHelp) {
    echo '<a href="faculty_help.php"><i class="fas fa-hands-helping"></i> Faculty Help</a>';
  }
  if ($showFacultyResponses) {
    echo '<a href="faculty_help.php"><i class="fas fa-chalkboard-teacher"></i> Faculty Responses</a>';
  }

  echo <<<HTML
        <a href="notifications.php" class="position-relative">
          <i class="fas fa-bell"></i> Notifications
HTML;
  if ($notifCount > 0) {
    echo "<span class='notif-badge'>$notifCount</span>";
  }
  echo <<<HTML
        </a>

        <!-- Search Form with Dropdown -->
        <form class="search-form" action="search_results.php" method="get" autocomplete="off">
          <input id="main-search-input" type="text" name="query" placeholder="Search users/posts..." required>
          <button type="submit"><i class="fas fa-search"></i></button>
          <ul class="suggestions-list" id="search-suggestions" role="listbox" aria-label="Search suggestions">
            <li role="option">Project Idea</li>
            <li role="option">Academic Doubt</li>
            <li role="option">Team Request</li>
            <li role="option">Project Submission</li>
          </ul>
        </form>
      </nav>
    </header>
    <main>
    <script>
    // Robust suggestion UI: prevents blur/click race, supports keyboard nav and filtering.
    document.addEventListener('DOMContentLoaded', function() {
      const searchForm = document.querySelector('.search-form');
      if (!searchForm) return;
      const searchInput = searchForm.querySelector('input[name="query"]');
      const suggestionBox = document.getElementById('search-suggestions');
      const suggestionItems = Array.from(suggestionBox.querySelectorAll('li'));

      // Show suggestions box
      function showSuggestions() {
        suggestionBox.style.display = 'block';
      }
      function hideSuggestions() {
        suggestionBox.style.display = 'none';
        activeIndex = -1;
        updateActive();
      }

      // pointerdown prevents the blur event from hiding the box before our handler runs
      suggestionItems.forEach((li, idx) => {
        li.addEventListener('pointerdown', function(e) {
          e.preventDefault(); // stop focusing out race
          searchInput.value = li.textContent.trim();
          hideSuggestions();
          // If you want auto-submit after click, uncomment next line:
          // searchForm.submit();
        });
      });

      // show when input focused
      searchInput.addEventListener('focus', () => {
        filterSuggestions(searchInput.value);
        showSuggestions();
      });

      // filter as user types (optional)
      searchInput.addEventListener('input', () => {
        filterSuggestions(searchInput.value);
        showSuggestions();
      });

      // hide suggestions when clicking outside
      document.addEventListener('click', function(e) {
        if (!searchForm.contains(e.target)) {
          hideSuggestions();
        }
      });

      // keyboard navigation
      let activeIndex = -1;
      searchInput.addEventListener('keydown', function(e) {
        const visibleItems = suggestionItems.filter(li => li.offsetParent !== null); // visible
        if (e.key === 'ArrowDown') {
          e.preventDefault();
          activeIndex = Math.min(activeIndex + 1, visibleItems.length - 1);
          updateActive(visibleItems);
        } else if (e.key === 'ArrowUp') {
          e.preventDefault();
          activeIndex = Math.max(activeIndex - 1, 0);
          updateActive(visibleItems);
        } else if (e.key === 'Enter') {
          if (activeIndex >= 0) {
            e.preventDefault();
            const picked = visibleItems[activeIndex];
            if (picked) {
              searchInput.value = picked.textContent.trim();
              hideSuggestions();
              // optionally auto-submit here:
              // searchForm.submit();
            }
          }
        } else if (e.key === 'Escape') {
          hideSuggestions();
        } else {
          // reset selection on other keys
          activeIndex = -1;
          updateActive();
        }
      });

      function updateActive(visibleItems = null) {
        visibleItems = visibleItems || suggestionItems;
        visibleItems.forEach((li, i) => {
          if (i === activeIndex) {
            li.classList.add('active-suggestion');
            li.setAttribute('aria-selected', 'true');
          } else {
            li.classList.remove('active-suggestion');
            li.setAttribute('aria-selected', 'false');
          }
        });
      }

      // simple filter of suggestions (case-insensitive)
      function filterSuggestions(text) {
        const q = (text || '').trim().toLowerCase();
        suggestionItems.forEach(li => {
          if (q === '' || li.textContent.toLowerCase().includes(q)) {
            li.style.display = '';
          } else {
            li.style.display = 'none';
          }
        });
        activeIndex = -1;
        updateActive();
      }
    });
    </script>
  HTML;
}

function renderFooter() {
  echo <<<HTML
    </main>
    <footer>
      &copy; 2025 EduMate. Your intelligent partner in academic collaboration.
    </footer>
  </body>
  </html>
  HTML;
}
?>

