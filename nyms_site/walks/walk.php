<?php session_start(); ?>

<!doctype html>
<html lang="en" style="height: 100%">

<?php
require_once 'process_walks.php';
$walk_data = getWalk();
$observations = getWalkObservations();
$page_description = "walk: " . $walk_data['WALK_NAME'];
$_SESSION['page_description'] = $page_description;
add_document_head($page_description);
add_page_header(get_table_description(trim($walk_data['WALK_NAME']), false, "Species"));
addSideNav(array(), array('page_size'));
add_overlays();
?>
<div class="nyms_table_content">
    <table class="nyms_table">
        <thead>
        <tr>
            <th><?php build_sorter_link("walk.php?", "BINOMIAL", "Name"); ?></th>
        </tr>
        </thead>
        <?php foreach ($observations as $observation) { ?>
            <tr>
                <td style="width: 360px;">
                    <a href="../mushrooms/mushroom.php?mushroom_id=<?php echo $observation['MushroomID'] ?>">
                        <?php echo $observation['BINOMIAL'] ?></a>
                </td>
            </tr>
        <?php } ?>
    </table>
    <?php add_pagination("walk.php"); ?>
</div>
</body>
</html>