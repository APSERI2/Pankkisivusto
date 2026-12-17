<?php 
    session_start()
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
            <a class="form-a"><form action="logout.php"><input type="submit" name="logout_button" value="Kirjaudu ulos"></form></a>
        </div>
    </div>
      <div class="linkit-ham" id="linkit-ham">
        <a href="etusivu.php">Kotisivu</a>
        <a class="form-a"><form action="logout.php"><input type="submit" name="logout_button" value="Kirjaudu ulos"></form></a>
    </div>

    <div class="kirjautuminen">
        <div class="ulkoboxi">
            <div class="sisaboxi-account">
                <div class="saldo-boxi">
                    <h2>Hei, <?php echo $_SESSION["etunimi"]. " ". $_SESSION["sukunimi"]; ?>!</h2>
                    <div class="saldo-tiedot">
                    <label>Saldo:</label>
                    <p id="saldo"><?php echo $_SESSION["saldo"]; ?>€</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
<script src="../FRONTEND/script.js"></script>
</body>
</html>

<?php



?>