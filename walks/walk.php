<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <!--    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.1/jquery.min.js"></script>-->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
            integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <title>walk</title>
</head>

<body>
<?php
require_once '../process.php';
require_once 'process_walk.php';

$walk_data = load_walk_data();
$observations = load_observations();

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
            <p class="navbar-brand">WALKIE</p>
        </div>
    </div>
</nav>

<!--** SIDE NAV *******************************************************************************************************/-->
<div class="col-sm-2">
    <div class="col-sm-3">
        <a href="../index.php" class="btn btn-info">home</a>
    </div>
</div>

<!--** FORM *******************************************************************************************************/-->
<div class="col-sm-8 container">
    <div class="row">
        <div>
            <label class="h3"><?php echo $walk_data['NAME'] ?></label>
        </div>
    </div>
    <br>
    <div class="justify-content-center">
        <div class="row">
            <div>
                <label class="h4"><?php get_table_description("observations", false) ?></label>
            </div>
        </div>
        <!-- table -->
        <table class="table">
            <thead>
            <tr>
                <th>Species Name</th>
                <th>Total Occurences in <?php echo substr($walk_data['NAME'], 0, strpos($walk_data['NAME'], " - ")) ?></th>
                <th>Total Occurences near <?php echo date("M d", strtotime($walk_data['DATE'])) ?> (all sites)</th>
            </tr>
            </thead>
            <?php foreach ($observations as $observation) { ?>
                <tr>
                    <td><a href="../species/species_s.php?species_id=<?php echo $observation['ID'] ?>"><?php echo $observation['SPECIES_NAME'] ?></a></td>
                    <td><?php echo "     " . $observation['IN_SITE'] ?></td>
                    <td><?php echo "     " .$observation['NEAR_DATE'] ?></td>
<!--                    <td>--><?php //echo get_near_date_occurrence_count($walk_data['DATE'], $observation['ID']) ?><!--</td>-->
                </tr>
            <?php } ?>
        </table>
        <!-- PAGE NAVIGATION *************************************************************************************** -->
        <?php if (ceil($total_pages / $num_results_on_page) > 0): ?>
            <ul class="pagination">
                <?php
                build_pagination_link("walk.php", 1, 'first');
                if ($page > 1):
                    build_pagination_link("walk.php", $page - 1, 'prev');
                    build_pagination_link("walk.php", $page - 1, $page - 1);
                endif;
                build_pagination_link("walk.php", $page, $page);
                if ($page < ceil($total_pages / $num_results_on_page)):
                    build_pagination_link("walk.php", $page + 1, $page + 1);
                    build_pagination_link("walk.php", $page + 1, 'next');
                endif;
                $last = ceil($total_pages / $num_results_on_page);
                build_pagination_link("walk.php", $last, 'last') ?>
            </ul>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
