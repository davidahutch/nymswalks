<?php
session_start();
?>
    <!doctype html>
    <html lang="en" style="height: 100%">
    <?php
    require_once 'process_observations.php';
    $observations = getObservations();
    $filtered = (isset($_SESSION['parks_list']) && sizeof($_SESSION['parks_list']) < sizeof(getAllParksList()))
        || isset($_SESSION["date_filter_applied"])
        || (isset($_SESSION["broadgroups_list"]) && sizeof($_SESSION["broadgroups_list"]) < sizeof(getAllBroadGroupsList())
            || !empty($_SESSION["mushrooms_list"])
            || (isset($_SESSION["months_list"]) && sizeof($_SESSION["months_list"]) < 12)
        );
    add_document_head("observations");
    add_page_header(get_table_description("", $filtered, "Observations"));
    addSideNav(array('filter_parks', 'filter_dates', 'filter_broadgroups', 'filter_sp_entries', 'filter_mushrooms', 'filter_months'), array('page_size'));
    add_overlays();
    ?>

    <div class="nyms_table_content">
        <table class="nyms_table">
            <thead>
            <tr>
                <th><?php build_sorter_link("observations.php?", "ObservationID", "Observation"); ?></th>
                <th><?php build_sorter_link("observations.php?", "BINOMIAL", "Species"); ?></th>
                <th><?php build_sorter_link("observations.php?", "ParkName", "Park"); ?></th>
                <th><?php build_sorter_link("observations.php?", "walkDate", "Date"); ?></th>
            </tr>
            </thead>
            <?php foreach ($observations as $row) { ?>
                <tr>
                    <td style="width: 20%;">
                        <?php echo "# " . $row['ObservationID']; ?></a>
                    </td>
                    <td style="width: 30%;">
                        <a href="../mushrooms/mushroom.php?mushroom_id=<?php echo $row['MushroomID']; ?>">
                            <?php echo $row['BINOMIAL']; ?></a>
                    </td>
                    <td style="width: 30%;">
                        <?php echo $row['ParkName']; ?>
                    </td>
                    <td style="width: 20%;">
                        <?php echo $row['walkDate']; ?>
                    </td>
                </tr>
            <?php } ?>
        </table>
        <?php add_pagination("observations.php"); ?>
    </div>
    <?php addScripts(); ?>
    </body>
    </html>
<?php

