<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <title>species list</title>
</head>
<body>

<?php
require_once '../process.php';
require_once 'process_species.php';

$results = load_filtered_rows();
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

<!-- SIDE NAV *********************************************************************************************************/-->
<div class="col-sm-2">
    <br>
    <div class="row">
        <div class="col-sm-2">
            <a href="../index.php" class="btn btn-info">home</a>
        </div>
    </div>
</div>
<!-- add table -->
<div class="col-sm-8 container">
    <div class="justify-content-center">
        <div class="row">
            <div>
                <label class="h3"><?php get_table_description("species", false); ?></label>
<!--                        strlen(getSitesListString() > 0) || isset($_SESSION["date_filter_applied_spe"])) ?></label>-->
            </div>
        </div>
        <table class="table">
            <thead>
            <tr>
                <th>
                    <a href="species.php?<?php echo(update_parameters(array('order_by' => 'binomial', 'order' =>
                        (($order == 'desc') ? 'asc' : 'desc')))) ?>">Binomial</a>
                </th>
                <th>
                    <a href="species.php?<?php echo(update_parameters(array('order_by' => 'category_id', 'order' =>
                        (($order == 'desc') ? 'asc' : 'desc')))) ?>">Category</a>
                </th>
                <th>
                    <a href="species.php?<?php echo(update_parameters(array('order_by' => 'observations', 'order' =>
                        (($order == 'desc') ? 'asc' : 'desc')))) ?>">Observations</a>
                </th>
            </tr>
            </thead>
            <?php foreach ($results as $row) { ?>
                <tr>
                    <td>
                        <a href="species_s.php?species_id=<?php echo $row['ID']; ?>"><?php echo $row['BINOMIAL']; ?></a>
                    </td>
                    <td>
                        <a href="../categories/category.php?category_id=<?php echo $row['CATEGORY_ID']; ?>"><?php echo getCategoryName($row['CATEGORY_ID']); ?></a>
                    </td>
                    <td><?php echo $row['OBS_COUNT']; ?></td>
                </tr>
            <?php } ?>
        </table>
        <!-- PAGE NAVIGATION *************************************************************************************** -->
        <?php if (ceil($total_pages / $num_results_on_page) > 0): ?>
            <ul class="pagination">
                <?php
                build_pagination_link("species.php", 1, 'first');
                if ($page > 1):
                    build_pagination_link("species.php", $page - 1, 'prev');
                    build_pagination_link("species.php", $page - 1, $page - 1);
                endif;
                build_pagination_link("species.php", $page, $page);
                if ($page < ceil($total_pages / $num_results_on_page)):
                    build_pagination_link("species.php", $page + 1, $page + 1);
                    build_pagination_link("species.php", $page + 1, 'next');
                endif;
                $last = ceil($total_pages / $num_results_on_page);
                build_pagination_link("species.php", $last, 'last') ?>
            </ul>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
