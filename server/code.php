<?php
    //Needed for DB
    require_once 'credentials.php';


if (isset($_GET['action']) && $_GET['action'] == 'getdata') {
    getData();
}

if (isset($_POST['register'])) {
    registerUser();
}

function getConnection(){
    $con = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME , DB_USR, DB_PASS);
    $con->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    return $con;
}

function getData()
{
    $con = getConnection();

    $sql = "SELECT mod_ID FROM `user-content` WHERE user_ID = 0 ";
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
        $con = getConnection();

        $user_id = 0;
        $mod_id = "P7dR8mSH";

        $sql = "INSERT INTO `user-content`(user_ID, mod_ID) VALUE('$user_id', '$mod_id')";
        $stmt = $con->prepare($sql);
        $stmt->execute();
    } catch (PDOException $e) {
        echo "Connection failed: " . $e->getMessage();
    }
}

function registerUser()
{
    $con = getConnection();

    
    if (isset($_POST['registrar_username']) && isset($_POST['registrar_password'])){
        try {
            $username = $_POST['registrar_username'];
            $password = $_POST['registrar_password'];


            $sql = "INSERT INTO `users`(username, password) VALUE ('$username','$password') ";
            $stmt = $con->prepare($sql);
            $stmt->execute();
        }
        catch (PDOException $e) {
            if($e->getCode() == 23000) {
                echo "This username exists already";
            }
            else {
                echo "Unkown error";
            }
        }
    }
    
}
