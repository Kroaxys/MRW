<?php

    $servername = 'localhost';
    $username = '';
    $password = '';
    $databasename = 'mrw';

    $con = new PDO("mysql:host=$servername;dbname=$databasename", $username, $password);
    $con->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $sql = "SELECT mod_ID FROM `user-content`";
    $stmt = $con->prepare($sql);
    $stmt->execute();
    
    // $json = json_encode($stmt);
    $array = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $json = json_encode($array);

    echo "Help me!";
    print_r($json);