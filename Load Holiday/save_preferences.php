<?php
// save_preferences.php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['user_name'])) {
        setcookie('user_name', htmlspecialchars($_POST['user_name']), time() + (86400 * 30), "/");
    }
    
    if (isset($_POST['theme'])) {
        setcookie('preferred_theme', htmlspecialchars($_POST['theme']), time() + (86400 * 30), "/");
    }
    
    if (isset($_POST['country'])) {
        setcookie('preferred_country', htmlspecialchars($_POST['country']), time() + (86400 * 30), "/");
    }
}

header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? 'index.php'));
exit();
?>