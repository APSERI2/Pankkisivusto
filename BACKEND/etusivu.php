<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pankkisivusto</title>
    <link rel="stylesheet" href="../FRONTEND/styles.css">
</head>
<body>

<div class="container"></div>
    <div class="header">
        <div class="logo">
            <img src="../KUVAT/pngaaa.com-204517.png" alt="Logo">
        </div>
            <button id="ham-button" class="ham-button">☰</button>
        <div class="linkit">
            <a href="etusivu.php">Kotisivu</a>
            <a href="login.php">Kirjaudu sisään</a>
            <a href="signup.php">Asiakkaaksi</a>
        </div>
    </div>
    <div class="linkit-ham" id="linkit-ham">
            <a href="etusivu.php">Kotisivu</a>
            <a href="login.php">Kirjaudu sisään</a>
            <a href="signup.php">Asiakkaaksi</a>
    </div>
    <h1>Pankkisivusto</h1>
</div>
<script src="../FRONTEND/script.js"></script>
</body>
</html>