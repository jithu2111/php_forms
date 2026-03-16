<!DOCTYPE html>
<html>
<head>
    <title>Database Records</title>
    <link rel="stylesheet" href="buyagrade.css">
</head>
<body>
    <div class="container-large">
        <h1>Thanks, sucker!</h1>

        <div class="separator"></div>

        <p>Your information has been recorded.</p>

        <p>Name<br>
        &nbsp;&nbsp;&nbsp;&nbsp;<?= htmlspecialchars($_POST['name'] ?? '') ?></p>

        <p>Section<br>
        &nbsp;&nbsp;&nbsp;&nbsp;<?= htmlspecialchars($_POST['section'] ?? '') ?></p>

        <p>Credit Card<br>
        &nbsp;&nbsp;&nbsp;&nbsp;<?= htmlspecialchars($_POST['cardnumber'] ?? '') ?> <?php if (isset($_POST['cardtype'])) { echo '(' . htmlspecialchars($_POST['cardtype']) . ')'; } ?></p>

        <p style="margin-top: 40px;">Here are all the suckers who have submitted here:</p>



        <?php
        if (file_exists('suckers.html')) {
            $all = file_get_contents('suckers.html');
            echo '<pre>' . htmlspecialchars($all) . '</pre>';
        } else {
            echo '<p>No records found.</p>';
        }
        ?>

        <div class="submit-container">
            <a href="buyagrade.html"><input type="button" value="Back to Form"></a>
        </div>
    </div>
</body>
</html>