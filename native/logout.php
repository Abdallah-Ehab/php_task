<?php 
require "db_connection.php";
session_destroy();
header("location:login.php");


?>