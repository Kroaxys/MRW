<?php



if (isset($_GET['action'])) {
    if (isset($_GET['action']) == 'getdata') {
        getData();
    }
}

if (isset($_POST['register'])) {
    registerUser();
}

function getData()
{
    $servername = 'localhost';
    $username = 'soria';
    $password = '123';
    $databasename = 'mrw';

    $con = new PDO("mysql:host=$servername;dbname=$databasename", $username, $password);
    $con->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $sql = "SELECT mod_ID FROM `user-content` WHERE user_ID != 2 ";
    $stmt = $con->prepare($sql);
    $stmt->execute();

    // $json = json_encode($stmt);
    $array = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $json = json_encode($array);

    header('Content-Type: application/json');
    echo $json;

    // echo "Help me!";
    // print_r($json);
}


function storedata()
{
    try {
        $servername = 'localhost';
        $username = 'soria';
        $password = '123';
        $databasename = 'mrw';

        $con = new PDO("mysql:host=$servername;dbname=$databasename", $username, $password);
        $con->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $user_id = 0;
        $mod_id = "uXXizFIs";

        $sql = "INSERT INTO `user-content`(user_ID, mod_ID) VALUE('$user_id', '$mod_id')";
        $stmt = $con->prepare($sql);
        $stmt->execute();
    } catch (PDOException $e) {
        echo "Connection failed: " . $e->getMessage();
    }
}

function registerUser()
{
    $servername = 'localhost';
    $username = 'soria';
    $password = '123';
    $databasename = 'mrw';

    $con = new PDO("mysql:host=$servername;dbname=$databasename", $username, $password);
    $con->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $sql = "";
    $stmt = $con->prepare($sql);
    $stmt->execute();
}
