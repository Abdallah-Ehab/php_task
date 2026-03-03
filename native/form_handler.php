<?php
session_start();

require "db_connection.php";
// array(1) { [0]=> array(5) { ["id"]=> int(1) ["name"]=> string(4) "hoda" ["email"]=> string(14) "hoda@gmail.com" ["password"]=> string(4) "1234" ["created_at"]=> string(19) "2026-03-02 15:27:45" } }

if (isset($_POST["btn-register"])) {
    $userName = $_POST['name'];
    $userEmail = $_POST['email'];
    $userPassword = $_POST['password'];

    $namePattern = "/^[a-zA-Z]{3,}$/";
    if (!preg_match($namePattern, $userName)) {
        header("location:register.php?message=enter vaild name must be more than 3 characters");
    }
    ///            password pattern
    $passwordPattern = "/^[0-9]{6,15}$/";
    if (!preg_match($passwordPattern, $userPassword)) {
        header("location:register.php?passwordmessage=enter vaild password must be more than 6 numbers and less than 15 ");
    }
    $encreptedPassword = password_hash($userPassword, PASSWORD_DEFAULT);


    if (!filter_var($userEmail, FILTER_VALIDATE_EMAIL)) {
        header("location:register.php?passwordmessage=enter vaild Email");
    }


    $query = "select email from users where email='$userEmail'";
    $data = $connection->query($query);
    $result = $data->fetchAll(PDO::FETCH_ASSOC);
    if ($result)  // []
    {

        header("location:register.php?passwordmessage=this email already exist");
        exit;
    }

    try {
        $query = "insert into users (name,email,password) values(:name,:email,:password)";

        $sqlQuery=$connection->prepare($query);
        $sqlQuery->execute(
            [
                ':name'=>$userName ,
                ':email'=>$userEmail,
                ':password'=>$encreptedPassword,
            ]
        );
        header("location:login.php");
    } catch (PDOException $e) {

        echo $e->getMessage();
    }
}



/////////////////// Login ==========
if (isset($_POST["btn-login"])) {

    $userEmail = $_POST['email'];
    $userPassword = $_POST['password'];
  
    $query = "select * from users where email=:email"; // single row  ===========> password
    // Users Email == Email 
    $sqlQuery = $connection->prepare($query);
    $sqlQuery->execute([
        ':email'=>$userEmail
    ]);
    $user = $sqlQuery->fetch(PDO::FETCH_ASSOC);
    var_dump($user);

    if ($user &&  password_verify($userPassword, $user["password"])){
        setcookie("user_id", $user['id'], time()+3600, "/");
        header("location:admin.php?message=login success");
        exit;
    } 
    else {
        header("location:login.php?message=check your email or password");
        exit;
    }

    
}

if(isset($_POST['updateUser'])){
    $id = $_POST['id'];
    $name=$_POST['name'];
    $email=$_POST['email'];

    $query = "update users set name = :name , email = :email where id = :id";
    $stmt = $connection->prepare($query);
    $stmt->execute(['name'=>$name,'email'=> $email, 'id' => $id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    header("location:admin.php?message=user updated successfully");
}
if(isset($_POST['deleteUser'])){

    $id = $_POST['id'];

    $query = "delete from users where id = :id";
    $stmt = $connection->prepare($query);
    $stmt->execute(['id' => $id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    header("location:admin.php?message=user deleted successfully");
}
