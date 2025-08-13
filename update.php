<?php

//1- connection
// $connection = new pdo("mysql:host=localhost;dbname=summer_g2", "root", "0000");
require'db_class.php';
$db=new db_class();
$connection=$db->getConnection();

//2-query 
try {

    $f_name = $_POST['f_name'];
    $l_name = $_POST['l_name'];
    $email = $_POST['email'];
    $pass = $_POST['pass'];
    $id = $_POST['id'];
    $result = $connection->query("update emp set 
        f_name='$f_name',
        l_name='$l_name',
        email='$email',
        pass='$pass'
        where id=$id
    
    ");
    header("Location:list.php");


} catch (PDOException $e) {

    echo $e->getMessage();

}


?>