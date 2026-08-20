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
        <h1 class="title">User Registration</h1>
        <h2 class="subtitle">
            This is the IPT10 PHP Quiz Web Application Laboratory Activity. Please register
        </h2>
        
        <form method="POST" action="instructions.php" id="registrationForm">
            <div class="field">
                <label class="label">Name</label>
                <div class="control">
                    <input class="input" type="text" id="complete_name" name="complete_name" placeholder="Complete Name" required>
                </div>
            </div>

            <div class="field">
                <label class="label">Email</label>
                <div class="control">
                    <input class="input" id="email" name="email" type="email" placeholder="e.g. user@example.com" required />
                </div>
            </div>

            <div class="field">
                <label class="label">Birthdate</label>
                <div class="control">
                    <input class="input" name="birthdate" type="date" required />
                </div>
            </div>

            <div class="field">
                <label class="label">Contact Number</label>
                <div class="control">
                    <input class="input" name="contact_number" type="tel" placeholder="e.g. 09123456789" required />
                </div>
            </div>

            <!-- Next button disabled by default -->
            <button type="submit" id="nextBtn" class="button is-link" disabled>Proceed Next</button>
        </form>
    </div>
</section>

<script>
    const nameInput = document.getElementById('complete_name');
    const emailInput = document.getElementById('email');
    const nextBtn = document.getElementById('nextBtn');

    function validateForm() {
        const nameVal = nameInput.value.trim();
        const emailVal = emailInput.value.trim();
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if (nameVal !== '' && emailRegex.test(emailVal)) {
            nextBtn.removeAttribute('disabled');
        } else {
            nextBtn.setAttribute('disabled', 'disabled');
        }
    }

    nameInput.addEventListener('input', validateForm);
    emailInput.addEventListener('input', validateForm);
</script>
</body>
</html>