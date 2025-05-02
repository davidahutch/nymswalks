<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <title>Document</title>
</head>
<body>

<?php require_once 'process.php'; ?>

<?php
$mysqli = new mysqli('localhost', 'root', '', 'walkie') or die(mysqli_connect_error($mysqli));
$tables = array('areas', 'sites', 'categories', 'species', 'walks', 'observations');
?>
<div class="container">
    <div class="justify-content-center">
        <table class="table">
            <thead>
            <tr>
                <th>Table</th>
                <th colspan="2">Actions</th>
            </tr>
            </thead>
            <?php foreach ($tables as $table): ?>
            <tr>
                <td><?php echo $table; ?></td>
                <td><a href="index.php?edit=<?php echo $table; ?>" class="btn btn-info">Edit</a></td>
                <?php endforeach; ?>
        </table>
    </div>
    <td><a href="templ.php">template?</a></td>
</div>
</body>