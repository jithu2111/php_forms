<?xml version="1.0" encoding="utf-8"?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">

<head>
  <title>Form Data</title>
</head>
<body>

<h1>Raw Form Data</h1>
<pre>
<?php
   print_r($_POST);  // this prints the associative array for debugging
?>
</pre>

<!-- Extract each form item from posted data -->

<h1>Form input values</h1>
<p>Your Name: <?php print isset($_POST["visitor_name"]) ? $_POST["visitor_name"] : "Not provided" ?></p>
<p>Password: <?php print isset($_POST["password"]) ? $_POST["password"] : "Not provided" ?></p>
<p>License accepted: <?php print isset($_POST["licenseOK"]) ? "Yes" : "No" ?></p>
<p>Account type: <?php print isset($_POST["account_type"]) ? $_POST["account_type"] : "Not selected" ?></p>
<p>Options: <?php
    if (isset($_POST["options"]) && is_array($_POST["options"])) {
        print implode(", ", $_POST["options"]);
    } else {
        print "None selected";
    }
?></p>
<p>Operating system: <?php print isset($_POST["system"]) ? $_POST["system"] : "Not selected" ?></p>
<p>Remarks: <?php print isset($_POST["remarks"]) ? $_POST["remarks"] : "No remarks" ?></p>

<!-- Run thru all elements of the array of posted data -->

<h1>All Form Data</h1>

<?php
    foreach($_POST as $key=>$val)
    {
        if (is_array($val)) {
            print "<p>$key = " . implode(", ", $val) . "\n</p>";
        } else {
            print "<p>$key = $val\n</p>";
        }
    }
?>

</body>
</html>
