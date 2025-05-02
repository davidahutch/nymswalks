<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <!--    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.1/jquery.min.js"></script>-->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
            integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <title>walks</title>
</head>

<script>
    var add_site = function (selected_site) {
        selectElement =
            document.querySelector('#site_select');
        output = selectElement.value;
        $.post("process_walks.php",
            {selected_site_walks: output},
            function (data, status) {
                $("#sites").empty().append(data);
            }
        )
    };
    var apply_date_filter = function () {
        $.post("process_walks.php",
            "date_filter_applied_walks",
            null
        )
    };
</script>

<body>
<?php
require_once '../process.php';
require_once 'process_walks.php';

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
            <p class="navbar-brand">WALKIE</p>
        </div>
    </div>
</nav>

<!-- SIDE NAV *********************************************************************************************************/-->
<div class="col-sm-2">
    <br>
    <div class="row p-20">
        <div class="row">
            <span class="col-sm-1"></span>
            <p class="col-sm-16">filter by site:</p>
        </div>
        <form method="POST">
            <div class="form-group">
                <div class="row">
                    <label for="all_sites_walks">all sites</label>
                    <input class="col-sm-3" type="radio" name="site_filter_walks" id="all_sites_walks" value="all_sites_walks"
                        <?php echo(get_checked_value('site_filter_walks', 'all_sites_walks', true)); ?>
                           onClick="submit();"/>
                </div>
                <div class="row">
                    <label for="selected_sites_walks">selected sites</label>
                    <input class="col-sm-3" type="radio" name="site_filter_walks" id="selected_sites_walks" value="selected_sites_walks"
                        <?php echo(get_checked_value('site_filter_walks', 'selected_sites_walks', false)); ?>
                           onClick="submit();"/>
                </div>
            </div>
        </form>
        <!-- sites selection form -->
        <?php if (isset($_SESSION['site_filter_walks']) && $_SESSION['site_filter_walks'] == 'selected_sites_walks') { ?>
            <form action="process_walks.php" method="post">
                <div class="form-group">
                    <div class="row h-25">
                        <label for="site_select" class="col-sm-3 text-right">add:</label>
                        <select name="site_select" id="site_select" style="width: 150px; height: 24px; padding: 0px;"
                                class="col-sm-7 form-control" onchange="add_site()">
                            <option value=""> -- select a site --</option>
                            <?php
                            foreach (getSitesList() as $site):
                                echo '<option value="' . $site['ID'] . '">' . $site['NAME'] . '</option>';
                            endforeach;
                            ?>
                        </select>
                    </div>
                </div>
                <!-- selected sites -->
                <div class="form-group">
                    <div class="row h-25">
                        <span class="col-sm-1"></span>
                        <div id="sites" class="col-sm-9">
                            <?php if (isset($_SESSION['selected_sites_walks'])) {
                                echo preg_replace("/\s*,/", ",", getSitesListString());
                            }
                            ?>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <div class="row h-25">
                        <span class="col-sm-1"></span>
                        <button type="submit" class="col-sm-3 btn btn-light" name="save_sites_walks">apply</button>
                    </div>
                </div>
            </form>
        <?php } ?>
    </div>
    <br><br>
    <!-- date selection -->
    <div class="row">
        <div class="row">
            <span class="col-sm-1"></span>
            <p class="col-sm-16">filter by date:</p>
        </div>
        <form method="POST">
            <div class="form-group">
                <div class="row">
                    <label for="all_dates_walks">all dates</label>
                    <input class="col-sm-3" type="radio" name="date_filter_walks" id="all_dates_walks" value="all_dates_walks"
                        <?php echo(get_checked_value('date_filter_walks', 'all_dates_walks', true)); ?>
                           onClick="submit();"/>
                </div>
                <div class="row">
                    <label for="selected_dates">selected dates</label>
                    <input class="col-sm-3" type="radio" name="date_filter_walks" id="selected_dates_walks"
                           value="selected_dates_walks"
                        <?php echo(get_checked_value('date_filter_walks', 'selected_dates_walks', false)); ?>
                           onClick="submit();"/>
                </div>
            </div>
        </form>
        <!-- dates selection form -->
        <?php if (isset($_SESSION['date_filter_walks']) && $_SESSION['date_filter_walks'] == 'selected_dates_walks') {
            $from_date_value = (isset($_SESSION['from_date_walks'])) ? $_SESSION['from_date_walks'] : date("Y-m-d");
            $to_date_value = (isset($_SESSION['to_date_walks'])) ? $_SESSION['to_date_walks'] : date("Y-m-d"); ?>
            <form>
                <div class="form-group">
                    <div class="row h-25">
                        <label class="col-sm-3 text-right" for="from_date_walks">from:</label>
                        <input type="date" id="from_date_walks" name="from_date_walks"
                               style="width: 150px; height: 24px; padding: 0px;"
                               value=<?php echo $from_date_value; ?>
                               class="col-sm-7 form-control">
                    </div>
                </div>
                <div class="form-group">
                    <div class="row h-25">
                        <label class="col-sm-3 text-right" for="to_date_walks">to:</label>
                        <input type="date" id="to_date_walks" name="to_date_walks"
                               style="width: 150px; height: 24px; padding: 0px;"
                               value=<?php echo $to_date_value; ?>
                               class="col-sm-7 form-control">
                    </div>
                </div>
                <div class="form-group">
                    <div class="row h-25">
                        <span class="col-sm-1"></span>
                        <button type="submit" class="col-sm-3 btn btn-light" onclick="apply_date_filter()">apply
                        </button>
                    </div>
                </div>
            </form>
        <?php } ?>
    </div>
    <br><br>
    <div class="row">
        <div class="col-sm-2">
            <a href="../index.php" class="btn btn-info">home</a>
        </div>
    </div>
</div>
<!-- TABLE *************************************************************************************************************/-->
<div class="col-sm-8 container">
    <div class="justify-content-center">
        <div class="row">
            <div>
                <label class="h3"><?php get_table_description("walks",
                        strlen(getSitesListString() > 0) || isset($_SESSION["date_filter_applied_walks"])) ?></label>
            </div>
        </div>
        <table class="table">
            <thead>
            <tr>
                <th>
                    <a href="walks.php?<?php echo(update_parameters(array('order_by' => 'name', 'order' =>
                        (($order == 'desc') ? 'asc' : 'desc')))) ?>">Name</a>
                </th>
                <th>
                    <a href="walks.php?<?php echo(update_parameters(array('order_by' => 'site_id', 'order' =>
                        (($order == 'desc') ? 'asc' : 'desc')))) ?>">Site
                </th>
                <th>
                    <a href="walks.php?<?php echo(update_parameters(array('order_by' => 'date', 'order' =>
                        (($order == 'desc') ? 'asc' : 'desc')))) ?>">Date
                </th>
                <th>Notes</th>
            </tr>
            </thead>
            <form method='POST'>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <!-- add data fields -->
                        <td><a href="walk.php?walk_id=<?php echo $row['ID']; ?>"><?php echo $row['NAME']; ?></a></td>
                        <td><?php echo getSiteName($row['SITE_ID']); ?></td>
                        <td><?php echo $row['DATE']; ?></td>
                        <td><?php echo $row['NOTES']; ?></td>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </form>
        </table>
        <!-- PAGE NAVIGATION *************************************************************************************** -->
        <?php if (ceil($total_pages / $num_results_on_page) > 0): ?>
            <ul class="pagination">
                <?php
                build_pagination_link("walks.php", 1, 'first');
                if ($page > 1):
                    build_pagination_link("walks.php", $page - 1, 'prev');
                    build_pagination_link("walks.php", $page - 1, $page - 1);
                endif;
                build_pagination_link("walks.php", $page, $page);
                if ($page < ceil($total_pages / $num_results_on_page)):
                    build_pagination_link("walks.php", $page + 1, $page + 1);
                    build_pagination_link("walks.php", $page + 1, 'next');
                endif;
                $last = ceil($total_pages / $num_results_on_page);
                build_pagination_link("walks.php", $last, 'last') ?>
            </ul>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
