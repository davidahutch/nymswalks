<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <title>NYMS Recorded Walk Data - Categories</title>
</head>

<body>
<?php
require_once 'process_categories.php';
$categories = load_categories();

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
            <p class="navbar-brand">NYMS Recorded Walk Data - Categories</p>
        </div>
    </div>
</nav>

<!-- SIDE NAV *********************************************************************************************************/-->
<div class="col-sm-2">
    <br>
    <div class="row">
        <div class="col-sm-2">
            <a href="../index.php">home</a>
        </div>
    </div>
</div>

<!-- TABLE *************************************************************************************************************/-->
<div class="col-sm-8 container">
    <div class="justify-content-center">
        <div class="row">
            <div>
                <label class="h3"><?php get_table_description("categories", false) ?></label>
            </div>
        </div>
        <table class="table">
            <thead>
            <tr>
                <th>
                    <a href="categories.php?<?php echo(update_parameters(array('order_by' => 'name', 'order' =>
                        (($order == 'desc') ? 'asc' : 'desc')))) ?>">Name</a>
                </th>
            </tr>
            </thead>
            <?php while ($row = $categories->fetch_assoc()): ?>
                <tr>
                    <td><a href="category.php?category_id=<?php echo $row['ID']; ?>"><?php echo $row['NAME']; ?></a></td>
                </tr>
            <?php endwhile; ?>
        </table>
        <!-- pagination -->
        <?php if (ceil($total_pages / $num_results_on_page) > 0): ?>
            <ul class="pagination">
                <!-- link for first page -->
                <li class="page-item"><a href="categories.php?page=1">first</a></li>
                <!-- links for "previous" and the previous page if not on page 1 -->
                <?php if ($page > 1): ?>
                    <li class="page-item"><a href="categories.php?page=<?php echo $page - 1 ?>">&laquo;</a></li>
                    <li class="page-item"><a class="page-link" href="categories.php?page=<?php echo $page - 1 ?>">
                            <?php echo $page - 1 ?></a></li>
                <?php endif; ?>
                <!-- active page link with hilight -->
                <li class="page-item active"><a class="page-link" href="categories.php?page=<?php echo $page ?>">
                        <?php echo $page ?></a></li>
                <!-- link for "next" and the next page if not on last page -->
                <?php if ($page < ceil($total_pages / $num_results_on_page)): ?>
                    <li class="page-item"><a class="page-link" href="categories.php?page=<?php echo $page + 1 ?>">
                            <?php echo $page + 1 ?></a></li>
                    <li class="next"><a href="categories.php?page=<?php echo $page + 1 ?>">
                            &raquo;</a></li>
                <?php endif; ?>
                <!-- link for last page -->
                <li class="page-item"><a class="page-link" href="categories.php?page=<?php echo ceil($total_pages / $num_results_on_page) ?>">
                        last</a></li>
            </ul>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
