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

    <div class="account_container">
        <div class="ulkoboxi_account">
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
        <div class="content_container">
            <div class="content_navbar">
                <button class="tapahtumat" id="tapahtumat">Tapahtumat</button>
                <button class="tilit" id="tilit">Tilit ja kortit</button>
                <button class="talous" id="talous">Oma talous</button>
                <button class="lainat" id="lainat">Lainat</button>
                <button class="viestit" id="viestit">Viestit</button>
                <button class="asiakaspalvelu" id="asiakaspalvelu">Asiakaspalvelu</button>
                <button class="profiili" id="profiili">Oma Profiili</button>
                <button class="asetukset" id="asetukset">Asetukset</button>
            </div>
        </div>
    </div>

</div>
<script src="../FRONTEND/script.js"></script>
</body>
</html>

<?php



?>