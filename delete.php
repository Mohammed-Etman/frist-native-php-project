
<?php
require 'db_class.php';

// 1- Connection using db_class
$db = new db_class();
$connection = $db->getConnection();

// 2- Query
    try {
        $connection->query("DELETE FROM emp WHERE id = {$_GET['id']}");
        header("Location: list.php");
    } catch (PDOException $e) {
        echo $e->getMessage();
    }
    ?>
