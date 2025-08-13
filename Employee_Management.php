<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Management</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <h1>Employee Management</h1>

    <!-- Form to search for an employee by ID -->
    <form method="GET" action="">
        <label for="id">Enter Employee ID:</label>
        <input type="text" id="idf" name="id" required>
        <input type="submit" value="Search">
    </form>
    <?php
    require 'db_class.php';
    $db = new db_class();
    $connection = $db->getConnection();

    // Get the ID and action from the URL
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    $action = isset($_GET['action']) ? $_GET['action'] : '';

    try {
        // Fetch the employee details based on the ID
        $stmt = $connection->prepare("SELECT * FROM emp WHERE id = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $employee = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$employee) {
            echo "<p>No employee found with ID $id.</p>";
            exit;
        }

        // Handle different actions
        if ($action === 'view') {
            echo "<div class='employee-details'>";
            echo "<h2>Employee Details:</h2>";
            echo "<ul>";

            foreach ($employee as $key => $val) {
                if ($key === 'image') {
                    echo "<div class='employee-image'><img src='" . htmlspecialchars($val) . "' alt='Employee Image'></div>";
                } else {
                    echo "<li><strong>" . htmlspecialchars($key) . ":</strong> " . htmlspecialchars($val) . "</li>";
                }
            }

            echo "</ul>";
            echo "</div>";
            // Edit employee form
    

        } elseif ($action === 'edit') {
            ?>
            <form action="update.php" method="post">
                <input type="hidden" name="id" value="<?= $employee['id'] ?>">
                <label for="fname">First name:</label><br>
                <input type="text" id="fname" name="f_name" value="<?= $employee['f_name'] ?>" placeholder="First name"><br>

                <label for="lname">Last name:</label><br>
                <input type="text" id="lname" name="l_name" value="<?= $employee['l_name'] ?>" placeholder="Last Name"><br>

                <label for="email">Email:</label><br>
                <input type="text" id="email" name="email" value="<?= $employee['email'] ?>" placeholder="Email"><br>

                <label for="pass">Password:</label><br>
                <input type="password" id="pass" name="pass" value="<?= $employee['pass'] ?>" placeholder="Password"><br>

                <input type="submit" value="Update" style="margin-top: 15px;">
            </form>
            <?php
            //delate
    
        } elseif ($action === 'delete') {

            ?>

            <?php
            $connection->query("DELETE FROM emp WHERE id = {$_GET['id']}");
            header("Location: list.php");

        } else {
            echo "<p>Invalid action specified.</p>";
        }
    } catch (PDOException $e) {
        echo "<p>Error: " . htmlspecialchars($e->getMessage()) . "</p>";
    }
    ?>