
<?php
    $host = "localhost";
    $user = "root";
    $pass = "";
    $db = "restaurant_order_system";

    $conn = new mysqli($host, $user, $pass, $db);
    if($conn -> connect_error){
        die("Connection failed: ".$conn->connect_error);
    }
    else{
        echo "Successfully connected to the database";
    }
?>

