<?php

require "../style/navbar.php";
echo "<h1 class='test-success text-center mt-5'>connection With Database</h1>";

$dbType="mysql";
$dbName="iti";
$dbHost="localhost"; //:3307
$dbUserName="root";
$dpPassword="";


try{
    $connection = new PDO("$dbType:host=$dbHost;dbname=$dbName", $dbUserName, $dpPassword);
}catch(PDOException $e){
    echo $e->getMessage;
}

?>