<?php
require "helpers.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit();
}

$complete_name = htmlspecialchars($_POST['complete_name'] ?? '');
$email = htmlspecialchars($_POST['email'] ?? '');
$birthdate = $_POST['birthdate'] ?? '';
$contact_number = htmlspecialchars($_POST['contact_number'] ?? '');
$answers = $_POST['answers'] ?? [];

// Format birthdate from YYYY-MM-DD to "Month dd, YYYY"
$formatted_birthdate = 'N/A';
if (!empty($birthdate)) {
    $date_obj = date_create($birthdate);
    if ($date_obj) {
        $formatted_birthdate = date_format($date_obj, "F d, Y");
    }
}

// Compute score using helpers.php
$score = compute_score($answers);

// UI Logic
$hero_class = ($score > 2) ? 'is-success' : 'is-danger';
$is_perfect = ($score === 5);

$data = retrieve_questions();
$questions = $data['questions'];
$correct_answers = $data['answers'];
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>IPT10 Laboratory Activity #3A</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@1.0.2/css/bulma.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/confetti-js@0.0.18/site/site.min.css">
    <script src="https://cdn.jsdelivr.net/npm/confetti-js@0.0.18/dist/index.min.js"></script>
    <style>
        #confetti-canvas {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            pointer-events: none;
            z-index: 100;
        }
    </style>
</head>
<body>
<?php if ($is_perfect): ?>
    <canvas id="confetti-canvas"></canvas>
<?php endif; ?>

<section class="hero <?php echo $hero_class; ?>">
    <div class="hero-body">
        <p class="title">Your Score: <?php echo $score; ?> / 5</p>
        <p class="subtitle">
            <?php echo ($score > 2) ? 'Passed! Excellent work!' : 'Failed. Please try again next time.'; ?>
        </p>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2 class="title is-4">User Details</h2>
        <div class="table-container">
            <table class="table is-bordered is-hoverable is-fullwidth">
                <tbody>
                    <tr>
                        <th>Input Field</th>
                        <th>Value</th>
                    </tr>
                    <tr>
                        <td>Complete Name</td>
                        <td><?php echo $complete_name; ?></td>
                    </tr>
                    <tr class="is-selected">
                        <td>Email</td>
                        <td><?php echo $email; ?></td>
                    </tr>
                    <tr>
                        <td>Birthdate</td>
                        <td><?php echo $formatted_birthdate; ?></td>
                    </tr>
                    <tr>
                        <td>Contact Number</td>
                        <td><?php echo $contact_number; ?></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <h2 class="title is-4 mt-5">Question Review Breakdown</h2>
        <div class="table-container">
            <table class="table is-bordered is-striped is-fullwidth">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Question</th>
                        <th>Correct Answer</th>
                        <th>Your Answer</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($questions as $index => $q): ?>
                        <?php
                            $user_ans = $answers[$index] ?? 'None';
                            $corr_ans = $correct_answers[$index];
                            $is_correct = ($user_ans === $corr_ans);
                        ?>
                        <tr class="<?php echo $is_correct ? 'has-background-success-light' : 'has-background-danger-light'; ?>">
                            <td><strong><?php echo ($index + 1); ?></strong></td>
                            <td><?php echo $q['question']; ?></td>
                            <td><span class="tag is-success"><?php echo $corr_ans; ?></span></td>
                            <td>
                                <span class="tag <?php echo $is_correct ? 'is-success' : 'is-danger'; ?>">
                                    <?php echo $user_ans; ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <a href="index.php" class="button is-link mt-4">Retake Quiz</a>
    </div>
</section>

<?php if ($is_perfect): ?>
<script>
    var confettiSettings = { target: 'confetti-canvas' };
    var confetti = new ConfettiGenerator(confettiSettings);
    confetti.render();
</script>
<?php endif; ?>
</body>
</html>