<?php
header('HTTP/1.1 500 Internal Server Error');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Error</title>
    <style>
        .error-container {
            text-align: center;
            padding: 50px;
        }
    </style>
</head>
<body>
    <div class="error-container">
        <h1>We're experiencing technical difficulties</h1>
        <p>Please try again later.</p>
        <p><a href="/">Return to homepage</a></p>
    </div>
</body>
</html>