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
            <div class="sisaboxi">
                <form action="login.php" method="post">
                    <div class="wrong_password" id="wrong_password">
                    <p>Väärä käyttäjätunnus tai salasana</p>
                </div>
                    <label for="username">Käyttäjätunnus</label>
                    <input type="text" name="username" required>
                    <label for="password">Salasana</label>
                    <input type="password" name="password" required>
                    <input class="submit-btn" type="submit" name="login" value="Kirjaudu sisään">
                    <a href="signup.php" class="signup-link">Ei tiliä? Liity asiakkaaksi!</a>
                </form>
            </div>
        </div>
    </div>

</div>
<script src="../FRONTEND/script.js"></script>
</body>
</html>

<?php
function wrongPassword() {
    echo"<script> document.getElementById('wrong_password').style.display = 'flex' </script>";
}


 session_start();
 if(isset($_SESSION["kayttajatunnus"])) {
    header('Location: account_page.php');
 }
    if(isset($_POST["login"])) {
        include('database.php');
        $username = $_POST["username"];
        $password = $_POST["password"];


        $query = "SELECT * FROM asiakkaat WHERE kayttajatunnus = '$username'";
        $result = mysqli_query($conn, $query);

        if(mysqli_num_rows($result) > 0) {     
            $row = mysqli_fetch_assoc($result);
            $query_password = $row['salasana'];

            if(password_verify($password, $query_password)) {
                $_SESSION["kayttajatunnus"] = $row['kayttajatunnus'];
                $_SESSION["etunimi"] = $row['etunimi'];
                $_SESSION['sukunimi'] = $row['sukunimi'];
                $_SESSION["salasana"] = $row['salasana'];
                $_SESSION["saldo"] = $row['saldo'];
                header("Location: account_page.php");
            }

            else {
            wrongPassword();
        }

    }


            else {
            wrongPassword();
        }

        

}

    



?>