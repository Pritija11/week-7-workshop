<?php
session_start();

// Check if logged in
if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit;
}

// Set cookie when form is submitted
if (isset($_POST['theme'])) {
    $theme = $_POST['theme'];
    setcookie('theme', $theme, time() + 86400 * 30); // 30 days
    $_COOKIE['theme'] = $theme; // Apply immediately without reload
}

// Read theme cookie
$theme = $_COOKIE['theme'] ?? 'light';
$background = $theme === 'dark' ? '#222' : '#fff';
$color      = $theme === 'dark' ? '#fff' : '#000';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Preferences</title>
</head>
<body style="background-color: <?= $background ?>; color: <?= $color ?>;">

<h2>Change Theme</h2>

<form method="POST">
    <label>
        <input type="radio" name="theme" value="light" <?= $theme === 'light' ? 'checked' : '' ?>>
        Light Mode
    </label><br><br>

    <label>
        <input type="radio" name="theme" value="dark" <?= $theme === 'dark' ? 'checked' : '' ?>>
        Dark Mode
    </label><br><br>

    <button type="submit">Save Preference</button>
</form>

<br>
<a href="dashboard.php">Back to Dashboard</a>

</body>
</html>
