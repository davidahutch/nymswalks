<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <!--    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.1/jquery.min.js"></script>-->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
            integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <title>Recorded Walk Data - Species</title>
</head>
<script>
    var add_site = function (selected_site) {
        selectElement =
            document.querySelector('#site_select');
        output = selectElement.value;
        $.post("process_species_s.php",
            {selected_site_spess: output},
            null
        )
    };
    var apply_date_filter = function () {
        $.post("process_species_s.php",
            "date_filter_applied_spess",
            null
        )
    };
</script>
<body>
<?php
require_once '../process.php';
require_once 'process_species_s.php';

$species_data = load_species_data();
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
            <p class="navbar-brand">Recorded Walk Data - Species</p>
        </div>
    </div>
</nav>

<!--** SIDE NAV *******************************************************************************************************/-->
<div class="col-sm-2">
    <br>
    <div class="row p-20">
        <div class="row">
            <span class="col-sm-1"></span>
            <p class="col-sm-16">filter observations by site:</p>
        </div>
        <form method="POST">
            <div class="form-group">
                <div class="row">
                    <label for="all_sites_spess">all sites</label>
                    <input class="col-sm-3" type="radio" name="site_filter_spess" id="all_sites_spess"
                           value="all_sites_spess"
                        <?php echo(get_checked_value('site_filter_spess', 'all_sites_spess', true)); ?>
                           onClick="submit();"/>
                </div>
                <div class="row">
                    <label for="selected_sites_spess">selected sites</label>
                    <input class="col-sm-3" type="radio" name="site_filter_spess" id="selected_sites_spess"
                           value="selected_sites_spess"
                        <?php echo(get_checked_value('site_filter_spess', 'selected_sites_spess', false)); ?>
                           onClick="submit();"/>
                </div>
            </div>
        </form>
        <!-- sites selection form -->
        <?php if (isset($_SESSION['site_filter_spess']) && $_SESSION['site_filter_spess'] == 'selected_sites_spess') { ?>
            <form action="process_species_s.php" method="post">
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
                            <?php if (isset($_SESSION['selected_sites_spess'])) {
                                echo preg_replace("/\s*,/", ",", getSitesListString());
                            }
                            ?>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <div class="row h-25">
                        <span class="col-sm-1"></span>
                        <button type="submit" class="col-sm-3 btn btn-light" name="save_sites_spess">apply</button>
                    </div>
                </div>
            </form>
        <?php } ?>
    </div>
    <br>
    <!-- date selection -->
    <div class="row">
        <div class="row">
            <span class="col-sm-1"></span>
            <p class="col-sm-16">filter observations by date:</p>
        </div>
        <form method="POST">
            <div class="form-group">
                <div class="row">
                    <label for="all_dates_spess">all dates</label>
                    <input class="col-sm-3" type="radio" name="date_filter_spess" id="all_dates_spess"
                           value="all_dates_spess"
                        <?php echo(get_checked_value('date_filter_spess', 'all_dates_spess', true)); ?>
                           onClick="submit();"/>
                </div>
                <div class="row">
                    <label for="selected_date_spess">selected dates</label>
                    <input class="col-sm-3" type="radio" name="date_filter_spess" id="selected_dates_spess"
                           value="selected_dates_spess"
                        <?php echo(get_checked_value('date_filter_spess', 'selected_dates_spess', false)); ?>
                           onClick="submit();"/>
                </div>
            </div>
        </form>
        <!-- dates selection form -->
        <?php if (isset($_SESSION['date_filter_spess']) && $_SESSION['date_filter_spess'] == 'selected_dates_spess') {
            $from_date_value = (isset($_SESSION['from_date_spess'])) ? $_SESSION['from_date_spess'] : date("Y-m-d");
            $to_date_value = (isset($_SESSION['to_date_spess'])) ? $_SESSION['to_date_spess'] : date("Y-m-d"); ?>
            <form>
                <div class="form-group">
                    <div class="row h-25">
                        <label class="col-sm-3 text-right" for="from_date_spess">from:</label>
                        <input type="date" id="from_date_spess" name="from_date_spess"
                               style="width: 150px; height: 24px; padding: 0px;"
                               value=<?php echo $from_date_value; ?>
                               class="col-sm-7 form-control">
                    </div>
                </div>
                <div class="form-group">
                    <div class="row h-25">
                        <label class="col-sm-3 text-right" for="to_date_spess">to:</label>
                        <input type="date" id="to_date_spess" name="to_date_spess"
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
    <br>


    <div class="col-sm-3">
        <a href="../index.php" class="btn btn-info">home</a>
    </div>
</div>

<!--** FORM *******************************************************************************************************/-->
<div class="col-sm-8 container">
    <div class="row">
        <div>
            <label class="h3"><?php echo $species_data['BINOMIAL'] ?></label>
            <br>
            <label class="h4"><?php echo getCategoryName($species_data['CATEGORY_ID']) ?></label>
        </div>
    </div>
    <br>
    <div class="justify-content-center">
        <div class="row">
            <div>
                <label class="h4"><?php get_table_description("observations", strlen(getSitesListString() > 0) || isset($_SESSION["date_filter_applied_spess"])
                        ) ?></label></div>
        </div>
        <!-- table -->
        <table class="table">
            <thead>
            <tr>
                <th>Walk</th>
            </tr>
            </thead>
            <?php foreach ($observations as $observation) { ?>
                <tr>
                    <td>
                        <a href="../walks/walks.php?walk_id=<?php echo $observation['WALK_ID'] ?>"><?php echo $observation['WALK_NAME'] ?></a>
                    </td>
                </tr>
            <?php } ?>
        </table>
        <!-- PAGE NAVIGATION *************************************************************************************** -->
        <?php if (ceil($total_pages / $num_results_on_page) > 0): ?>
            <ul class="pagination">
                <?php
                build_pagination_link("species_s.php", 1, 'first');
                if ($page > 1):
                    build_pagination_link("species_s.php", $page - 1, 'prev');
                    build_pagination_link("species_s.php", $page - 1, $page - 1);
                endif;
                build_pagination_link("species_s.php", $page, $page);
                if ($page < ceil($total_pages / $num_results_on_page)):
                    build_pagination_link("species_s.php", $page + 1, $page + 1);
                    build_pagination_link("species_s.php", $page + 1, 'next');
                endif;
                $last = ceil($total_pages / $num_results_on_page);
                build_pagination_link("species_s.php", $last, 'last') ?>
            </ul>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
