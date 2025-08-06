<?php

function show_broadgroups_filter()
{
    $broadgroups_list = $_SESSION["broadgroups_list"];
    $all_broadgroups = isset($_SESSION["all_broadgroups"]) ? true : false;
    $all_broadgroups_list = getAllBroadGroupsList();

    if ($all_broadgroups) {
        $broadgroups_filter_string = "all broad groups";
    } else if (empty($broadgroups_list)) {
        $broadgroups_filter_string = "no broad groups selected!";
    } else {
        $broadgroups_filter_string = "selected broad groups: "
            . getListString($broadgroups_list, $all_broadgroups_list, true);
    }
    ?>

    <details class="nyms_filter_details">
        <summary class="nyms_filter_summary"><?php echo $broadgroups_filter_string ?></summary>
        <div class="nyms_filter_details_content">
            <form id="filter_parks_form" method="POST">
                <div class="form-group">
                    <button class="nyms_btn" type="submit" onclick="showLoadingMessage()">apply</button>
                    <br>
                    <br>

                    <input type="hidden" name="all_broadgroups" value="0"/>
                    <input type="checkbox" name="all_broadgroups" id="all_broadgroups"
                           value="all_broadgroups" <?php echo $all_broadgroups ? 'checked="true"' : '' ?>
                    <label class="nyms_filter_label" for="all_broadgroups"> &nbsp; All Broad Groups</label>
                    <br>
                    <br>
                    <div id="broadgroups_checkboxes">
                        <?php foreach (getAllBroadGroupsList() as $broadgroup): ?>
                            <input type="checkbox" name="selected_broadgroups[]" class="broadgroup_chkbox"
                                   value="<?php echo $broadgroup['id'] ?>"
                                <?php echo (in_array($broadgroup['id'], $_SESSION["broadgroups_list"])) ? 'checked="true"' : ''; ?>>
                            <label class="nyms_filter_label"
                                   for="<?php echo $broadgroup['id'] ?>"><?php echo $broadgroup['name'] ?></label>
                            <br>
                        <?php endforeach; ?>
                    </div>
                </div>
            </form>
        </div>
    </details>
    <?php
}

function apply_broadgroups_filter($items, $broadgroups_id_column)
{
    if (!empty($_SESSION["broadgroups_list"]) &&
        sizeof($_SESSION["broadgroups_list"]) < sizeof(getAllBroadGroupsList())) {
        $selected_items = array();
        foreach ($items as $item) {
            if (in_array($item[$broadgroups_id_column], $_SESSION["broadgroups_list"])) {
                $selected_items[] = $item;
            }
        }
        $items = $selected_items;
    }
    return $items;
}