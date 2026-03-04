<?php
session_start();
include 'db.php';
include 'layout.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$userId = $_SESSION['user_id'];
// Check if user is faculty (not admin)
$is_faculty = false;
$role = 'student';
$user_check = $conn->prepare("SELECT role FROM users WHERE id = ?");
$user_check->bind_param("i", $userId);
$user_check->execute();
$user_check->bind_result($role);
$user_check->fetch();
$user_check->close();

// Only faculty role (not admin)
$is_faculty = ($role === 'faculty');

// Handle new question submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['new_question'])) {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    
    $stmt = $conn->prepare("INSERT INTO faculty_help (user_id, title, content) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $userId, $title, $content);
    $stmt->execute();
    $stmt->close();
    
    header("Location: faculty_help.php?submitted=1");
    exit();
}

// Handle answer submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['answer_question'])) {
    $questionId = intval($_POST['question_id']);
    $answer = trim($_POST['answer']);
    
    // Check if faculty_answers table exists, if not create it
    $tableCheck = $conn->query("SHOW TABLES LIKE 'faculty_answers'");
    if ($tableCheck->num_rows == 0) {
        // Create the faculty_answers table
        $createTable = $conn->query("
            CREATE TABLE faculty_answers (
                id INT AUTO_INCREMENT PRIMARY KEY,
                question_id INT NOT NULL,
                faculty_id INT NOT NULL,
                answer TEXT NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (question_id) REFERENCES faculty_help(id) ON DELETE CASCADE,
                FOREIGN KEY (faculty_id) REFERENCES users(id) ON DELETE CASCADE
            )
        ");
    }
    
    // Insert new answer into faculty_answers table
    $stmt = $conn->prepare("INSERT INTO faculty_answers (question_id, faculty_id, answer) VALUES (?, ?, ?)");
    $stmt->bind_param("iis", $questionId, $userId, $answer);
    
    if ($stmt->execute()) {
        // For the FIRST answer only, also update the original answer field for backward compatibility
        $checkAnswers = $conn->prepare("SELECT COUNT(*) FROM faculty_answers WHERE question_id = ?");
        $checkAnswers->bind_param("i", $questionId);
        $checkAnswers->execute();
        $checkAnswers->bind_result($answerCount);
        $checkAnswers->fetch();
        $checkAnswers->close();
        
        // Only update original fields if this is the first answer
        if ($answerCount == 1) {
            $updateStmt = $conn->prepare("UPDATE faculty_help SET answer = ?, answered_by = ?, answered_at = NOW() WHERE id = ?");
            $updateStmt->bind_param("sii", $answer, $userId, $questionId);
            $updateStmt->execute();
            $updateStmt->close();
        }
    }
    
    $stmt->close();
    
    header("Location: faculty_help.php?answered=1");
    exit();
}

// Fetch questions based on user role
if ($is_faculty) {
    // Faculty can see all questions
    $questionsQuery = $conn->prepare("
        SELECT fh.*, u.name as asker_name
        FROM faculty_help fh
        JOIN users u ON fh.user_id = u.id
        ORDER BY fh.created_at DESC
    ");
    $questionsQuery->execute();
} else {
    // Students only see their own questions
    $questionsQuery = $conn->prepare("
        SELECT fh.*, u.name as asker_name
        FROM faculty_help fh
        JOIN users u ON fh.user_id = u.id
        WHERE fh.user_id = ?
        ORDER BY fh.created_at DESC
    ");
    $questionsQuery->bind_param("i", $userId);
    $questionsQuery->execute();
}

$questions = $questionsQuery->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty Help</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .question-card {
            border-left: 4px solid #0d6efd;
            transition: transform 0.2s;
            margin-bottom: 20px;
        }
        .question-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .answered-card {
            border-left: 4px solid #198754;
        }
        .answer-section {
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            margin-top: 15px;
            border-left: 3px solid #198754;
        }
        .help-btn {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 100;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }
        .user-role-badge {
            font-size: 0.7em;
            margin-left: 8px;
        }
        .action-buttons {
            margin-top: 15px;
        }
        .faculty-answer {
            background: #e8f5e8;
            border-radius: 8px;
            padding: 12px;
            margin-bottom: 10px;
            border-left: 3px solid #28a745;
        }
        .answers-count {
            font-size: 0.9rem;
            color: #198754;
            font-weight: bold;
        }
    </style>
</head>
<body>
<?php renderHeader("Faculty Help"); ?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fas fa-hands-helping me-2"></i>Faculty Help</h2>
        <?php if (!$is_faculty): ?>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#newQuestionModal">
                <i class="fas fa-plus me-1"></i> Ask Question
            </button>
        <?php endif; ?>
    </div>

    <?php if (isset($_GET['submitted'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i> Your question has been submitted! Faculty members will respond soon.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['answered'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i> Your answer has been submitted successfully.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-md-10 mx-auto">
            <?php if ($questions->num_rows > 0): ?>
                <?php while ($question = $questions->fetch_assoc()): ?>
                    <?php
                    // Check if faculty_answers table exists and fetch answers
                    $answersCount = 0;
                    $facultyAnswers = [];
                    
                    $tableCheck = $conn->query("SHOW TABLES LIKE 'faculty_answers'");
                    if ($tableCheck->num_rows > 0) {
                        // Fetch from faculty_answers table
                        $answersQuery = $conn->prepare("
                            SELECT fa.*, u.name as faculty_name 
                            FROM faculty_answers fa 
                            JOIN users u ON fa.faculty_id = u.id 
                            WHERE fa.question_id = ? 
                            ORDER BY fa.created_at ASC
                        ");
                        $answersQuery->bind_param("i", $question['id']);
                        $answersQuery->execute();
                        $answersResult = $answersQuery->get_result();
                        $facultyAnswers = $answersResult->fetch_all(MYSQLI_ASSOC);
                        $answersCount = count($facultyAnswers);
                        $answersQuery->close();
                    }
                    
                    // If no answers in new table but there's an original answer, count it
                    if ($answersCount == 0 && !empty($question['answer']) && !empty($question['answered_by'])) {
                        $answersCount = 1;
                    }
                    ?>
                    
                    <div class="card question-card <?= $answersCount > 0 ? 'answered-card' : '' ?>">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <h5 class="card-title"><?= htmlspecialchars($question['title']) ?></h5>
                                <div class="d-flex align-items-center gap-2">
                                    <?php if ($answersCount > 0): ?>
                                        <span class="answers-count">
                                            <i class="fas fa-reply me-1"></i><?= $answersCount ?> answer<?= $answersCount > 1 ? 's' : '' ?>
                                        </span>
                                    <?php endif; ?>
                                    <span class="badge bg-<?= $answersCount > 0 ? 'success' : 'warning' ?>">
                                        <?= $answersCount > 0 ? 'Answered' : 'Pending' ?>
                                    </span>
                                </div>
                            </div>
                            
                            <p class="card-text"><?= nl2br(htmlspecialchars($question['content'])) ?></p>
                            
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <small class="text-muted">
                                    <i class="fas fa-user me-1"></i>Asked by: <?= htmlspecialchars($question['asker_name']) ?> 
                                    <span class="badge bg-secondary user-role-badge">Student</span> | 
                                    <i class="fas fa-clock me-1"></i><?= date("M d, Y h:i A", strtotime($question['created_at'])) ?>
                                </small>
                            </div>

                            <!-- Display All Faculty Answers -->
                            <?php if ($answersCount > 0): ?>
                                <div class="answers-section mt-4">
                                    <h6><i class="fas fa-comments text-success me-1"></i> Faculty Responses (<?= $answersCount ?>):</h6>
                                    
                                    <!-- Show original answer only if there are no answers in the new table -->
                                    <?php if (empty($facultyAnswers) && !empty($question['answer']) && !empty($question['answered_by'])): ?>
                                        <?php
                                        // Fetch faculty name for original answer
                                        $facultyName = 'Faculty';
                                        $facultyNameQuery = $conn->prepare("SELECT name FROM users WHERE id = ?");
                                        $facultyNameQuery->bind_param("i", $question['answered_by']);
                                        $facultyNameQuery->execute();
                                        $facultyNameQuery->bind_result($facultyNameResult);
                                        if ($facultyNameQuery->fetch()) {
                                            $facultyName = $facultyNameResult;
                                        }
                                        $facultyNameQuery->close();
                                        ?>
                                        <div class="faculty-answer">
                                            <p class="mb-2"><?= nl2br(htmlspecialchars($question['answer'])) ?></p>
                                            <small class="text-muted">
                                                <i class="fas fa-chalkboard-teacher me-1"></i>By: <?= htmlspecialchars($facultyName) ?> | 
                                                <i class="fas fa-clock me-1"></i><?= date("M d, Y h:i A", strtotime($question['answered_at'])) ?>
                                            </small>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <!-- Show answers from faculty_answers table -->
                                    <?php foreach ($facultyAnswers as $answer): ?>
                                        <div class="faculty-answer">
                                            <p class="mb-2"><?= nl2br(htmlspecialchars($answer['answer'])) ?></p>
                                            <small class="text-muted">
                                                <i class="fas fa-chalkboard-teacher me-1"></i>By: <?= htmlspecialchars($answer['faculty_name']) ?> | 
                                                <i class="fas fa-clock me-1"></i><?= date("M d, Y h:i A", strtotime($answer['created_at'])) ?>
                                            </small>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>

                            <!-- Answer Form for Faculty -->
                            <?php if ($is_faculty): ?>
                                <div class="action-buttons">
                                    <form method="POST">
                                        <input type="hidden" name="question_id" value="<?= $question['id'] ?>">
                                        <div class="mb-2">
                                            <label for="answer_<?= $question['id'] ?>" class="form-label">
                                                <strong>
                                                    <?= $answersCount > 0 ? 'Add Your Answer' : 'Your Answer' ?>:
                                                </strong>
                                            </label>
                                            <textarea name="answer" id="answer_<?= $question['id'] ?>" class="form-control" rows="3" placeholder="Type your answer here..." required></textarea>
                                        </div>
                                        <button type="submit" name="answer_question" class="btn btn-sm btn-success">
                                            <i class="fas fa-paper-plane me-1"></i> 
                                            Submit Answer
                                        </button>
                                    </form>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="fas fa-question-circle fa-3x text-muted mb-3"></i>
                    <h4>No questions yet</h4>
                    <p class="text-muted">
                        <?= !$is_faculty ? 
                            'Ask your first question using the button above.' : 
                            'No student questions need answering at this time.' 
                        ?>
                    </p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php if (!$is_faculty): ?>
<!-- New Question Modal -->
<div class="modal fade" id="newQuestionModal" tabindex="-1" aria-labelledby="newQuestionModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="newQuestionModalLabel">Ask a Question to Faculty</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="title" class="form-label">Question Title</label>
                        <input type="text" class="form-control" id="title" name="title" required placeholder="What's your question about?">
                    </div>
                    <div class="mb-3">
                        <label for="content" class="form-label">Your Question</label>
                        <textarea class="form-control" id="content" name="content" rows="4" required placeholder="Describe your question in detail..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="new_question" class="btn btn-primary">Submit Question</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Auto-focus on the answer textarea when faculty wants to answer
    document.addEventListener('DOMContentLoaded', function() {
        const answerTextareas = document.querySelectorAll('textarea[name="answer"]');
        if (answerTextareas.length > 0) {
            answerTextareas[0].focus();
        }
    });
</script>
</body>
</html>