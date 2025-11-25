<?php
include "db_config.php";

if (isset($_GET['id'])) {
    
    $id = intval($_GET['id']);
    
   
    $sql = "DELETE FROM zinger WHERE id = ?";
    
    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {
        
        mysqli_stmt_bind_param($stmt, "i", $id);

        if (mysqli_stmt_execute($stmt)) {
            if (mysqli_stmt_affected_rows($stmt) > 0) {
                $msg = "Record deleted successfully.";
            } else {
                $msg = "Error: No record found with ID " . $id;
            }
            
            mysqli_stmt_close($stmt);
            
            mysqli_close($conn);

  
            header("Location: index.php?msg=" . urlencode($msg));
            exit(); 
            
        } else {
            $error_msg = "Failed to delete record: " . mysqli_stmt_error($stmt);
            mysqli_stmt_close($stmt);
            mysqli_close($conn);
            die($error_msg);
        }

    } else {
        $error_msg = "Failed to prepare statement: " . mysqli_error($conn);
        mysqli_close($conn);
        die($error_msg);
    }
} else {
    header("Location: index.php?msg=" . urlencode("Error: Missing ID parameter."));
    exit();
}
?>