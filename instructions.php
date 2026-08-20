<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit();
}

$complete_name = htmlspecialchars($_POST['complete_name'] ?? '');
$email = htmlspecialchars($_POST['email'] ?? '');
$birthdate = htmlspecialchars($_POST['birthdate'] ?? '');
$contact_number = htmlspecialchars($_POST['contact_number'] ?? '');

$name_parts = explode(' ', trim($complete_name));
$first_name = !empty($name_parts[0]) ? $name_parts[0] : 'Student';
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
        <h1 class="title">Instructions</h1>
        <div class="notification is-info is-light">
            <strong>Hello <?php echo $first_name; ?></strong>, please read the instructions first.
        </div>

        <form method="POST" action="quiz.php">
            <input type="hidden" name="complete_name" value="<?php echo $complete_name; ?>" />
            <input type="hidden" name="email" value="<?php echo $email; ?>" />
            <input type="hidden" name="birthdate" value="<?php echo $birthdate; ?>" />
            <input type="hidden" name="contact_number" value="<?php echo $contact_number; ?>" />

            <div class="content">
                <p>
                    Please review all 5 questions and answer each one carefully. You have <strong>60 seconds</strong> to finish the quiz. Once the time runs out, your current selections will be automatically submitted.
                </p>
            </div>

            <div class="field">
                <label class="label">Terms and conditions</label>
                <div class="control">
                    <textarea class="textarea" readonly>By proceeding, you agree to answer the quiz questions honestly within the given 60-second time limit without refreshing the page.</textarea>
                </div>
            </div>

            <div class="field">
                <div class="control">
                    <label class="checkbox">
                        <input type="checkbox" id="agreeCheckbox" name="agree" value="1">
                        I agree to the <a href="#">terms and conditions</a>
                    </label>
                </div>
            </div>

            <!-- Start Quiz button -->
            <button type="submit" id="startBtn" class="button is-link" disabled>Start Quiz</button>
        </form>
    </div>
</section>

<script>
    const agreeCheckbox = document.getElementById('agreeCheckbox');
    const startBtn = document.getElementById('startBtn');

    agreeCheckbox.addEventListener('change', function() {
        if (this.checked) {
            startBtn.removeAttribute('disabled');
        } else {
            startBtn.setAttribute('disabled', 'disabled');
        }
    });
</script>
</body>
</html>