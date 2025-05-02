<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <title>NYMS Recorded Walk Data - Area</title>
</head>

<body>
<?php
require_once '../process.php';
require_once 'process_area.php';

$area_data = load_area_data();
$sites = load_sites();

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
            <p class="navbar-brand">NYMS Recorded Walk Data - Area</p>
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

<!--** FORM *******************************************************************************************************/-->
<div class="col-sm-8 container">
    <div class="row">
        <div>
            <label class="h3"><?php echo $area_data['NAME'] ?></label>
        </div>
    </div>
    <br>
    <div class="justify-content-center">
        <div class="row">
            <div>
                <label class="h4"><?php get_table_description("sites", false) ?></label>
            </div>
        </div>
        <table class="table">
            <thead>
            <tr>
                <th>
                    <a href="site.php?<?php echo(update_parameters(array('order_by' => 'name', 'order' =>
                        (($order == 'desc') ? 'asc' : 'desc')))) ?>">Name</a>
                </th>
            </tr>
            </thead>
            <?php foreach ($sites as $site) { ?>
            <tr>
                <td><a href="../sites/site.php?site_id=<?php echo $site['ID']; ?>"><?php echo $site['NAME']; ?></a></td>
                <?php } ?>
        </table>
        <!-- PAGE NAVIGATION *************************************************************************************** -->
        <?php if (ceil($total_pages / $num_results_on_page) > 0): ?>
            <ul class="pagination">
                <?php
                build_pagination_link("site.php", 1, 'first');
                if ($page > 1):
                    build_pagination_link("site.php", $page - 1, 'prev');
                    build_pagination_link("site.php", $page - 1, $page - 1);
                endif;
                build_pagination_link("site.php", $page, $page);
                if ($page < ceil($total_pages / $num_results_on_page)):
                    build_pagination_link("site.php", $page + 1, $page + 1);
                    build_pagination_link("site.php", $page + 1, 'next');
                endif;
                $last = ceil($total_pages / $num_results_on_page);
                build_pagination_link("site.php", $last, 'last') ?>
            </ul>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
