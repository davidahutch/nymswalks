<?php
session_start();
?>
    <!doctype html>
    <html lang="en" style="height: 100%">
<?php
require_once 'process_parks.php';
$perspective = getPerspective();
if ($perspective == "tseriesdata") {
    showParkTSeriesData();
} elseif ($perspective == "seasonaldata") {
    showParkSeasonalData();
} else {
    showParkOverview();
}
function showParkOverview()
{
    $park_data = getPark();
    $walks = getParkWalks();
    $page_description = "park: " . $park_data['ParkName'];
    $_SESSION['page_description'] = $page_description;
    $filtered = (isset($_SESSION["date_filter_applied"]) ||
            (isset($_SESSION["months_list"]) && sizeof($_SESSION["months_list"]) < 12)) ||
        (isset($_SESSION["exclude_small_walks"]) && ($_SESSION["exclude_small_walks"] == "exclude_small_walks"));
    add_document_head($page_description);
    add_page_header(get_table_description($park_data['ParkName'], $filtered, "Walks"));
    addSideNav(array('filter_dates', 'filter_months', 'filter_walks'), array('page_size'));
    add_overlays();
    ?>

    <div class="nyms_table_content">

        <br>
        <b>location: </b><?php echo getParkLocation($park_data) ?>
        <br>
        <b>total observations: </b><?php echo sizeof(getParkObservations($park_data['parkID'])) ?>
        <br>
        <b>total species: </b><?php echo getParksSpeciesCount($park_data['parkID']) ?>
        <br><br>

        <table class="nyms_table">
            <thead>
            <tr>
                <th><?php build_sorter_link("park.php?", "WalkID", "Walk"); ?></th>
                <th><?php build_sorter_link("park.php?", "walkDate", "Date"); ?></th>
                <th><?php build_sorter_link("park.php?", "ObsCount", "Species Observed"); ?></th>
            </tr>
            </thead>
            <?php foreach ($walks as $walk) { ?>
                <tr>
                    <td style="width: 20%;">
                        <a href="../walks/walk.php?walk_id=<?php echo $walk['WalkID']; ?>"><?php echo "walk # " . $walk['WalkID']; ?></a>
                    </td>
                    <td style="width: 20%;">
                        <?php echo $walk['walkDate'] ?>
                    </td>
                    <td style="width: 60%;">
                        <?php echo $walk['ObsCount']; ?>
                    </td>
                </tr>
            <?php } ?>
        </table>
        <?php add_pagination("park.php"); ?>
    </div>
    </body>
    </html>
<?php }

function showParkTSeriesData()
{
    $park_data = getPark();
    $mushrooms = getParkTimeSeriesData();
    $page_description = "park: " . $park_data['ParkName'];
    $_SESSION['page_description'] = $page_description;
    $filtered = $_SESSION["year_filter_applied"] ||
        (isset($_SESSION["broadgroups_list"]) && sizeof($_SESSION["broadgroups_list"]) < sizeof(getAllBroadGroupsList()));
    $yr_keys = array_keys($mushrooms[0]['years']);
    $col_width = 80 / (sizeof($yr_keys) + 2);
    add_document_head($page_description);
    add_page_header(get_table_description(trim("Time Series Observations for " . $park_data['ParkName']), $filtered, "Species"));
    addSideNav(array('filter_years', 'filter_broadgroups', 'filter_sp_entries', 'filter_obs_count'), array('time_data_period_years', 'page_size'));
    add_overlays();
    ?>

    <div class="nyms_table_content">
        <table class="nyms_table">
            <thead>
            <tr>
                <th><?php build_sorter_link("park.php?", "name", "Species"); ?></th>
                <?php foreach ($yr_keys as $year) { ?>
                    <th><?php build_sorter_link("park.php?", "years:" . $year, $year); ?></th>
                <?php } ?>
                <th><?php build_sorter_link("park.php?", "obs_count", "All"); ?></th>
                <th><?php build_sorter_link("park.php?", "obs_avg", "Avg"); ?></th>
            </thead>
            <?php foreach ($mushrooms as $mushroom) {
                ?>
                <tr>
                    <td style="width: 20%;">
                        <a href="../mushrooms/mushroom.php?perspective=tseriesdata&mushroom_id=<?php echo $mushroom['id'] . '&page=1'; ?>">
                            <?php echo $mushroom['name']; ?></a>
                    </td>
                    <?php foreach ($yr_keys as $year) {
                        echo '<td style="width: ' . $col_width . '%">' . $mushroom['years'][$year]['count'] . '</td>';
                    } ?>
                    <?php echo '<td style="width: ' . $col_width . '%">' . $mushroom['obs_count'] . '</td>' ?>
                    <?php echo '<td style="width: ' . $col_width . '%">' . number_format($mushroom['obs_avg'], 2) . '</td>' ?>
                </tr>
            <?php } ?>
        </table>
        <?php
        add_pagination("park.php"); ?>
    </div>
    <?php addScripts(); ?>
    </body>
    </html>
    <?php
}

function showParkSeasonalData()
{
    $park_data = getPark();
    $mushrooms = getParkSeasonalData();
    $page_description = "park: " . $park_data['ParkName'];
    $_SESSION['page_description'] = $page_description;
    $filtered = $_SESSION["year_filter_applied"] ||
        (isset($_SESSION["broadgroups_list"]) && sizeof($_SESSION["broadgroups_list"]) < sizeof(getAllBroadGroupsList()));
    $months = array_keys($mushrooms[0]['months']);
    $col_width = 80 / (sizeof($months) + 2);
    add_document_head("broad group seasonal data");
    add_page_header(get_table_description(trim("Seasonal Observations for " . $park_data['ParkName']), $filtered, "Species"));
    addSideNav(array('filter_years', 'filter_broadgroups', 'filter_sp_entries', 'filter_obs_count'), array('time_data_period_months', 'page_size'));
    add_overlays();
    ?>

    <div class="nyms_table_content">
        <table class="nyms_table">
            <thead>
            <tr>
                <th><?php build_sorter_link("park.php?", "name", "Species"); ?></th>
                <?php foreach ($months as $month) { ?>
                    <th><?php build_sorter_link("park.php?", "months:" . $month, $month); ?></th>
                <?php } ?>
                <th><?php build_sorter_link("park.php?", "obs_count", "All"); ?></th>
            </tr>
            </thead>
            <?php foreach ($mushrooms as $mushroom) {
                $periods = $mushroom['months'];
                ?>
                <tr>
                    <td style="width: 20%;">
                        <a href="../mushrooms/mushroom.php?perspective=tseriesdata&mushroom_id=<?php echo $mushroom['id'] . '&page=1'; ?>">
                            <?php echo $mushroom['name']; ?></a>
                    </td>
                    <?php foreach ($months as $month) {
                        echo '<td style="width: ' . $col_width . '%">' . $periods[$month] . '</td>';
                    } ?>
                    <td style="width: 25%;">
                        <?php echo $mushroom['obs_count']; ?>
                    </td>
                </tr>
            <?php } ?>
        </table>
        <?php add_pagination("park.php"); ?>
    </div>
    <?php addScripts(); ?>
    </body>
    </html>
<?php }

?>