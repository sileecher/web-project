<?php
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/db.php';
requireAdmin();

$pdo = getPDO();

// Editing mode
$editingId = isset($_GET['edit']) ? (int)$_GET['edit'] : null;
$editing = null;

if ($editingId) {
    $stmt = $pdo->prepare('SELECT * FROM quiz_questions WHERE id=?');
    $stmt->execute([$editingId]);
    $editing = $stmt->fetch();
}

// Save or update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $question = trim($_POST['question_text'] ?? '');
    $a        = trim($_POST['option_a'] ?? '');
    $b        = trim($_POST['option_b'] ?? '');
    $c        = trim($_POST['option_c'] ?? '');
    $d        = trim($_POST['option_d'] ?? '');
    $correct  = $_POST['correct_option'] ?? 'A';
    $id       = (int)($_POST['id'] ?? 0);

    if ($question && $a && $b && $c && $d) {

        if ($id) {
            // Update existing question
            $stmt = $pdo->prepare(
                'UPDATE quiz_questions
                 SET question_text=?, option_a=?, option_b=?, option_c=?, option_d=?, correct_option=?
                 WHERE id=?'
            );
            $stmt->execute([$question, $a, $b, $c, $d, $correct, $id]);

        } else {
            // Insert new question
            $stmt = $pdo->prepare(
                'INSERT INTO quiz_questions
                 (question_text, option_a, option_b, option_c, option_d, correct_option)
                 VALUES (?,?,?,?,?,?)'
            );
            $stmt->execute([$question, $a, $b, $c, $d, $correct]);
        }

        header('Location: ' . BASE_URL . '/public/admin/quiz_questions.php');
        exit;
    }
}

// Delete action
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare('DELETE FROM quiz_questions WHERE id=?');
    $stmt->execute([(int)$_GET['delete']]);
}

// Load all questions
$questions = $pdo->query('SELECT * FROM quiz_questions ORDER BY id DESC')->fetchAll();
?>

<section>
    <h1>Manage Quiz Questions</h1>

    <form method="POST" class="grid two-cols">
        <input type="hidden" name="id" value="<?php echo $editing['id'] ?? 0; ?>">

        <label class="full">
            Question
            <textarea name="question_text" required><?php echo htmlspecialchars($editing['question_text'] ?? ''); ?></textarea>
        </label>

        <label>
            Option A
            <input type="text" name="option_a" required value="<?php echo htmlspecialchars($editing['option_a'] ?? ''); ?>">
        </label>

        <label>
            Option B
            <input type="text" name="option_b" required value="<?php echo htmlspecialchars($editing['option_b'] ?? ''); ?>">
        </label>

        <label>
            Option C
            <input type="text" name="option_c" required value="<?php echo htmlspecialchars($editing['option_c'] ?? ''); ?>">
        </label>

        <label>
            Option D
            <input type="text" name="option_d" required value="<?php echo htmlspecialchars($editing['option_d'] ?? ''); ?>">
        </label>

        <label>
            Correct
            <select name="correct_option">
                <?php foreach (['A','B','C','D'] as $opt): ?>
                    <option value="<?php echo $opt; ?>"
                        <?php echo (($editing['correct_option'] ?? '') === $opt) ? 'selected' : ''; ?>>
                        <?php echo $opt; ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>

        <button class="btn full" type="submit">Save Question</button>
    </form>

    <h2>Existing Questions</h2>

    <div class="table-responsive">
        <table>
            <tr>
                <th>ID</th><th>Question</th><th>Correct</th><th>Actions</th>
            </tr>

            <?php foreach ($questions as $q): ?>
                <tr>
                    <td><?php echo $q['id']; ?></td>
                    <td><?php echo htmlspecialchars($q['question_text']); ?></td>
                    <td><?php echo $q['correct_option']; ?></td>
                    <td>
                        <a class="badge" href="?edit=<?php echo $q['id']; ?>">Edit</a>
                        <a class="badge danger" href="?delete=<?php echo $q['id']; ?>"
                           onclick="return confirm('Delete this question?');">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>

</section>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
