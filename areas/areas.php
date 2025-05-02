<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <title>NYMS Recorded Walk Data - Areas</title>
</head>

<body>

<?php
require_once 'process_areas.php';
$result = load_filtered_rows();

/** NOTIFICATION AREA *************************************************************************************************/
if (isset($_SESSION['message'])): ?>
    <div class="alert alert-<?= $_SESSION['msg_type'] ?>">
        <?php
        echo $_SESSION['message'];
        unset($_SESSION['message']);
        ?>
    </div>
<?php endif;
?>
<nav class="navbar navbar-inverse">
    <div class="container-fluid">
        <div class="navbar-header">
            <p class="navbar-brand">NYMS Recorded Walk Data - Areas</p>
        </div>
    </div>
</nav>

<!--** SIDE NAV *******************************************************************************************************/-->
<div class="col-sm-2">
    <br>
    <div class="col-sm-3">
        <a href="../index.php">home</a>
    </div>
</div>

<!-- TABLE *************************************************************************************************************/-->
<div class="col-sm-8 container">
    <div class="justify-content-center">
        <div class="row">
            <div>
                <label class="h3"><?php get_table_description("areas", false) ?></label>
            </div>
        </div>
        <table class="table">
            <thead>
            <tr>
                <th>Name</th>
            </tr>
            </thead>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><a href="area.php?area_id=<?php echo $row['ID']; ?>"><?php echo $row['NAME']; ?></a></td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>
</div>
</body>
</html>
