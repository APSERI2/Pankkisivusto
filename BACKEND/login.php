<?php

    include('database.php');

    $username = $_POST["username"];
    $password = $_POST["password"];


    $query = "SELECT * FROM asiakkaat WHERE kayttajatunnus = '285912759'";
    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        echo $row['salasana'];
    }


?>