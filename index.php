<?php
require_once 'config.php';

// Fetch all projects
$sql = "SELECT * FROM projects ORDER BY created_at DESC";
$stmt = $pdo->query($sql);
$projects = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Software Project Tracking System</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        .container { max-width: 1200px; margin: auto; }
        h1 { color: #333; text-align: center; }
        .search-box { text-align: center; margin: 20px 0; }
        .search-box input { padding: 8px; width: 300px; }
        .search-box button { padding: 8px 15px; background: blue; color: white; border: none; cursor: pointer; }
        .btn-add { background: green; color: white; padding: 10px 15px; text-decoration: none; display: inline-block; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background: blue; color: white; padding: 10px; }
        td { padding: 10px; border: 1px solid #ddd; }
        .status { padding: 3px 8px; border-radius: 4px; font-weight: bold; }
        .status.Planning { background: orange; }
        .status.InProgress { background: skyblue; }
        .status.Testing { background: purple; color: white; }
        .status.Completed { background: green; color: white; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Software Project Tracking System</h1>
        
        <!-- Search Form -->
        <div class="search-box">
            <form action="search.php" method="get">
                <input type="text" name="search" placeholder="Search by project name..." required>
                <button type="submit">Search</button>
            </form>
        </div>
        
        <a href="add_project.php" class="btn-add">+ Add New Project</a>
        
        <!-- Display Projects Table -->
        <h2>All Projects</h2>
        <table>
            <thead>
                <tr>
                   <th>ID</th><th>Project Name</th><th>Description</th><th>Status</th><th>Start Date</th><th>End Date</th><th>Action</th>                </tr>
            </thead>
            <tbody>
                <?php if (count($projects) > 0): ?>
                    <?php foreach ($projects as $project): ?>
                        <tr>
                            <td><?= $project['id'] ?></td>
                            <td><?= htmlspecialchars($project['project_name']) ?></td>
                            <td><?= htmlspecialchars($project['description']) ?></td>
                            <td>
                                <span class="status <?= str_replace(' ', '', $project['status']) ?>">
                                    <?= $project['status'] ?>
                                </span>
                            </td>
                            <td><?= $project['start_date'] ?? '-' ?></td>
                            <td><?= $project['end_date'] ?? '-' ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6">No projects found. Click "Add New Project" to get started.</td>
<td><?= $project['id'] ?></td>
<td><?= htmlspecialchars($project['project_name']) ?></td>
<td><?= htmlspecialchars($project['description']) ?></td>
<td><span class="status <?= str_replace(' ', '', $project['status']) ?>"><?= $project['status'] ?></span></td>
<td><?= $project['start_date'] ?? '-' ?></td>
<td><?= $project['end_date'] ?? '-' ?></td>
<td><a href="delete_project.php?id=<?= $project['id'] ?>" onclick="return confirm('Are you sure?')">Delete</a></td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>