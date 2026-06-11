<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $sql = "INSERT INTO projects (project_name, description, status, start_date, end_date) 
            VALUES (:project_name, :description, :status, :start_date, :end_date)";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':project_name' => $_POST['project_name'],
        ':description' => $_POST['description'],
        ':status' => $_POST['status'],
        ':start_date' => $_POST['start_date'],
        ':end_date' => $_POST['end_date']
    ]);
    
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add New Project</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        .container { max-width: 500px; margin: auto; }
        input, select, textarea { width: 100%; padding: 8px; margin: 5px 0 15px; }
        button { background: green; color: white; padding: 10px 20px; border: none; cursor: pointer; }
        .cancel { background: red; color: white; padding: 10px 20px; text-decoration: none; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Add New Software Project</h1>
        
        <form method="post">
            <label>Project Name:</label>
            <input type="text" name="project_name" required>
            
            <label>Description:</label>
            <textarea name="description" rows="4"></textarea>
            
            <label>Status:</label>
            <select name="status">
                <option value="Planning">Planning</option>
                <option value="In Progress">In Progress</option>
                <option value="Testing">Testing</option>
                <option value="Completed">Completed</option>
            </select>
            
            <label>Start Date:</label>
            <input type="date" name="start_date">
            
            <label>End Date:</label>
            <input type="date" name="end_date">
            
            <button type="submit">Save Project</button>
            <a href="index.php" class="cancel">Cancel</a>
        </form>
    </div>
</body>
</html>