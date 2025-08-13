<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // 1- Get form inputs
    $f_name = $_POST['f_name'];
    $l_name = $_POST['l_name'];
    $email = $_POST['email'];
    $password = $_POST['pass'];

    // 2- Handle the image upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['image']['tmp_name'];
        $fileName = $_FILES['image']['name'];
        $fileNameCmps = explode(".", $fileName);
        $fileExtension = strtolower(end($fileNameCmps));

        // Allowed file extensions
        $allowedfileExtensions = ['jpg', 'jpeg', 'png'];
        if (in_array($fileExtension, $allowedfileExtensions)) {
            // Directory where the file will be stored
            $uploadFileDir = './phto/';
            $dest_path = $uploadFileDir . $fileName;

            // Move the file to the upload directory
            if (move_uploaded_file($fileTmpPath, $dest_path)) {
                // 3- Insert the data into the database

                try {
                    // Database connection
                    // $connection = new PDO("mysql:host=localhost;dbname=summer_g2", "root", "0000");
                    require 'db_class.php';
                    $db = new db_class();
                    $connection = $db->getConnection();

                    // Insert user details into the database
                    $stmt = $connection->prepare("INSERT INTO emp (f_name, l_name, email, pass, image) VALUES (:f_name, :l_name, :email, :pass, :image)");
                    $stmt->bindParam(':f_name', $f_name);
                    $stmt->bindParam(':l_name', $l_name);
                    $stmt->bindParam(':email', $email);
                    $stmt->bindParam(':pass', $password); // Store password as plain text (not recommended in production)
                    $stmt->bindParam(':image', $dest_path);
                    $stmt->execute();

                    echo "<p>Registration successful!</p>";

                    header("Location: login.php");
                } catch (PDOException $e) {
                    echo "<p>Error: " . $e->getMessage() . "</p>";
                }

            } else {
                echo "<p>There was an error moving the uploaded file.</p>";
            }
        } else {
            echo "<p>Only JPG and PNG files are allowed.</p>";
        }
    } else {
        echo "<p>There was an error uploading the file.</p>";
    }
}
?>