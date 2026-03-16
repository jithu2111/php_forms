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


        <?php
        // Save form data to suckers.html
        $name = trim($_POST['name'] ?? '');
        $section = trim($_POST['section'] ?? '');
        $cardnumber = trim($_POST['cardnumber'] ?? '');
        $cardtype = trim($_POST['cardtype'] ?? '');

        $line = $name . ';' . $section . ';' . $cardnumber . ';' . $cardtype . PHP_EOL;
        file_put_contents('suckers.html', $line, FILE_APPEND);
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