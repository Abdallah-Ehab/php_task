<?php
require "db_connection.php";
if(!$_GET['id']){
    header("location:login.php");
}
$id= $_GET['id'];


try{
    $query="select * from users where id = :id";
    $stmt=$connection->prepare($query);
    $stmt->execute(['id'=>$id]);
    $user=$stmt->fetch(PDO::FETCH_ASSOC);

}catch(PDOException $e){
    echo $e->getMessage;
}

?>
<form action="server.php" method="POST">
    <input type="hidden" name="id" value="<?=$user['id']?>">
    <input type="text" name="name" value="<?=$user['name']?>">
    <input type="email" name="email" value="<?=$user['email']?>">
    <button type="submit" name="updateUser">Update</button>
</form>