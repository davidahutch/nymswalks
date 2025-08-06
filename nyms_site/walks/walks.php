<?php
session_start();
?>
    <!doctype html>
    <html lang="en" style="height: 100%">
    <?php
    require_once 'process_walks.php';
    $walks = getWalks();
    $filtered = (isset($_SESSION['parks_list']) && sizeof($_SESSION['parks_list']) < sizeof(getAllParksList()))
        || isset($_SESSION["date_filter_applied"]);
    add_document_head("walks");
    add_page_header(get_table_description("", $filtered, "Walks"));
    addSideNav(array('filter_parks', 'filter_dates'), array('page_size'));
    add_overlays();
    ?>

    <div class="nyms_table_content">
        <table class="nyms_table">
            <thead>
            <tr>
                <th><?php build_sorter_link("walks.php?", "WalkID", "Walk"); ?></th>
                <th><?php build_sorter_link("walks.php?", "parkID", "Park"); ?></th>
                <th><?php build_sorter_link("walks.php?", "walkDate", "Date"); ?></th>
                <th><?php build_sorter_link("walks.php?", "ObsCount", "Species Observed"); ?></th>
            </tr>
            </thead>
            <?php foreach ($walks as $walk) { ?>
                <tr>
                    <td style="width:25%;">
                        <a class="table_link"
                           href="walk.php?perspective=overview&walk_id=<?php echo $walk['WalkID'] . '&page=1' ?>"><?php echo "walk # " . $walk['WalkID']; ?></a>
                    </td>
                    <td style="width:25%;">
                        <?php echo getItemName($walk['parkID'], getAllParksList()); ?>
                    </td>
                    <td style="width:25%;">
                        <?php echo date('F j, Y', strtotime($walk['walkDate'])); ?>
                    </td>
                    <td style="width:25%;">
                        <?php echo $walk['ObsCount']; ?>
                    </td>
                </tr>
            <?php } ?>
        </table>
        <?php add_pagination("walks.php"); ?>
    </div>
    <?php addScripts(); ?>
    </body>
    </html>
<?php