<?php
session_start();
?>
    <!doctype html>
    <html lang="en" style="height: 100%">
<?php
require_once 'process_mushrooms.php';
$perspective = getPerspective();
if ($perspective == "tseriesdata") {
    showMushroomTSeriesData();
} elseif ($perspective == "seasonaldata") {
    showMushroomSeasonalData();
} else {
    showMushroomOverview();
}
function showMushroomOverview()
{
    $mushroom_data = getMushroom();
    $observations = getMushroomObservations();
    $page_description = "species: " . $mushroom_data['BINOMIAL'];
    $_SESSION['page_description'] = $page_description;
    $filtered = $filtered = (isset($_SESSION['parks_list']) &&
            sizeof($_SESSION['parks_list']) < sizeof(getAllParksList()))
        || isset($_SESSION["date_filter_applied"]);
    add_document_head($page_description);
    add_page_header(trim($mushroom_data['BINOMIAL']));
    addSideNav(array('filter_parks', 'filter_dates'), array('page_size'));
    add_overlays();
    ?>

    <div class="nyms_table_content">

        <br>
        <b>broad category: </b><?php echo $mushroom_data['BroadGroupName'] ?>
        <br>
        <b>total observations: </b><?php echo getObservationCount() ?>
        <br>
        <b>parks: </b><?php echo getParksWithMushroom() ?>
        <br><br>

        <h4><?php echo get_table_description("", $filtered, "Walks") ?></h4>

        <table class="nyms_table">
            <thead>
            <tr>
                <th><?php build_sorter_link("mushroom.php?", "WalkId", "Walk"); ?></th>
                <th><?php build_sorter_link("mushroom.php?", "walkDate", "Walk Date"); ?></th>
                <th><?php build_sorter_link("mushroom.php?", "ParkName", "Park"); ?></th>
            </tr>
            </thead>
            <?php foreach ($observations as $observation) { ?>
                <tr>
                    <td style="width: 33%">
                        <a href="../walks/walk.php?walk_id=<?php echo $observation['WalkId'] ?>">
                            <?php echo "walk # " . $observation['WalkId'] ?></a>
                    </td>
                    <td style="width: 33%">
                        <?php echo $observation['walkDate'] ?>
                    </td>
                    <td style="width: 33%">
                        <?php echo $observation['ParkName'] ?>
                    </td>
                </tr>
            <?php } ?>
        </table>
        <?php add_pagination("mushroom.php"); ?>
    </div>
    </body>
    </html>
<?php }

function showMushroomTSeriesData()
{
    $mushroom = getMushroom();
    $tseries_data = getMushroomTimeSeriesData();
    $page_description = "species: " . $mushroom['BINOMIAL'];
    $_SESSION['page_description'] = $page_description;
    $header_text = "Time Series Observations for " . trim($mushroom['BINOMIAL']);
    $header_text = $_SESSION["year_filter_applied"] ? "Filtered " . $header_text : $header_text;
    $yr_keys = array_keys($tseries_data['years']);
    $col_width = 75 / (sizeof($yr_keys) + 2);
    add_document_head($page_description);
    add_page_header($header_text);
    addSideNav(array('filter_years', 'filter_parks'), array('time_data_period_years'));
    add_overlays();
    ?>
    <div class="nyms_table_content">
        <table class="nyms_table">
            <thead>
            <tr>
                <?php foreach ($yr_keys as $year) { ?>
                    <th><?php echo $year; ?></th>
                <?php } ?>
                <th>All</th>
                <th>Avg</th>
            </thead>
            <tr>
                <?php foreach ($yr_keys as $year) {
                    echo '<td style="width: ' . $col_width . '%">' . $tseries_data['years'][$year]['count'] . '</td>';
                } ?>
                <?php echo '<td style="width: ' . $col_width . '%">' . $tseries_data['obs_count'] . '</td>' ?>
                <?php echo '<td style="width: ' . $col_width . '%">' . number_format($tseries_data['obs_avg'], 2) . '</td>' ?>
            </tr>
        </table>
    </div>
    <?php addScripts(); ?>
    </body>
    </html>
    <?php
}

function showMushroomSeasonalData()
{
    $mushroom = getMushroom();
    $seasonal_data = getMushroomSeasonalData();
    $page_description = "species: " . $mushroom['BINOMIAL'];
    $_SESSION['page_description'] = $page_description;
    $header_text = "Seasonal Observations for " . trim($mushroom['BINOMIAL']);
    $header_text = $_SESSION["month_filter_applied"] ? "Filtered " . $header_text : $header_text;
    $months = array_keys($seasonal_data['months']);
    $col_width = 75 / (sizeof($months) + 2);
    add_document_head($page_description);
    add_page_header($header_text);
    addSideNav(array('filter_years', 'filter_parks'), array('time_data_period_months'));
    add_overlays();
    ?>
    <div class="nyms_table_content">
        <table class="nyms_table">
            <thead>
            <tr>
                <?php foreach ($months as $month) { ?>
                    <th><?php echo $month; ?></th>
                <?php } ?>
                <th>All</th>
            </tr>
            </thead>
            <tr>
                <?php foreach ($months as $month) {
                    echo '<td style="width: ' . $col_width . '%">' . $seasonal_data['months'][$month] . '</td>';
                } ?>
                <td style="width: 25%;">
                    <?php echo $seasonal_data['obs_count']; ?>
                </td>
            </tr>
        </table>
    </div>
    </body>
    </html>
<?php }

?>