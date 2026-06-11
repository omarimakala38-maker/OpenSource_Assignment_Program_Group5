<?php
require_once 'config.php';

$searchTerm = $_GET['search'] ?? '';
$searchTermWithWildcard = '%' . $searchTerm . '%';

$sql = "SELECT * FROM projects WHERE project_name LIKE :search ORDER BY created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute([':search' => $searchTermWithWildcard]);
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Search Results</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        .container { max-width: 1200px; margin: auto; }
        h1 { color: #333; }
        .search-info { background: #f0f0f0; padding: 10px; margin: 20px 0; border-radius: 5px; }
        .btn-back { background: gray; color: white; padding: 10px 15px; text-decoration: none; display: inline-block; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background: blue; color: white; padding: 10px; }
        td { padding: 10px; border: 1px solid #ddd; }
        .status { padding: 3px 8px; border-radius: 4px; font-weight: bold; }
        .status.Planning { background: orange; }
        .status.InProgress { background: skyblue; }
        .status.Testing { background: purple; color: white; }
        .status.Completed { background: green; color: white; }
        .no-results { background: #ffcccc; padding: 20px; text-align: center; border-radius: 5px; margin-top: 20px; }
        .no-results a { color: blue; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Search Results</h1>
        
        <div class="search-info">
            <p><strong>Search term:</strong> <?= htmlspecialchars($_GET['search'] ?? '') ?></p>
            <p><strong>Projects found:</strong> <?= count($results) ?></p>
        </div>
        
        <a href="index.php" class="btn-back">← Back to All Projects</a>
        
        <?php if (count($results) > 0): ?>
            <table border="1" cellpadding="10" cellspacing="0">
                <thead>
                    <tr>
                        <th>Project Name</th>
                        <th>Description</th>
                        <th>Status</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($results as $project): ?>
                        <tr>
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
                </tbody>
            </table>
        <?php else: ?>
            <div class="no-results">
                <p>❌ No projects found with name containing: <strong><?= htmlspecialchars($searchTerm) ?></strong></p>
                <p><a href="add_project.php">Click here to add a new project</a></p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>