<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';

requireLogin();

$pdo = getPDO();
$questions = $pdo->query("SELECT * FROM quiz_questions ORDER BY id ASC")->fetchAll();

$feedback = '';
$results = [];
$score = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    foreach ($questions as $q) {

        $choice = $_POST['q' . $q['id']] ?? null;

        if ($choice) {
            $stmt = $pdo->prepare("
                INSERT INTO quiz_answers 
                (question_id, user_id, chosen_option, is_correct, answered_at)
                VALUES (?,?,?,?,NOW())
            ");

            $stmt->execute([
                $q['id'],
                currentUser()['id'],
                $choice,
                ($choice === $q['correct_option']) ? 1 : 0
            ]);
        }
    }

    $feedback = 'Answers submitted!';
}

$stmt = $pdo->prepare("
    SELECT qa.*, qq.question_text, qq.correct_option,
           qq.option_a, qq.option_b, qq.option_c, qq.option_d
    FROM quiz_answers qa
    JOIN quiz_questions qq ON qa.question_id=qq.id
    WHERE qa.user_id=?
    AND qa.answered_at = (
        SELECT MAX(qa2.answered_at)
        FROM quiz_answers qa2
        WHERE qa2.user_id=qa.user_id
        AND qa2.question_id=qa.question_id
    )
    ORDER BY qa.question_id ASC
");
$stmt->execute([currentUser()['id']]);
$results = $stmt->fetchAll();

$score = array_sum(array_column($results, 'is_correct'));
?>
<section>
    <h1>Climate Quiz</h1>

    <?php if ($feedback): ?>
        <div class="alert success"><?php echo htmlspecialchars($feedback); ?></div>
    <?php endif; ?>

    <form method="POST" id="quiz-form">

        <?php foreach ($questions as $q): ?>
            <div class="card">

                <p><strong><?php echo htmlspecialchars($q['question_text']); ?></strong></p>

                <?php foreach (['A','B','C','D'] as $opt): ?>
                    <label class="radio">
                        <input type="radio" name="q<?php echo $q['id']; ?>" value="<?php echo $opt; ?>">
                        <?php echo $opt; ?>)
                        <?php echo htmlspecialchars($q['option_' . strtolower($opt)]); ?>
                    </label>
                <?php endforeach; ?>

            </div>
        <?php endforeach; ?>

        <button class="btn" type="submit">Submit Answers</button>
    </form>
</section>

<section>
    <h2>Your Latest Answers</h2>
    <p>Score: <?php echo $score; ?>/<?php echo count($results); ?></p>

    <div class="table-responsive">
        <table>
            <tr>
                <th>Question</th>
                <th>Your Answer</th>
                <th>Correct</th>
                <th>Status</th>
            </tr>

            <?php foreach ($results as $r): ?>
                <tr>
                    <td><?php echo htmlspecialchars($r['question_text']); ?></td>
                    <td><?php echo htmlspecialchars($r['chosen_option']); ?></td>
                    <td><?php echo htmlspecialchars($r['correct_option']); ?></td>
                    <td><?php echo $r['is_correct'] ? '✅' : '❌'; ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
</section>

<script src="<?php echo BASE_URL; ?>/assets/js/quiz.js"></script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
