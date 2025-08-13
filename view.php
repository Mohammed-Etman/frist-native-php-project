<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Lookup</title>
    <link rel="stylesheet" href="style.css">

</head>

<body>
    <h1>Employee Lookup</h1>
    Copy<form method="GET" action="">
        <label for="id">Enter Employee ID:</label>
        <input type="text" id="id" name="id" required>
        <input type="submit" value="Search">
    </form>

    <?php
// Include the db_class file
require_once 'db_class.php';

try {
    // Create a new instance of the db_class and get the connection
    $db = new db_class();
    $connection = $db->getConnection();

    // Check if 'id' is set and is a numeric value
    if (isset($_GET['id']) && is_numeric($_GET['id'])) {
        // Prepare the SQL query
        $stmt = $connection->prepare("SELECT * FROM emp WHERE id = :id");
        $stmt->bindParam(':id', $_GET['id'], PDO::PARAM_INT);
        $stmt->execute();
        $emp = $stmt->fetch(PDO::FETCH_ASSOC);

        // Check if an employee record is found
        if ($emp) {
            echo "<div class='employee-details'>";
            echo "<h2>Employee Details:</h2>";
            echo "<ul>";

            // Loop through the employee data
            foreach ($emp as $key => $val) {
                if ($key === 'image') {
                    // Display the employee image
                    echo "<div class='employee-image'><img src='" . htmlspecialchars($val) . "' alt='Employee Image'></div>";
                } else {
                    // Display other employee details
                    echo "<li><strong>" . htmlspecialchars($key) . ":</strong> " . htmlspecialchars($val) . "</li>";
                }
            }

            echo "</ul>";
            echo "</div>";
        } else {
            echo "<p>No employee found with that ID.</p>";
        }
    } else if (isset($_GET['id'])) {
        echo "<p>Invalid ID parameter.</p>";
    }

    // Optionally close the connection when done
    // $db->closeConnection();
} catch (PDOException $e) {
    // Handle any exceptions
    echo "<p>Error: " . htmlspecialchars($e->getMessage()) . "</p>";
}
?>


</body>

</html>