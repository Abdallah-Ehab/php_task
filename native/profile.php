<?php 
require "../style/navbar.php";
require "db_connection.php";
echo "<h1> User Profile </h1>";

if(isset($_COOKIE['user_id']))
    {
        // var_dump();
        $userId=$_COOKIE['user_id'];
        echo "$userId";
        $query = "select * from users where id=:id"; // single row  ===========> password
    // Users Email == Email 
    $sqlQuery = $connection->prepare($query);
    $sqlQuery->execute([
        ':id'=>$userId
    ]);
      $user = $sqlQuery->fetch(PDO::FETCH_ASSOC);
      var_dump($user);
    }else{
        echo "$userId";
        echo "$user";
        // header("location:login.php?message=you must login first");
    }
?>