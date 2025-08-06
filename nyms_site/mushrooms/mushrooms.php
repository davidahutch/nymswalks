<?php
session_start();
?>
    <!doctype html>
    <html lang="en" style="height: 100%">
<?php
require_once 'process_mushrooms.php';
$perspective = getPerspective();
if ($perspective == "tseriesdata") {
    showMushroomsTSeriesData();
} elseif ($perspective == "seasonaldata") {
    showMushroomsSeasonalData();
} else {
    showMushroomsOverview();
}
function showMushroomsOverview()
{
    $mushrooms = getMushrooms();
    $filtered = (isset($_SESSION["broadgroups_list"]) && sizeof($_SESSION["broadgroups_list"]) < sizeof(getAllBroadGroupsList()))
        || (!empty($_SESSION['text_filter_list']));
    add_document_head("species");
    add_page_header(get_table_description("", $filtered, "Species"));
    addSideNav(array('filter_parks_set_type', 'filter_broadgroups', 'filter_text', 'filter_sp_entries', 'filter_obs_count'), array('page_size'));
    add_overlays();
    ?>

    <div class="nyms_table_content">
        <table class="nyms_table">
            <thead>
            <tr>
                <th><?php build_sorter_link("mushrooms.php?", "name", "Binomial"); ?></th>
                <th><?php build_sorter_link("mushrooms.php?", "BroadGroupName", "Broad Group"); ?></th>
                <th><?php build_sorter_link("mushrooms.php?", "obs_count", "Observations"); ?></th>
            </tr>
            </thead>
            <?php foreach ($mushrooms as $mushroom) { ?>
                <tr>
                    <td style="width: 350px;">
                        <a href="mushroom.php?perspective=overview&mushroom_id=<?php echo $mushroom['id']; ?>">
                            <?php echo $mushroom['name']; ?></a>
                    </td>
                    <td style="width: 350px;">
                        <?php echo $mushroom['BroadGroupName']; ?></a>
                    </td>
                    <td><?php echo $mushroom['obs_count']; ?></a></td>
                </tr>
            <?php } ?>
        </table>
        <?php add_pagination("mushrooms.php"); ?>
    </div>
    </body>
    </html>
<?php }

function showMushroomsTSeriesData()
{
    $mushrooms = getMushroomsTimeSeriesData();
    $filtered = $_SESSION["year_filter_applied"];
    add_document_head("mushrooms");
    add_page_header(get_table_description("", $filtered, "Time Series Observations for Species"));
    addSideNav(array('filter_parks_set_type', 'filter_years', 'filter_broadgroups', 'filter_text', 'filter_sp_entries', 'filter_obs_count'), array('time_data_period_years', 'page_size'));
    add_overlays();
    if (sizeof($mushrooms) > 0) {
        $yr_keys = array_keys($mushrooms[0]['years']);
        $col_width = 75 / (sizeof($yr_keys) + 2);
        ?>

        <div class="nyms_table_content">
            <table class="nyms_table">
                <thead>
                <tr>
                    <th><?php build_sorter_link("mushrooms.php?", "name", "Species"); ?></th>
                    <?php foreach ($yr_keys as $year) { ?>
                        <th><?php build_sorter_link("mushrooms.php?", "years:" . $year, $year); ?></th>
                    <?php } ?>
                    <th><?php build_sorter_link("mushrooms.php?", "obs_count", "All"); ?></th>
                    <th><?php build_sorter_link("mushrooms.php?", "obs_avg", "Avg"); ?></th>
                </thead>
                <?php foreach ($mushrooms as $mushroom) {
                    ?>
                    <tr>
                        <td style="width: 25%;">
                            <a href="mushroom.php?perspective=tseriesdata&mushroom_id=<?php echo $mushroom['id'] . '&page=1'; ?>">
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
            add_pagination("mushrooms.php"); ?>
        </div>
        <?php addScripts(); ?>
        </body>
        </html>
        <?php
    }
}

function showMushroomsSeasonalData()
{
    $mushrooms = getMushroomsSeasonalData();
    $filtered = $_SESSION["year_filter_applied"] ||
        (isset($_SESSION["broadgroups_list"]) && sizeof($_SESSION["broadgroups_list"]) < sizeof(getAllBroadGroupsList()));
    add_document_head("mushrooms seasonal data");
    add_page_header(get_table_description("", $filtered, "Seasonal Observations for Species"));
    addSideNav(array('filter_parks_set_type', 'filter_years', 'filter_broadgroups', 'filter_text',
        'filter_sp_entries', 'filter_obs_count'), array('time_data_period_months', 'page_size'));
    add_overlays();
    if (sizeof($mushrooms) > 0) {
        $months = array_keys($mushrooms[0]['months']);
        $col_width = 75 / (sizeof($months) + 2);
        ?>

        <div class="nyms_table_content">
            <table class="nyms_table">
                <thead>
                <tr>
                    <th><?php build_sorter_link("mushrooms.php?", "name", "Species"); ?></th>
                    <?php foreach ($months as $month) { ?>
                        <th><?php build_sorter_link("mushrooms.php?", "months:" . $month, $month); ?></th>
                    <?php } ?>
                    <th><?php build_sorter_link("mushrooms.php?", "obs_count", "All"); ?></th>
                </tr>
                </thead>
                <?php foreach ($mushrooms as $mushroom) {
                    $periods = $mushroom['months'];
                    ?>
                    <tr>
                        <td style="width: 25%;">
                            <a href="../mushrooms/mushroom.php?perspective=seasonaldata&mushroom_id=<?php echo $mushroom['id'] . '&page=1'; ?>">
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
            <?php add_pagination("mushrooms.php"); ?>
        </div>
        <?php addScripts(); ?>
        </body>
        </html>
    <?php }
}

?>