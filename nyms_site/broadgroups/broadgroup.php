<?php
session_start();
?>
    <!doctype html>
    <html lang="en" style="height: 100%">
<?php
require_once 'process_broadgroups.php';
$perspective = getPerspective();
if ($perspective == "tseriesdata") {
    showBroadGroupTSeriesData();
} elseif ($perspective == "seasonaldata") {
    showBroadGroupSeasonalData();
} else {
    showBroadGroupOverview();
}
function showBroadGroupOverview()
{
    $broadgroup_data = getBroadGroup();
    $mushrooms = getBroadGroupObservationsData();
    $page_description = "broad group: " . $broadgroup_data['BroadGroupName'];
    $_SESSION['page_description'] = $page_description;
    add_document_head($page_description);
    add_page_header(get_table_description(trim($broadgroup_data['BroadGroupName']), false, "Species"));
    addSideNav(array('filter_sp_entries'), array('page_size'));
    add_overlays();
    ?>

    <div class="nyms_table_content">
        <table class="nyms_table">
            <thead>
            <tr>
                <th><?php build_sorter_link("broadgroup.php?", "name", "Name"); ?></th>
                <th><?php build_sorter_link("broadgroup.php?", "obs_count", "Observations"); ?></th>
            </tr>
            </thead>
            <?php foreach ($mushrooms as $mushroom) { ?>
                <tr>
                    <td style="width: 350px;">
                        <a href="../mushrooms/mushroom.php?mushroom_id=<?php echo $mushroom['id']; ?>">
                            <?php echo $mushroom['name']; ?></a>
                    </td style="width: 350px;">
                    <td><?php echo $mushroom['obs_count']; ?></td>
                </tr>
            <?php } ?>
        </table>
        <?php
        add_pagination("broadgroup.php");
        ?>
    </div>
    <?php addScripts(); ?>
    </body>
    </html>
<?php }

function showBroadGroupTSeriesData()
{
    $broadgroup_data = getBroadGroup();
    $mushrooms = getBroadGroupObservationsData();
    $page_description = "broad group: " . $broadgroup_data['BroadGroupName'];
    $_SESSION['page_description'] = $page_description;
    $filtered = $_SESSION["year_filter_applied"];
    $yr_keys = array_keys($mushrooms[0]['years']);
    $col_width = 75 / (sizeof($yr_keys) + 2);
    add_document_head($page_description);
    add_page_header(get_table_description(trim("Time Series Observations for " .
        $broadgroup_data['BroadGroupName']), false, "Species"));
    addSideNav(array('filter_years', 'filter_sp_entries'), array('time_data_period_years', 'page_size'));
    add_overlays();
    ?>

    <div class="nyms_table_content">
        <table class="nyms_table">
            <thead>
            <tr>
                <th><?php build_sorter_link("broadgroup.php?", "name", "Species"); ?></th>
                <?php foreach ($yr_keys as $year) { ?>
                    <th><?php build_sorter_link("broadgroup.php?", "years:" . $year, $year); ?></th>
                <?php } ?>
                <th><?php build_sorter_link("broadgroup.php?", "obs_count", "All"); ?></th>
                <th><?php build_sorter_link("broadgroup.php?", "obs_avg", "Avg"); ?></th>
            </thead>
            <?php foreach ($mushrooms as $mushroom) {
                ?>
                <tr>
                    <td style="width: 25%;">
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
        add_pagination("broadgroup.php"); ?>
    </div>
    <?php addScripts(); ?>
    </body>
    </html>
    <?php
}

function showBroadGroupSeasonalData()
{
    $broadgroup_data = getBroadGroup();
    $mushrooms = getBroadGroupSeasonalData();
    $page_description = "broad group: " . $broadgroup_data['BroadGroupName'];
    $_SESSION['page_description'] = $page_description;
    $filtered = $_SESSION["year_filter_applied"];
    $months = array_keys($mushrooms[0]['months']);
    $col_width = 75 / (sizeof($months) + 2);
    add_document_head("broad group seasonal data");
    add_page_header(get_table_description(trim("Seasonal Observations for " .
        $broadgroup_data['BroadGroupName']), false, "Species"));
    addSideNav(array('filter_years', 'filter_sp_entries'), array('time_data_period_months', 'page_size'));
    add_overlays();
    ?>

    <div class="nyms_table_content">
        <table class="nyms_table">
            <thead>
            <tr>
                <th><?php build_sorter_link("broadgroup.php?", "name", "Species"); ?></th>
                <?php foreach ($months as $month) { ?>
                    <th><?php build_sorter_link("broadgroup.php?", "months:" . $month, $month); ?></th>
                <?php } ?>
                <th><?php build_sorter_link("broadgroup.php?", "obs_count", "All"); ?></th>
            </tr>
            </thead>
            <?php foreach ($mushrooms as $mushroom) {
                $periods = $mushroom['months'];
                ?>
                <tr>
                    <td style="width: 25%;">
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
        <?php add_pagination("broadgroup.php"); ?>
    </div>
    <?php addScripts(); ?>
    </body>
    </html>
<?php }

?>