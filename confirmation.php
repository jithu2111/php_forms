<!DOCTYPE html>
<html>
<head>
    <title>Confirmation</title>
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
    </div>
</body>
</html>