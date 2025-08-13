<?php

//1- connection
// $connection = new pdo("mysql:host=localhost;dbname=summer_g2", "root", "0000");
require 'db_class.php';
$db = new db_class();
$connection = $db->getConnection();

//2-query 
try {
    $result = $connection->query("select * from emp where id={$_GET['id']}");
    $emp = $result->fetch(PDO::FETCH_ASSOC);


} catch (PDOException $e) {

    echo $e->getMessage();

}

?>

<form action="update.php" method="post">
    <input type="hidden" name="id" value="<?= $emp['id'] ?>">
    <label for="fname">First name:</label><br>
    <input type="text" id="fname" name="f_name" value="<?= $emp['f_name'] ?>" placeholder="First name"><br>

    <label for="lname">Last name:</label><br>
    <input type="text" id="lname" name="l_name" value="<?= $emp['l_name'] ?>" placeholder="Last Name"><br>

    <label for="email">Email:</label><br>
    <input type="text" id="email" name="email" value="<?= $emp['email'] ?>" placeholder="Email"><br>
    <label for="pass">Password:</label><br>
    <input type="password" id="pass" name="pass" value="<?= $emp['pass'] ?>" placeholder="Pass">


    <input type="submit" value="Update">

</form>