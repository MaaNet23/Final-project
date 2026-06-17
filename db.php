<?php

$conn = new mysqli("localhost","root","","stock_db");

if($conn->connect_error){
    die("Connection Failed");
}
 

if (isset($_POST['save'])) {

    $brand   = $_POST['brand'];
    $model   = $_POST['model'];
    $price   = $_POST['price'];
    $qty     = $_POST['qty'];
    $country = $_POST['country'];
    $image   = $_FILES['image']['name'];

    $conn->query("INSERT INTO stock(brand,model,price,qty,country,image)
    VALUES('$brand','$model','$price','$qty','$country','$image')");

    header("Location: index.php");
    exit();
}


?>