<?php
require "helpers.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit();
}

$complete_name = htmlspecialchars($_POST['complete_name'] ?? '');
$email = htmlspecialchars($_POST['email'] ?? '');
$birthdate = htmlspecialchars($_POST['birthdate'] ?? '');
$contact_number = htmlspecialchars($_POST['contact_number'] ?? '');
$agree = htmlspecialchars($_POST['agree'] ?? '');

$data = retrieve_questions();
$questions = $data['questions'];
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>IPT10 Laboratory Activity #3A</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@1.0.2/css/bulma.min.css" />
</head>
<body>
<section class="section">
    <div class="container">
        
        <div class="notification is-warning is-light mb-4 has-text-centered">
            <strong>Time Remaining:</strong> <span id="timer" class="has-text-danger has-text-weight-bold">60</span> seconds
        </div>

        <h1 class="title">General Trivia Quiz</h1>
        <h2 class="subtitle">Answer all questions below:</h2>

        <form method="POST" action="result.php" id="quizForm">
            <!-- Hidden inputs preserving registration data -->
            <input type="hidden" name="complete_name" value="<?php echo $complete_name; ?>" />
            <input type="hidden" name="email" value="<?php echo $email; ?>" />
            <input type="hidden" name="birthdate" value="<?php echo $birthdate; ?>" />
            <input type="hidden" name="contact_number" value="<?php echo $contact_number; ?>" />
            <input type="hidden" name="agree" value="<?php echo $agree; ?>" />

            <!-- Display all questions at once -->
            <?php foreach ($questions as $index => $q): ?>
                <div class="box mb-4">
                    <h2 class="subtitle has-text-weight-bold">
                        <?php echo ($index + 1) . ". " . $q['question']; ?>
                    </h2>
                    <div class="field">
                        <div class="control">
                            <?php foreach ($q['options'] as $option): ?>
                                <label class="radio is-block mb-1">
                                    <input type="radio"
                                           name="answers[<?php echo $index; ?>]"
                                           value="<?php echo $option['key']; ?>" />
                                    <strong><?php echo $option['key']; ?>.</strong> <?php echo $option['value']; ?>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>

            <button type="submit" class="button is-primary is-medium is-fullwidth mt-4">Submit Quiz</button>
        </form>
    </div>
</section>

<script>
    let timeLeft = 60;
    const timerElement = document.getElementById('timer');
    const quizForm = document.getElementById('quizForm');

    const countdown = setInterval(function() {
        timeLeft--;
        timerElement.textContent = timeLeft;

        if (timeLeft <= 0) {
            clearInterval(countdown);
            quizForm.submit();
        }
    }, 1000);
</script>
</body>
</html>