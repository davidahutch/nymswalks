<?php
session_start();
?>
    <!doctype html>
    <html lang="en" style="height: 100%">

<?php
require_once 'process_broadgroups.php';
$perspective = getPerspective();
if ($perspective == "tseriesdata") {
    showBroadGroupsTSeriesData();
} elseif ($perspective == "seasonaldata") {
    showBroadGroupsSeasonalData();
} else {
    showBroadGroupsOverview();
}

function showBroadGroupsOverview()
{
    $broadgroups = getBroadGroupsTable();
    $filtered = isset($_SESSION["broadgroups_list"]) && sizeof($_SESSION["broadgroups_list"]) < sizeof(getAllBroadGroupsList());
    add_document_head("broad groups");
    add_page_header(get_table_description("", $filtered, "Broad Groups"));
    addSideNav(array('filter_broadgroups'), array('page_size'));
    add_overlays();
    ?>

    <div class="nyms_table_content">
        <table class="nyms_table">
            <thead>
            <tr>
                <th><?php build_sorter_link("broadgroups.php?", "BroadGroupName", "Name"); ?></th>
                <th><?php build_sorter_link("broadgroups.php?", "SpeciesCount", "Species"); ?></th>
                <th><?php build_sorter_link("broadgroups.php?", "obs_count", "Observations"); ?></th>
            </tr>
            </thead>

            <?php foreach ($broadgroups as $broadgroup) { ?>
                <tr>
                    <td style="width: 33%;">
                        <a href="broadgroup.php?perspective=overview&broadgroup_id=<?php echo $broadgroup['BroadGroupID'] . '&page=1'; ?>">
                            <?php echo $broadgroup['BroadGroupName']; ?></a>
                    </td>
                    <td style="width: 33%;">
                        <?php echo $broadgroup['SpeciesCount']; ?>
                    </td>
                    <td style="width: 33%;">
                        <?php echo $broadgroup['obs_count']; ?>
                    </td>
                </tr>
            <?php } ?>
        </table>
        <?php add_pagination("broadgroups.php"); ?>
    </div>
    <?php addScripts(); ?>
    </body>
    </html>
<?php }

function showBroadGroupsTSeriesData()
{
    $broadgroups = getBroadGroupsTimeSeriesTable();
    $filtered = isset($_SESSION["broadgroups_list"]) && sizeof($_SESSION["broadgroups_list"]) < sizeof(getAllBroadGroupsList())
        || $_SESSION["year_filter_applied"];
    $yr_keys = array_keys($broadgroups[0]['years']);
    $col_width = 73 / (sizeof($yr_keys));
    add_document_head("broad groups time series data");
    add_page_header(get_table_description("", $filtered, "Time Series Observations for Broad Groups"));
    addSideNav(array('filter_years', 'filter_broadgroups'), array('time_data_period_years', 'page_size'));
    add_overlays();
    ?>

    <div class="nyms_table_content">
        <table class="nyms_table">
            <thead>
            <tr>
                <th><?php build_sorter_link("broadgroups.php?", "name", "Name"); ?></th>
                <?php foreach ($yr_keys as $year) { ?>
                    <th><?php build_sorter_link("broadgroups.php?", "years:" . $year, $year); ?></th>
                <?php } ?>
                <th></th>
                <th><?php build_sorter_link("broadgroups.php?", "obs_count", "All"); ?></th>
                <th><?php build_sorter_link("broadgroups.php?", "obs_avg", "Avg"); ?></th>
            </tr>
            </thead>
            <?php foreach ($broadgroups as $broadgroup) {
                ?>
                <tr>
                    <td style="width: 15%;">
                        <a href="broadgroup.php?perspective=tseriesdata&broadgroup_id=<?php echo $broadgroup['id'] . '&page=1'; ?>">
                            <?php echo $broadgroup['name']; ?></a>
                    </td>
                    <?php foreach ($yr_keys as $year) {
                        echo '<td style="width: ' . $col_width . '%">' . $broadgroup['years'][$year]['count'] . '</td>';
                    } ?>
                    <?php echo '<td style="width: 2px;"></td>' ?>
                    <?php echo '<td style="width: 5%">' . $broadgroup['obs_count'] . '</td>' ?>
                    <?php echo '<td style="width: 5%">' . number_format($broadgroup['obs_avg'], 2) . '</td>' ?>
                </tr>
            <?php } ?>
        </table>
        <?php add_pagination("broadgroups.php"); ?>
    </div>
    <?php addScripts(); ?>
    </body>
    </html>
<?php }

function showBroadGroupsSeasonalData()
{
    require_once 'process_broadgroups.php';
    $broadgroups = getBroadGroupsSeasonalDataTable();
    $filtered = isset($_SESSION["broadgroups_list"]) && sizeof($_SESSION["broadgroups_list"]) < sizeof(getAllBroadGroupsList())
        || $_SESSION["year_filter_applied"];
    $months = array_keys($broadgroups[0]['months']);
    $col_width = 75 / (sizeof($months));
    add_document_head("broad groups seasonal data");
    add_page_header(get_table_description("", $filtered, "Seasonal Observations for Broad Groups"));
    addSideNav(array('filter_broadgroups', 'filter_years'), array('time_data_period_months', 'seasonal_data_type', 'page_size'));
    add_overlays();
    ?>

    <div class="nyms_table_content">
        <table class="nyms_table">
            <thead>
            <tr>
                <th><?php build_sorter_link("broadgroups.php?", "name", "Name"); ?></th>
                <?php foreach ($months as $month) { ?>
                    <th><?php build_sorter_link("broadgroups.php?", "months:" . $month, $month); ?></th>
                <?php } ?>
                <th><?php build_sorter_link("broadgroups.php?", "obs_count", "All"); ?></th>
                <th><?php build_sorter_link("broadgroups.php?", "obs_avg", "Avg"); ?></th>
            </tr>
            </thead>
            <?php foreach ($broadgroups as $broadgroup) {
                $periods = $broadgroup['months'];
                ?>
                <tr>
                    <td style="width: 15%;">
                        <a href="broadgroup.php?perspective=seasonaldata&broadgroup_id=<?php echo $broadgroup['id'] . '&page=1'; ?>">
                            <?php echo $broadgroup['name']; ?></a>
                    </td>
                    <?php foreach ($months as $month) {
                        echo '<td style="width: ' . $col_width . '%">' . $periods[$month] . '</td>';
                    } ?>
                    <?php echo '<td style="width: 5%">' . $broadgroup['obs_count'] . '</td>' ?>
                    <?php echo '<td style="width: 5%">' . number_format($broadgroup['obs_avg'], 2) . '</td>' ?>
                </tr>
            <?php } ?>
        </table>
        <?php add_pagination("broadgroups.php"); ?>
    </div>
    <?php addScripts(); ?>
    </body>
    </html>
<?php }

?>