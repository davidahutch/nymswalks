<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <title>NYMS Recorded Walk Data - Category</title>
</head>

<body>
<?php
require_once '../process.php';
require_once 'process_category.php';

$category_data = load_category_data();
$species = load_species();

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
            <p class="navbar-brand">NYMS Recorded Walk Data - Category</p>
        </div>
    </div>
</nav>

<!--** SIDE NAV *******************************************************************************************************/-->
<div class="col-sm-2">
    <br>
    <div class="col-sm-2">
        <div class="col-sm-3">
            <a href="../index.php">home</a>
        </div>
    </div>
</div>
<!--** FORM *******************************************************************************************************/-->
<div class="col-sm-8 container">
    <div class="row">
        <div>
            <label class="h3"><?php echo $category_data['NAME'] ?></label>
        </div>
    </div>
    <br>
    <div class="justify-content-center">
        <div class="row">
            <div>
                <label class="h4"><?php get_table_description("species", false) ?></label>
            </div>
        </div>
        <table class="table">
            <thead>
            <tr>
                <th>
                    <a href="category.php?<?php echo(update_parameters(array('order_by' => 'binomial', 'order' =>
                        (($order == 'desc') ? 'asc' : 'desc')))) ?>">Name</a>
                </th>
            </tr>
            </thead>
            <?php foreach ($species as $species_s) { ?>
            <tr>
                <td><a href="../species/species_s.php?species_id=<?php echo $species_s['ID']; ?>"><?php echo $species_s['BINOMIAL']; ?></a></td>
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
