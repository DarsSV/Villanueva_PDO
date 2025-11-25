<?php
require_once 'db_config.php';

if (isset($_POST['submit'])) {
    
    $id = intval($_POST['id']);
    $first_name = mysqli_real_escape_string($conn, $_POST['first_name']);
    $last_name = mysqli_real_escape_string($conn, $_POST['last_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $specialization = mysqli_real_escape_string($conn, $_POST['specialization']);
    $years_experience = (int)$_POST['years_experience']; 
    $preferred_language = mysqli_real_escape_string($conn, $_POST['preffered_language']);

    $sql = "UPDATE zinger SET
            first_name = ?,
            last_name = ?,
            email = ?,
            specialization = ?,
            years_experience = ?,
            preffered_language = ?
            WHERE id = ?";
    
    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {
       
        mysqli_stmt_bind_param($stmt, "sssissi", 
            $first_name, 
            $last_name, 
            $email, 
            $specialization, 
            $years_experience, 
            $preferred_language,
            $id 
        );

        if (mysqli_stmt_execute($stmt)) {
            header("Location: index.php?msg=" . urlencode("Record updated successfully."));
            exit(); 
        } else {
            $error_msg = "Failed to update record: " . mysqli_stmt_error($stmt);
            mysqli_stmt_close($stmt);
            mysqli_close($conn);
            die($error_msg);
        }

        mysqli_stmt_close($stmt);
    } else {
        $error_msg = "ERROR: Could not prepare statement: " . mysqli_error($conn);
        mysqli_close($conn);
        die($error_msg);
    }
} else {
    header("Location: index.php");
    exit();
}
mysqli_close($conn);
?>