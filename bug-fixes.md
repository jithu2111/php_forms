# Bug Fixes Report

## Bugs Found and Fixed

### formtest.php

#### Bug 1: Undefined Array Key Errors
**Location:** Lines 21-27 (original)

**Problem:**
- Directly accessing `$_POST` array elements without checking if they exist
- When form fields are not submitted (e.g., unchecked checkbox, empty fields), PHP throws "Undefined array key" warnings

**Example:**
```php
// Before - Causes errors
<p>Your Name: <?php print $_POST["visitor_name"] ?></p>
```

**Fix:**
```php
// After - Safe access with fallback
<p>Your Name: <?php print isset($_POST["visitor_name"]) ? $_POST["visitor_name"] : "Not provided" ?></p>
```

---

#### Bug 2: Checkbox Undefined Error
**Location:** Line 23 (original)

**Problem:**
- Unchecked checkboxes don't submit any value to the server
- Trying to access `$_POST["licenseOK"]` when checkbox is unchecked causes "Undefined array key" error

**Before:**
```php
<p>License accepted: <?php print $_POST["licenseOK"] ?></p>
```

**Fix:**
```php
<p>License accepted: <?php print isset($_POST["licenseOK"]) ? "Yes" : "No" ?></p>
```

---

#### Bug 3: Multi-Select Array Not Handled
**Location:** Line 25 (original)

**Problem:**
- Multi-select dropdowns submit data as an **array**, not a string
- Using `print $_POST["options"]` only displays "Array" instead of actual selected values

**Before:**
```php
<p>Options: <?php print $_POST["options"] ?></p>
// Output: "Options: Array"
```

**Fix:**
```php
<p>Options: <?php
    if (isset($_POST["options"]) && is_array($_POST["options"])) {
        print implode(", ", $_POST["options"]);
    } else {
        print "None selected";
    }
?></p>
// Output: "Options: Chat, Email, File transfer"
```

---

#### Bug 4: Array Values in Loop Display "Array"
**Location:** Lines 34-37 (original)

**Problem:**
- The `foreach` loop through `$_POST` doesn't handle array values (from multi-select)
- Prints "Array" instead of actual values

**Before:**
```php
foreach($_POST as $key=>$val)
{
    print "<p>$key = $val\n</p>";
}
// Output for multi-select: "options = Array"
```

**Fix:**
```php
foreach($_POST as $key=>$val)
{
    if (is_array($val)) {
        print "<p>$key = " . implode(", ", $val) . "\n</p>";
    } else {
        print "<p>$key = $val\n</p>";
    }
}
// Output for multi-select: "options = Chat, Email, File transfer"
```

---

### formtest.html

#### Bug 5: Missing Opening `<html>` Tag
**Location:** Line 1 (original)

**Problem:**
- HTML file started with `<html>` tag directly without proper structure
- Missing opening `<html>` tag to wrap the document

**Before:**
```html
<!DOCTYPE html>
<head><title>Sample Gucci Form Page </title></head>
```

**Fix:**
```html
<!DOCTYPE html>
<html>
<head><title>Sample Gucci Form Page </title></head>
```

---

#### Bug 6: Missing `value` Attributes on Select Options
**Location:** Lines 30-32 (OS select), Lines 38-43 (Options select) - original

**Problem:**
- `<option>` tags missing explicit `value` attributes
- While browsers use text content as value, it's not best practice and can cause inconsistencies

**Before:**
```html
<select name="system">
<option selected> Windows
<option> Mac
<option> Unix
</select>
```

**Fix:**
```html
<select name="system">
<option value="Windows" selected>Windows</option>
<option value="Mac">Mac</option>
<option value="Unix">Unix</option>
</select>
```

---

#### Bug 7: Multi-Select Field Name Not Array Format
**Location:** Line 37 (original)

**Problem:**
- Multi-select dropdown used `name="options"` instead of `name="options[]"`
- PHP needs the `[]` suffix to properly receive multiple values as an array

**Before:**
```html
<select name="options" size="3" multiple>
```

**Fix:**
```html
<select name="options[]" size="3" multiple>
```

---

#### Bug 8: Invalid Closing Tag
**Location:** Line 59 (original)

**Problem:**
- File ended with `</html5>` instead of `</html>`
- Invalid HTML tag causing validation errors

**Before:**
```html
</body>
</html5>
```

**Fix:**
```html
</body>
</html>
```

---

#### Bug 9: Form Action Points to External Server
**Location:** Line 11 (original)

**Problem:**
- Form's `action` attribute pointed to external URL: `https://codd.cs.gsu.edu/~lhenry23/test/phpdemos/formtest.php`
- Local `formtest.php` file would not be used when testing locally

**Before:**
```html
<form action="https://codd.cs.gsu.edu/~lhenry23/test/phpdemos/formtest.php" method="post">
```

**Fix:**
```html
<form action="formtest.php" method="post">
```

---

## Summary

**Total Bugs Fixed: 9**

- **formtest.php:** 4 bugs (undefined array keys, checkbox handling, array value handling)
- **formtest.html:** 5 bugs (HTML structure, missing attributes, invalid tags, form action)

All bugs have been resolved and the form now works correctly with proper error handling and validation.