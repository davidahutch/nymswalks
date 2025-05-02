<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <title>NYMS Recorded Walk Data</title>
</head>
<body>

<?php require_once 'process.php'; ?>

<?php
$mysqli = new mysqli('localhost', 'root', '', 'walkie') or die(mysqli_connect_error($mysqli));
$tables = array('areas', 'sites', 'categories', 'species', 'walks', 'observations');
?>

<nav class="navbar navbar-inverse">
    <div class="container-fluid">
        <div class="navbar-header">
            <p class="navbar-brand">NYMS Recorded Walk Data</p>
        </div>
    </div>
</nav>

<!-- SIDE NAV *********************************************************************************************************/-->
<div class="col-sm-2">
    <br>
    <div class="row p-20">
        <div class="row">
            <span class="col-sm-1"></span>
            <p class="h4 col-sm-8">database tables:</p>
            <br>
            <?php foreach ($tables as $table): ?>
            <br>
                <span class="col-sm-1"></span>
                <a href="index.php?edit=<?php echo $table; ?>" class="col-sm-8"><?php echo $table; ?></a>
                <?php endforeach; ?>
        </div>
    </div>
    <br><br>
    <div class="row p-20">
        <div class="row">
            <span class="col-sm-1"></span>
            <p class="h4 col-sm-8">stored queries:</p>
            <br>

        </div>
    </div>
</div>

<div class="col-sm-8 container">
    <div class="justify-content-center">
        <br><br><br>
        <p>NYMS Recorded Walk Data provides read-only access to species observation data recorded during NYMS walks dating
        from 2010. </p><br>
        <p>You can open filtered data views based on the database tables listed on the upper left or execute stored
        queries using the methods listed on the lower left.
        </p>
    </div>
</div>

