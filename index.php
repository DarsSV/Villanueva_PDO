<?php
require_once 'db_config.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zinger Records Management</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #f4f4f4; }
        .container { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h2 { text-align: center; color: #333; }
        .btn-add { display: inline-block; padding: 10px 15px; background-color: #007bff; color: white; text-decoration: none; border-radius: 5px; margin-bottom: 20px; }
        .btn-add:hover { background-color: #0056b3; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #343a40; color: white; }
        .action-links a { margin-right: 10px; text-decoration: none; }
        .success-msg { background-color: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 15px; border: 1px solid #c3e6cb; }
        .btn-delete { color: #dc3545; }
        .btn-edit { color: #ffc107; }
    </style>
</head>
<body>

<div class="container">
    <h2>Zinger Employee Records</h2>
    
    <?php
    if (isset($_GET['msg'])) {
        echo '<div class="success-msg">' . htmlspecialchars($_GET['msg']) . '</div>';
    }
    ?>

    <a href="form.html" class="btn-add">➕ Add New Record</a>

    $sql = "SELECT * FROM zinger"; // Select all columns from the 'zinger' table
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        // Start the HTML table structure
        echo "<table>";
        echo "<thead><tr>
                <th>ID</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Email</th>
                <th>Specialization</th>
                <th>Experience (Years)</th>
                <th>Language</th>
                <th>Date Added</th>
                <th>Actions</th>
              </tr></thead>";
        echo "<tbody>";

        // Loop through the result set and output each row
        while($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row["id"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["first_name"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["last_name"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["email"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["specialization"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["years_experience"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["preferred_language"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["date_added"]) . "</td>";
            
            // Action links for each record
            echo '<td class="action-links">';
            echo '<a href="edit.php?id=' . $row['id'] . '" class="btn-edit">Edit</a>'; // Link to an edit script (which we haven't written yet)
            echo '<a href="delete.php?id=' . $row['id'] . '" class="btn-delete" onclick="return confirm(\'Are you sure you want to delete this record?\')">Delete</a>'; // Link to delete.php
            echo '</td>';
            
            echo "</tr>";
        }
        
        // Close the HTML table body and table
        echo "</tbody>";
        echo "</table>";
        
    } else {
        echo "<p>No records found in the 'zinger' table. Click the button above to add one!</p>";
    }
    
    // Free the result set
    mysqli_free_result($result);

    // Close the connection
    mysqli_close($conn);
    ?>
</div>

</body>
</html>