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

    <div class="kirjautuminen">
        <div class="ulkoboxi">
            <div class="sisaboxi-signup">
                <form action="signup.php" method="post">
                    <label for="etunimi">Etunimi</label>
                    <input type="text" name="etunimi" required>
                    <label for="sukunimi">Sukunimi</label>
                    <input type="text" name="sukunimi" required>
                    <label for="hetu">Henkilötunnus</label>
                    <input type="text" name="hetu" required>
                    <input class="submit-btn" type="submit" name="signup" value="Liity asiakkaaksi">
                </form>
            </div>
        </div>
    </div>

</div>
<script src="../FRONTEND/script.js"></script>
</body>
</html>

<?php
session_start();
 if(isset($_SESSION["kayttajatunnus"])) {
    header('Location: account_page.php');
 }

    if(isset($_POST["signup"])) {

    }

?>