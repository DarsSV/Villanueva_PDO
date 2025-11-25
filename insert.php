<?php
include "db_config.php";

if (isset($_POST['submit'])) {
    
    $first_name = mysqli_real_escape_string($conn, $_POST['first_name']);
    $last_name = mysqli_real_escape_string($conn, $_POST['last_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $specialization = mysqli_real_escape_string($conn, $_POST['specialization']);
    
    $years_experience = (int)$_POST['years_experience']; 
    
    $preffered_language = mysqli_real_escape_string($conn, $_POST['preffered_language']);


    $sql = "INSERT INTO zinger 
            (first_name, last_name, email, specialization, years_experience, preffered_language) 
            VALUES (?, ?, ?, ?, ?, ?)";
    
    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {
       
        mysqli_stmt_bind_param($stmt, "sssisi", 
            $first_name, 
            $last_name, 
            $email, 
            $specialization, 
            $years_experience, 
            $prefferred_language
        );

        if (mysqli_stmt_execute($stmt)) {
            header("Location: view.php?msg=New record created successfully");
            exit(); 
        } else {
            echo "Failed to insert data: " . mysqli_stmt_error($stmt);
        }

        mysqli_stmt_close($stmt);
    } else {
        echo "ERROR: Could not prepare statement: " . mysqli_error($conn);
    }
}

mysqli_close($conn);

?>
