<html>

<head>
    <?php
    require 'db_class.php';
    $db = new db_class();

    $connection = $db->getConnection();
    ?>



    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>

<body>
    <a class="btn btn-primary" href="register.php" target="_blank">Add New Emp</a>
    <table border="2" class="table">
        <tr>
            <th>ID</th>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Email</th>
            <th>Password</th>
            <th>Gender</th>
            <th>Image</th>
            <th>Action</th>
        </tr>

        <?php
        // 1-connection
        // Create a new PDO instance
        // $connection = new PDO("mysql:host=localhost;dbname=summer_g2", "root", "0000");
        
        // Set the PDO error mode to exception
        // require 'db_class.php';
        // $db = new db_class();
        
        // $connection = $db->getConnection();
        
        // 2-query
        $result = $connection->query("SELECT id, f_name, l_name, email, pass, gender, image FROM emp");

        if ($result) {
            $employees = $result->fetchAll(PDO::FETCH_ASSOC);
            foreach ($employees as $row) {
                echo "<tr>";
                foreach ($row as $key => $val) {
                    if ($key === 'image') {
                        // Display the image if the column is 'image'
                        echo "<td><img src='" . htmlspecialchars($val) . "' alt='Employee Image' style='width:50px; height:auto;'></td>";
                    } else {
                        echo "<td>" . htmlspecialchars($val) . "</td>";
                    }
                }
                echo "<td>";
                echo "<a href='Employee_Management.php?id={$row['id']}&action=view' class='btn btn-primary'target=\"_blank\">View</a> ";
                echo "<a href='Employee_Management.php?id={$row['id']}&action=edit' class='btn btn-primary'target=\"_blank\">Edit</a> ";
                echo "<a href='Employee_Management.php?id={$row['id']}&action=delete' class='btn btn-danger' onclick=\"return confirm('Are you sure you want to delete this record?');\">Delete</a>";

                // echo "<a href='view.php?id={$row['id']}' class='btn btn-primary'  target=\"_blank\">View</a  name='view'> ";
                // echo "<a href='edit.php?id={$row['id']}' class='btn btn-primary'target=\"_blank\">Edit</a> ";
                // echo "<a href='delete.php?id={$row['id']}#delate' class='btn btn-danger' onclick=\"return confirm('Are you sure you want to delete this record?');\" >Delete</a>";
                echo "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='8'>No records found.</td></tr>";
        }


        ?>
    </table>
</body>

</html>