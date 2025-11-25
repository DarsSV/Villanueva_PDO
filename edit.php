<?php
require_once 'db_config.php';

if (!isset($_GET['id'])) {
    header("Location: index.php?msg=" . urlencode("Error: No ID provided for editing."));
    exit();
}

$id = intval($_GET['id']);

$sql_select = "SELECT * FROM zinger WHERE id = ?";
$stmt_select = mysqli_prepare($conn, $sql_select);

if ($stmt_select) {
    mysqli_stmt_bind_param($stmt_select, "i", $id);
    mysqli_stmt_execute($stmt_select);
    $result = mysqli_stmt_get_result($stmt_select);

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
    } else {
        header("Location: index.php?msg=" . urlencode("Error: Record not found."));
        exit();
    }
    mysqli_stmt_close($stmt_select);
} else {
    die("Error preparing select statement: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Zinger Record</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px; }
        .container { max-width: 600px; margin: auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h2 { text-align: center; color: #333; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"], input[type="email"], select {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }
        input[type="submit"], a.cancel-btn {
            background-color: #28a745;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            text-decoration: none;
            display: inline-block;
            margin-right: 10px;
        }
        input[type="submit"]:hover { background-color: #1e7e34; }
        a.cancel-btn { background-color: #6c757d; }
        a.cancel-btn:hover { background-color: #5a6268; }
    </style>
</head>
<body>

<div class="container">
    <h2>Edit Employee Record (ID: <?php echo $id; ?>)</h2>
    <form action="update.php" method="POST">
        
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($row['id']); ?>">

        <label for="first_name">First Name:</label>
        <input type="text" id="first_name" name="first_name" value="<?php echo htmlspecialchars($row['first_name']); ?>" required>

        <label for="last_name">Last Name:</label>
        <input type="text" id="last_name" name="last_name" value="<?php echo htmlspecialchars($row['last_name']); ?>" required>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($row['email']); ?>" required>

        <label for="specialization">Specialization:</label>
        <input type="text" id="specialization" name="specialization" value="<?php echo htmlspecialchars($row['specialization']); ?>">

        <label for="years_experience">Years of Experience:</label>
        <input type="text" id="years_experience" name="years_experience" value="<?php echo htmlspecialchars($row['years_experience']); ?>">
        
        <label for="preffered_language">Preferred Language:</label>
        <select id="preffered_language" name="preffered_language" required>
            <?php $current_lang = $row['preffered_language']; ?>
            <option value="PHP" <?php if ($current_lang == 'PHP') echo 'selected'; ?>>PHP</option>
            <option value="Python" <?php if ($current_lang == 'Python') echo 'selected'; ?>>Python</option>
            <option value="JavaScript" <?php if ($current_lang == 'JavaScript') echo 'selected'; ?>>JavaScript</option>
            <option value="Java" <?php if ($current_lang == 'Java') echo 'selected'; ?>>Java</option>
            <option value="C#" <?php if ($current_lang == 'C#') echo 'selected'; ?>>C#</option>
            <option value="" <?php if (empty($current_lang)) echo 'selected'; ?>>-- Select Language --</option>
        </select>
        
        <input type="submit" name="submit" value="Update Record">
        <a href="index.php" class="cancel-btn">Cancel</a>
    </form>
</div>

</body>
</html>