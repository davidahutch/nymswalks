<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
            integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <title>NYMS Recorded Walk Data - Observations</title>
</head>

<script>
    var add_site = function (selected_site) {
        selectElement =
            document.querySelector('#site_select');
        output = selectElement.value;
        $.post("process_observations.php",
            {selected_site_obs: output},
            null
        )
    };
    var apply_date_filter = function () {
        $.post("process_observations.php",
            "date_filter_applied_obs",
            null
        )
    };
    var add_species = function (selected_species) {
        selectElement =
            document.querySelector('#species_select');
        output = selectElement.value;
        $.post("process_observations.php",
            {selected_species_obs: output},
            null
        )
    };
</script>

<body>

<?php
require_once '../process.php';
require_once 'process_observations.php';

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
            <p class="navbar-brand">Recorded Walk Data - Observations</p>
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
                    <label for="all_sites_obs">all sites</label>
                    <input class="col-sm-3" type="radio" name="site_filter_obs" id="all_sites_obs" value="all_sites_obs"
                        <?php echo(get_checked_value('site_filter_obs', 'all_sites_obs', true)); ?>
                           onClick="submit();"/>
                </div>
                <div class="row">
                    <label for="selected_sites_obs">selected sites</label>
                    <input class="col-sm-3" type="radio" name="site_filter_obs" id="selected_sites_obs"
                           value="selected_sites_obs"
                        <?php echo(get_checked_value('site_filter_obs', 'selected_sites_obs', false)); ?>
                           onClick="submit();"/>
                </div>
            </div>
        </form>
        <!-- sites selection form -->
        <?php if (isset($_SESSION['site_filter_obs']) && $_SESSION['site_filter_obs'] == 'selected_sites_obs') { ?>
            <form action="process_observations.php" method="post">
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
                            <?php if (isset($_SESSION['selected_sites_obs'])) {
                                echo preg_replace("/\s*,/", ",", getSitesListString());
                            }
                            ?>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <div class="row h-25">
                        <span class="col-sm-1"></span>
                        <button type="submit" class="col-sm-3 btn btn-light" name="save_sites_obs">apply</button>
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
            <p class="col-sm-16">filter by date:</p>
        </div>
        <form method="POST">
            <div class="form-group">
                <div class="row">
                    <label for="all_dates_obs">all dates</label>
                    <input class="col-sm-3" type="radio" name="date_filter_obs" id="all_dates_obs" value="all_dates_obs"
                        <?php echo(get_checked_value('date_filter_obs', 'all_dates_obs', true)); ?>
                           onClick="submit();"/>
                </div>
                <div class="row">
                    <label for="selected_date_obs">selected dates</label>
                    <input class="col-sm-3" type="radio" name="date_filter_obs" id="selected_dates_obs"
                           value="selected_dates_obs"
                        <?php echo(get_checked_value('date_filter_obs', 'selected_dates_obs', false)); ?>
                           onClick="submit();"/>
                </div>
            </div>
        </form>
        <!-- dates selection form -->
        <?php if (isset($_SESSION['date_filter_obs']) && $_SESSION['date_filter_obs'] == 'selected_dates_obs') {
            $from_date_value = (isset($_SESSION['from_date_obs'])) ? $_SESSION['from_date_obs'] : date("Y-m-d");
            $to_date_value = (isset($_SESSION['to_date_obs'])) ? $_SESSION['to_date_obs'] : date("Y-m-d"); ?>
            <form>
                <div class="form-group">
                    <div class="row h-25">
                        <label class="col-sm-3 text-right" for="from_date_obs">from:</label>
                        <input type="date" id="from_date_obs" name="from_date_obs"
                               style="width: 150px; height: 24px; padding: 0px;"
                               value=<?php echo $from_date_value; ?>
                               class="col-sm-7 form-control">
                    </div>
                </div>
                <div class="form-group">
                    <div class="row h-25">
                        <label class="col-sm-3 text-right" for="to_date_obs">to:</label>
                        <input type="date" id="to_date_obs" name="to_date_obs"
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


    <!-- select species ---------------------------------------------------------------------------------------------->
    <div class="row p-20">
        <div class="row">
            <span class="col-sm-1"></span>
            <p class="col-sm-16">filter by species:</p>
        </div>
        <form method="POST">
            <div class="form-group">
                <div class="row">
                    <label for="all_species_obs">all species</label>
                    <input class="col-sm-3" type="radio" name="species_filter_obs" id="all_species_obs"
                           value="all_species_obs"
                        <?php echo(get_checked_value('species_filter_obs', 'all_species_obs', true)); ?>
                           onClick="submit();"/>
                </div>
                <div class="row">
                    <label for="selected_species_obs">selected species</label>
                    <input class="col-sm-3" type="radio" name="species_filter_obs" id="selected_species_obs"
                           value="selected_species_obs"
                        <?php echo(get_checked_value('species_filter_obs', 'selected_species_obs', false)); ?>
                           onClick="submit();"/>
                </div>
            </div>
        </form>
        <!-- species selection form -->
        <?php if (isset($_SESSION['species_filter_obs']) && $_SESSION['species_filter_obs'] == 'selected_species_obs') { ?>
            <form action="process_observations.php" method="post">
                <div class="form-group">
                    <div class="row h-25">
                        <label for="species_select" class="col-sm-3 text-right">add:</label>
                        <select name="species_select" id="species_select"
                                style="width: 150px; height: 24px; padding: 0px;"
                                class="col-sm-7 form-control" onchange="add_species()">
                            <option value=""> -- select a species --</option>
                            <?php
                            foreach (getSpeciesList() as $species):
                                echo '<option value="' . $species['ID'] . '">' . $species['BINOMIAL'] . '</option>';
                            endforeach;
                            ?>
                        </select>
                    </div>
                </div>
                <!-- selected species -->
                <div class="form-group">
                    <div class="row h-25">
                        <span class="col-sm-1"></span>
                        <div id="species" class="col-sm-9">
                            <?php if (isset($_SESSION['selected_species_obs'])) {
                                echo preg_replace("/\s*,/", ",", getSpeciesListString());
                            }
                            ?>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <div class="row h-25">
                        <span class="col-sm-1"></span>
                        <button type="submit" class="col-sm-3 btn btn-light" name="save_species_obs">apply</button>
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
<!-- add table -->
<div class="col-sm-8 container">
    <div class="justify-content-center">
        <div class="row">
            <div>
                <label class="h3"><?php get_table_description("observations",
                        strlen(getSitesListString() > 0) || isset($_SESSION["date_filter_applied_obs"])
                        || strlen(getSpeciesListString() > 0)) ?></label>
            </div>
        </div>
        <table class="table">
            <thead>
            <tr>
                <th>
                    <a href="observations.php?<?php echo(update_parameters(array('order_by' => 'species_name', 'order' =>
                        (($order == 'desc') ? 'asc' : 'desc')))) ?>">Species</a>
                </th>
                <th>
                    <a href="observations.php?<?php echo(update_parameters(array('order_by' => 'walk_name', 'order' =>
                        (($order == 'desc') ? 'asc' : 'desc')))) ?>">Walk Name</a>
                </th>
                <th>
                    <a href="observations.php?<?php echo(update_parameters(array('order_by' => 'walk_date', 'order' =>
                        (($order == 'desc') ? 'asc' : 'desc')))) ?>">Date</a>
                </th>
                <th>Notes</th>
            </tr>
            </thead>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td>
                        <a href="../species/species_s.php?species_id=<?php echo $row['SPECIES_ID']; ?>"><?php echo getSpeciesName($row['SPECIES_ID']); ?></a>
                    </td>
                    <td>
                        <a href="../walks/walk.php?walk_id=<?php echo $row['WALK_ID']; ?>"><?php echo getWalkName($row['WALK_ID']); ?></a>
                    </td>
                    <td><?php echo getWalkDate($row['WALK_ID']); ?></td>
                    <td><?php echo $row['NOTES']; ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>
    <!-- PAGE NAVIGATION *************************************************************************************** -->
    <?php if (ceil($total_pages / $num_results_on_page) > 0): ?>
        <ul class="pagination">
            <?php
            build_pagination_link("observations.php", 1, 'first');
            if ($page > 1):
                build_pagination_link("observations.php", $page - 1, 'prev');
                build_pagination_link("observations.php", $page - 1, $page - 1);
            endif;
            build_pagination_link("observations.php", $page, $page);
            if ($page < ceil($total_pages / $num_results_on_page)):
                build_pagination_link("observations.php", $page + 1, $page + 1);
                build_pagination_link("observations.php", $page + 1, 'next');
            endif;
            $last = ceil($total_pages / $num_results_on_page);
            build_pagination_link("observations.php", $last, 'last') ?>
        </ul>
    <?php endif; ?>
</div>
</div>
</body>
</html>
