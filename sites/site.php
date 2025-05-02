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
require_once 'process_site.php';

$site_data = load_site_data();
$walks = load_walks();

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
            <p class="navbar-brand">NYMS Recorded Walk Data - Site</p>
        </div>
    </div>
</nav>

<!--** SIDE NAV *******************************************************************************************************/-->
<div class="col-sm-2">
    <br>
    <div class="row">
        <div class="row">
            <span class="col-sm-1"></span>
            <p class="col-sm-16">filter by date:</p>
        </div>
        <form method="POST">
            <div class="form-group">
                <div class="row">
                    <label for="all_dates">all dates</label>
                    <input class="col-sm-3" type="radio" name="date_filter" id="all_dates" value="all_dates"
                        <?php echo(get_checked_value('date_filter', 'all_dates', true)); ?>
                           onClick="submit();"/>
                </div>
                <div class="row">
                    <label for="selected_dates">selected dates</label>
                    <input class="col-sm-3" type="radio" name="date_filter" id="selected_dates" value="selected_dates"
                        <?php echo(get_checked_value('date_filter', 'selected_dates', false)); ?>
                           onClick="submit();"/>
                </div>
            </div>
        </form>
        <!-- dates selection form -->
        <?php if (isset($_SESSION['date_filter']) && $_SESSION['date_filter'] == 'selected_dates') { ?>
            <form>
                <div class="form-group">
                    <div class="row h-25">
                        <label class="col-sm-3 text-right" for="from_date">from:</label>
                        <input type="date" id="from_date" name="from_date"
                               style="width: 150px; height: 24px; padding: 0px;"
                               value=<?php if (isset($_SESSION['from_date'])) {
                                   echo($_SESSION['from_date']);
                               } ?> class="col-sm-7 form-control">
                    </div>
                </div>
                <div class="form-group">
                    <div class="row h-25">
                        <label class="col-sm-3 text-right" for="to_date">to:</label>
                        <input type="date" id="to_date" name="to_date"
                               style="width: 150px; height: 24px; padding: 0px;"
                               value=<?php if (isset($_SESSION['to_date'])) {
                                   echo($_SESSION['to_date']);
                               } ?> class="col-sm-7 form-control">
                    </div>
                </div>
                <div class="form-group">
                    <div class="row h-25">
                        <span class="col-sm-1"></span>
                        <button type="submit" class="col-sm-3 btn btn-light">apply</button>
                    </div>
                </div>
            </form>
        <?php } ?>
    </div>
    <br><br>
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
            <label class="h3"><?php echo $site_data['NAME'] ?></label>
        </div>
    </div>
    <br>
    <div class="justify-content-center">
        <div class="row">
            <div>
                <label class="h4"><?php get_table_description("walks", false) ?></label>
            </div>
        </div>
        <table class="table">
            <thead>
            <tr>
                <th>
                    <a href="site.php?<?php echo(update_parameters(array('order_by' => 'name', 'order' =>
                        (($order == 'desc') ? 'asc' : 'desc')))) ?>">Name</a>
                </th>
                <th>
                    <a href="site.php?<?php echo(update_parameters(array('order_by' => 'date', 'order' =>
                        (($order == 'desc') ? 'asc' : 'desc')))) ?>">Date</a>
                </th>
            </tr>
            </thead>
            <?php foreach ($walks

            as $walk) { ?>
            <tr>
                <td><a href="../walks/walk.php?walk_id=<?php echo $walk['ID']; ?>"><?php echo $walk['NAME']; ?></a></td>
                <td><?php echo $walk['DATE'] ?></td>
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
