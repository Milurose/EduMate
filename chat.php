<?php
session_start();
include 'db.php';
include 'layout.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['with'])) {
  header("Location: friends_list.php");
  exit;
}

$currentUser = $_SESSION['user_id'];
$chatWith = intval($_GET['with']);

// Fetch friend's name
$stmt = $conn->prepare("SELECT name FROM users WHERE id = ?");
$stmt->bind_param("i", $chatWith);
$stmt->execute();
$stmt->bind_result($friendName);
$stmt->fetch();
$stmt->close();

renderHeader("Chat with $friendName");
?>

<!-- FontAwesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<!-- Styles -->
<style>
  html, body {
    height: 100%;
    margin: 0;
    padding: 0;
    background: linear-gradient(to right, #ff7200, #ffb366);
    font-family: 'Segoe UI', sans-serif;
  }

  .chat-container {
    max-width: 700px;
    margin: 2rem auto;
    background: #fff;
    border-radius: 10px;
    padding: 1.5rem;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
    height: calc(100vh - 4rem);
    display: flex;
    flex-direction: column;
  }

  .chat-header {
    font-weight: bold;
    font-size: 1.2rem;
    margin-bottom: 1rem;
  }

  .chat-box {
    flex-grow: 1;
    overflow-y: auto;
    border: 1px solid #ddd;
    border-radius: 8px;
    padding: 1rem;
    background: #f1f1f1;
  }

  .msg {
    margin-bottom: 0.8rem;
    display: flex;
    flex-direction: column;
    align-items: flex-start;
  }

  .msg.me {
    align-items: flex-end;
  }

  .bubble {
    padding: 10px 14px;
    border-radius: 20px;
    max-width: 70%;
    word-wrap: break-word;
    font-size: 0.95rem;
  }

  .msg.me .bubble {
    background: #cce5ff;
  }

  .msg.them .bubble {
    background: #d4edda;
  }

  .meta {
    font-size: 0.7rem;
    color: #666;
    margin-top: 4px;
  }

  .seen-bubble {
    font-size: 0.7rem;
    background: #28a745;
    color: white;
    padding: 2px 8px;
    border-radius: 10px;
    margin-top: 3px;
    display: inline-block;
  }

  .form-area {
    margin-top: 1rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    border: 1px solid #ccc;
    border-radius: 30px;
    padding: 8px 15px;
    background: #fafafa;
  }

  .form-area textarea {
    flex-grow: 1;
    border: none;
    resize: none;
    background: transparent;
    outline: none;
    font-size: 0.95rem;
    padding: 8px;
  }

  .form-area input[type="file"] {
    display: none;
  }

  .file-label {
    cursor: pointer;
    color: #888;
    font-size: 1.2rem;
    margin-right: 8px;
  }

  .send-btn {
    background: #007bff;
    border: none;
    color: white;
    padding: 8px 16px;
    border-radius: 20px;
    cursor: pointer;
  }

  .send-btn:hover {
    background: #0056b3;
  }

  #filePreview {
    font-size: 0.9rem;
    margin-top: 0.5rem;
    color: #555;
  }

  #filePreview img {
    max-height: 100px;
    border-radius: 6px;
    border: 1px solid #ccc;
    margin-top: 8px;
  }
</style>

<div class="chat-container">
  <div class="chat-header">Chat with <?= htmlspecialchars($friendName) ?></div>

  <div id="chatBox" class="chat-box">
    <!-- messages will load here -->
  </div>

  <form id="chatForm" class="form-area" enctype="multipart/form-data">
    <input type="hidden" name="receiver_id" value="<?= $chatWith ?>">
    <label for="fileInput" class="file-label"><i class="fas fa-paperclip"></i></label>
    <input type="file" name="attachment" id="fileInput">
    <div id="filePreview"></div>
    <textarea name="message" rows="1" placeholder="Type a message..."></textarea>
    <button type="submit" class="send-btn">Send</button>
  </form>
</div>

<script>
function fetchMessages() {
  const withId = <?= $chatWith ?>;
  fetch('fetch_messages.php?with=' + withId)
    .then(res => res.text())
    .then(data => {
      const chatBox = document.getElementById('chatBox');
      chatBox.innerHTML = data;
      chatBox.scrollTop = chatBox.scrollHeight;
    });
}

document.getElementById('chatForm').addEventListener('submit', function (e) {
  e.preventDefault();
  const formData = new FormData(this);

  fetch('send_message.php', {
    method: 'POST',
    body: formData
  }).then(() => {
    this.reset();
    document.getElementById('fileInput').value = "";
    document.getElementById('filePreview').innerHTML = "";
    fetchMessages();
  });
});

// Show preview when file is selected
document.getElementById('fileInput').addEventListener('change', function () {
  const preview = document.getElementById('filePreview');
  const file = this.files[0];

  if (file) {
    const fileName = file.name;
    const fileType = file.type;

    if (fileType.startsWith('image/')) {
      const reader = new FileReader();
      reader.onload = function (e) {
        preview.innerHTML = `
          <img src="${e.target.result}" alt="Preview">
          <p>${fileName}</p>
        `;
      };
      reader.readAsDataURL(file);
    } else {
      preview.innerHTML = `<i class="fas fa-file-alt me-2"></i> ${fileName}`;
    }
  } else {
    preview.innerHTML = '';
  }
});

setInterval(fetchMessages, 2000);
window.onload = fetchMessages;
</script>

<?php renderFooter(); ?>
