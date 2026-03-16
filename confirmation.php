<!DOCTYPE html>
<html>
<head>
    <title>Confirmation</title>
    <link rel="stylesheet" href="buyagrade.css">
</head>
<body>
    <?php
    // Validate that all required fields are filled
    $name = trim($_POST['name'] ?? '');
    $section = trim($_POST['section'] ?? '');
    $cardnumber = preg_replace('/\s+/', '', $_POST['cardnumber'] ?? ''); // Remove all spaces
    $cardtype = trim($_POST['cardtype'] ?? '');

    // Check if any field is empty
    if (empty($name) || empty($section) || empty($cardnumber) || empty($cardtype)) {
        // Show error message
        ?>
        <div class="container-large">
            <h1>Sorry</h1>
            <p>You didn't fill out the form completely. <a href="buyagrade.html">Try again?</a></p>
        </div>
        <?php
        exit; // Stop processing
    }

    // Format validation
    $errors = [];
    if (!preg_match('/^[A-Z]{2}$/', $section)) {
        $errors[] = 'Section must be two uppercase letters (for example, MA).';
    }
    if (!preg_match('/^\d{16}$/', $cardnumber)) {
        $errors[] = 'Card number must be exactly 16 digits.';
    }

    // If validation fails, show error and stop
    if (!empty($errors)) {
        ?>
        <div class="container-large">
            <h1>Submission Error</h1>
            <ul>
                <?php foreach ($errors as $err) {
                    echo '<li>' . htmlspecialchars($err) . '</li>';
                } ?>
            </ul>
            <p><a href="buyagrade.html">Try again?</a></p>
        </div>
        <?php
        exit;
    }
    ?>

    <div class="container-large">
        <h1>Thanks, sucker!</h1>

        <div class="separator"></div>

        <p>Your information has been recorded.</p>

        <p>Name<br>
        &nbsp;&nbsp;&nbsp;&nbsp;<?= htmlspecialchars($name) ?></p>

        <p>Section<br>
        &nbsp;&nbsp;&nbsp;&nbsp;<?= htmlspecialchars($section) ?></p>

        <p>Credit Card<br>
        &nbsp;&nbsp;&nbsp;&nbsp;<?= htmlspecialchars($cardnumber) ?> (<?= htmlspecialchars($cardtype) ?>)</p>


        <?php
        // Save form data to suckers.html
        $line = $name . ';' . $section . ';' . $cardnumber . ';' . $cardtype . PHP_EOL;
        file_put_contents('suckers.html', $line, FILE_APPEND);

        // Append audit log entry
        $audit = date('c') . ' | ACCEPTED | ' . $name . ' | ' . $section . PHP_EOL;
        file_put_contents('submission_audit.log', $audit, FILE_APPEND);
        ?>



        <form action="suckers.php" method="post">
            <input type="hidden" name="name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
            <input type="hidden" name="section" value="<?= htmlspecialchars($_POST['section'] ?? '') ?>">
            <input type="hidden" name="cardnumber" value="<?= htmlspecialchars($_POST['cardnumber'] ?? '') ?>">
            <input type="hidden" name="cardtype" value="<?= htmlspecialchars($_POST['cardtype'] ?? '') ?>">

            <div class="submit-container">
                <input type="submit" value="Okay">
                <a href="buyagrade.html"><input type="button" value="Back to Form"></a>
            </div>
        </form>
    </div>
</body>
</html>