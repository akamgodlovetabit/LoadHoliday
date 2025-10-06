<?php
// styles.php
header('Content-Type: text/css');

$config = include __DIR__ . '/config.php';
$theme = $_COOKIE['preferred_theme'] ?? $config['defaults']['theme'];
$themeConfig = $config['themes'][$theme] ?? $config['themes']['classic'];
?>

:root {
    --bg-color: <?= $themeConfig['background'] ?>;
    --primary-color: <?= $themeConfig['primary'] ?>;
    --secondary-color: <?= $themeConfig['secondary'] ?>;
    --text-color: #333;
    --light-text: #777;
    --card-bg: rgba(255, 255, 255, 0.9);
    --shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    --border-radius: 16px;
    --transition: all 0.3s ease;
}

/* Rest of your CSS from above */