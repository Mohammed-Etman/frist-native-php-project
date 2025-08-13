<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }

        form {
            margin-bottom: 20px;
        }

        input[type="text"],
        input[type="password"],
        input[type="submit"] {
            padding: 10px;
            font-size: 16px;
        }
    </style>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>

<body>

    <h1>Login</h1>

    <form method="POST" action="">
        <label for="email">Email:</label><br>
        <input type="text" id="email" name="email" required><br><br>

        <label for="password">Password:</label><br>
        <input type="password" id="password" name="password" required><br><br>

        <input type="submit" value="Login"><br>
        <br>
        <a href="register.php" class='btn btn-primary'>Register</a>
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        // 1- Establish database connection
        try {
            // $connection = new PDO("mysql:host=localhost;dbname=summer_g2", "root", "0000");
            require 'db_class.php';
            $db = new db_class();
            $connection = $db->getConnection();


            // 2- Get the email and password from the form
            $email = trim($_POST['email']);
            $password = trim($_POST['password']);

            // 3- Server-side validation to ensure email and password are not empty
            if (empty($email) || empty($password)) {
                echo "<p>Please fill in all fields.</p>";
            } else {
                // 4- Prepare the SQL query to check the email
                $stmt = $connection->prepare("SELECT * FROM emp WHERE email = :email");
                $stmt->bindParam(':email', $email);
                $stmt->execute();

                // 5- Fetch the user record
                $user = $stmt->fetch(PDO::FETCH_ASSOC);

                // 6- Validate the email and password
                if ($user && $password === $user['pass']) {
                    echo "<p>Login successful! Welcome, " . htmlspecialchars($email) . ".</p>";
                    header("Location:list.php");
                    exit(); // Important: exit after header redirect
                } else {
                    echo "<p>Invalid email or password.</p>";
                }
            }

        } catch (PDOException $e) {
            echo "<p>Error: " . htmlspecialchars($e->getMessage()) . "</p>";
        }
    }
    ?>

</body>

</html>