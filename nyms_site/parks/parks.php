<?php
session_start();
?>
    <!doctype html>
    <html lang="en" style="height: 100%">
<?php
require_once 'process_parks.php';
$perspective = getPerspective();
if ($perspective == "tseriesdata") {
    showParksTSeriesData();
} elseif ($perspective == "seasonaldata") {
    showParksSeasonalData();
} else {
    showParksOverview();
}

function showParksOverview()
{
    $parks = getParksTable();
    $filtered = (isset($_SESSION['parks_list']) && sizeof($_SESSION['parks_list']) < sizeof(getAllParksList()));
    add_document_head("parks");
    add_page_header(get_table_description("", $filtered, "Parks"));
    addSideNav(array('filter_parks'), array('page_size'));
    add_overlays();
    ?>

    <div class="nyms_table_content">
        <table class="nyms_table">
            <thead>
            <tr>
                <th><?php build_sorter_link("parks.php?", "ParkName", "Name"); ?></th>
                <th><?php build_sorter_link("parks.php?", "WalkCount", "Walks"); ?></th>
                <th><?php build_sorter_link("parks.php?", "ObsCount", "Observations"); ?></th>
                <th><?php build_sorter_link("parks.php?", "ObsAvg", "Obs/walk"); ?></th>
                <th><?php build_sorter_link("parks.php?", "MushroomCount", "Species"); ?></th>
                <th><?php build_sorter_link("parks.php?", "SpecAvg", "Species/walk"); ?></th>
            </tr>
            </thead>
            <?php foreach ($parks as $park) { ?>
                <tr>
                    <td style="width: 18%;">
                        <a href="park.php?perspective=overview&park_id=<?php echo $park['parkID'] . '&page=1' ?>"><?php echo $park['ParkName']; ?></a>
                    </td>
                    <td style="width: 16%;">
                        <?php echo $park['WalkCount']; ?>
                    </td>
                    <td style="width: 16%;">
                        <?php echo $park['ObsCount']; ?>
                    </td>
                    <td style="width: 16%;">
                        <?php echo number_format($park['ObsAvg'], 2); ?>
                    </td>
                    <td style="width: 16%;">
                        <?php echo $park['SpeciesCount']; ?>
                    </td>
                    <td style="width: 16%;">
                        <?php echo number_format($park['SpecAvg'], 2); ?>
                    </td>
                </tr>
            <?php } ?>
        </table>
        <?php add_pagination("parks.php"); ?>
    </div>
    <?php addScripts(); ?>
    </body>
    </html>
<?php }

function showParksTSeriesData()
{
    $parks = getParksTimeSeriesData();
    $filtered = isset($_SESSION["parks_list"]) && sizeof($_SESSION["parks_list"]) < sizeof(getallparksList())
        || $_SESSION["year_filter_applied"];
    $yr_keys = array_keys($parks[0]['years']);
    $col_width = 70 / (sizeof($yr_keys));
    add_document_head("parks time series data");
    add_page_header(get_table_description("", $filtered, "Time Series Observations for Parks"));
    addSideNav(array('filter_years', 'filter_parks'), array('time_data_period_years', 'page_size'));
    add_overlays();
    ?>

    <div class="nyms_table_content">
        <table class="nyms_table">
            <thead>
            <tr>
                <th><?php build_sorter_link("parks.php?", "name", "Name"); ?></th>
                <?php foreach ($yr_keys as $year) { ?>
                    <th><?php build_sorter_link("parks.php?", "years:" . $year, $year); ?></th>
                <?php } ?>
                <th></th>
                <th><?php build_sorter_link("parks.php?", "obs_count", "All"); ?></th>
                <th><?php build_sorter_link("parks.php?", "obs_avg", "Avg"); ?></th>
            </tr>
            </thead>
            <?php foreach ($parks as $park) {
                ?>
                <tr>
                    <td style="width: 18%;">
                        <a href="park.php?perspective=tseriesdata&park_id=<?php echo $park['id'] . '&page=1'; ?>">
                            <?php echo $park['name']; ?></a>
                    </td>
                    <?php foreach ($yr_keys as $year) {
                        echo '<td style="width: ' . $col_width . '%">' . $park['years'][$year]['count'] . '</td>';
                    } ?>
                    <?php echo '<td style="width: 2px;"></td>' ?>
                    <?php echo '<td style="width: 5%">' . $park['obs_count'] . '</td>' ?>
                    <?php echo '<td style="width: 5%">' . number_format($park['obs_avg'], 2) . '</td>' ?>
                </tr>
            <?php } ?>
        </table>
        <?php add_pagination("parks.php"); ?>
    </div>
    <?php addScripts(); ?>
    </body>
    </html>
<?php }

function showParksSeasonalData()
{
    require_once 'process_parks.php';
    $parks = getParksSeasonalDataTable();
    $filtered = isset($_SESSION["parks_list"]) && sizeof($_SESSION["parks_list"]) < sizeof(getAllBroadGroupsList())
        || $_SESSION["year_filter_applied"];
    $months = array();
    $months = array_keys($parks[0]['months']);
    $col_width = 70 / (sizeof($months));
    add_document_head("parks seasonal data");
    add_page_header(get_table_description("", $filtered, "Seasonal Observations for Parks"));
    addSideNav(array('filter_parks', 'filter_years'), array('time_data_period_months', 'seasonal_data_type', 'page_size'));
    add_overlays();
    ?>

    <div class="nyms_table_content">
        <table class="nyms_table">
            <thead>
            <tr>
                <th><?php build_sorter_link("parks.php?", "name", "Name"); ?></th>
                <?php foreach ($months as $month) { ?>
                    <th><?php build_sorter_link("parks.php?", "months:" . $month, $month); ?></th>
                <?php } ?>
                <th></th>
                <th><?php build_sorter_link("parks.php?", "obs_count", "All"); ?></th>
                <th><?php build_sorter_link("parks.php?", "obs_avg", "Avg"); ?></th>
            </tr>
            </thead>
            <?php foreach ($parks as $park) {
                $periods = $park['months'];
                ?>
                <tr>
                    <td style="width: 18%;">
                        <a href="park.php?perspective=seasonaldata&park_id=<?php echo $park['id'] . '&page=1'; ?>">
                            <?php echo $park['name']; ?></a>
                    </td>
                    <?php foreach ($months as $month) {
                        echo '<td style="width: ' . $col_width . '%">' . $periods[$month] . '</td>';
                    } ?>
                    <?php echo '<td style="width: 2px;"></td>' ?>
                    <?php echo '<td style="width: 5%">' . $park['obs_count'] . '</td>' ?>
                    <?php echo '<td style="width: 5%">' . number_format($park['obs_avg'], 2) . '</td>' ?>
                </tr>
            <?php } ?>
        </table>
        <?php add_pagination("parks.php"); ?>
    </div>
    <?php addScripts(); ?>
    </body>
    </html>
<?php }

?>