<?php

function show_parks_set_filter()
{
    $all_parks = isset($_SESSION["all_parks"]) ? $_SESSION["all_parks"] : true;
    $nyc_parks = isset($_SESSION["nyc_parks"]) ? $_SESSION["nyc_parks"] : true;
    $non_nyc_parks = isset($_SESSION["non_nyc_parks"]) ? $_SESSION["non_nyc_parks"] : true;
    $exclude_rv_parks = isset($_SESSION["exclude_rv_parks"]) ? $_SESSION["exclude_rv_parks"] : false;
    $parks_set_type = isset($_SESSION['parks_set_type']) ? $_SESSION['parks_set_type'] : '0';
    $set_options = array(array(0, 'in any of the selected parks'), array(1, 'in all of the selected parks'));

    if (empty($_SESSION["parks_list"])) {
        $walks_filter_string = "no parks selected!";
    } else {
        $walks_filter_string = $parks_set_type == '0' ? "any of: " : "all of: ";
        if ($all_parks) {
            $walks_filter_string .= "all parks";
            if ($exclude_rv_parks) {
                $walks_filter_string .= "  (excl. rarely visited)";
            }
        } else {
            $walks_filter_string .= getListString($_SESSION["parks_list"], getAllParksList(), true);
        }
    }
    ?>
    <details class="nyms_filter_details">
        <summary class="nyms_filter_summary"><?php echo $walks_filter_string ?></summary>
        <div style="padding: 12px; margin-top: 10px;">
            <form id="filter_parks_form" method="POST">
                <div class="form-group">
                    <button class="nyms_btn" type="submit" onclick="showLoadingMessage()">apply</button>
                    <br>
                    <br>
                    <?php foreach ($set_options as $option):
                        $checked = $option[0] == $parks_set_type ? 'checked="checked"' : '';
                        ?>
                        <input type="radio" name="parks_set_type" id="parks_set_type"
                               value="<?php echo $option[0] ?>" <?php echo $checked ?>/>
                        <label class='nyms_filter_label' for="parks_set_type"><?php echo $option[1] ?></label>
                        <br>
                    <?php endforeach; ?>
                    <br>
                    <input type="hidden" name="all_parks" value="0"/>
                    <input type="checkbox" name="all_parks" id="all_parks"
                           value="all_parks" <?php echo $all_parks ? 'checked="true"' : '' ?>>
                    <label class="nyms_filter_label" for="toggle_all_parks">All Parks</label>
                    <br>
                    <input type="hidden" name="nyc_parks" value="0"/>
                    <input type="checkbox" name="nyc_parks" id="nyc_parks"
                           value="nyc_parks" <?php echo $nyc_parks ? 'checked="true"' : '' ?>>
                    <label class="nyms_filter_label" for="nyc_parks">NYC Parks</label>
                    <br>
                    <input type="hidden" name="non_nyc_parks" value="0"/>
                    <input type="checkbox" name="non_nyc_parks" id="non_nyc_parks"
                           value="non_nyc_parks" <?php echo $non_nyc_parks ? 'checked="true"' : '' ?>>
                    <label class="nyms_filter_label" for="non_nyc_parks">NON-NYC Parks</label>
                    <br><br>
                    <input type="hidden" name="exclude_rv_parks" value="0"/>
                    <input type="checkbox" name="exclude_rv_parks" id="exclude_rv_parks"
                           value="exclude_rv_parks" <?php echo $exclude_rv_parks ? 'checked="true"' : '' ?>>
                    <label class="nyms_filter_label" for="exclude_rv_parks">Exclude Rarely Visited</label>
                    <br><br>
                    <div id="park_checkboxes">
                        <?php foreach (getAllParksList() as $park):
                            ?>
                            <input type="checkbox" name="selected_parks[]" value="<?php echo $park['id'] ?>"
                                <?php
                                echo (in_array($park['id'], $_SESSION["parks_list"])) ? 'checked="true"' : '';
                                echo ' class="' . $park['type'] . '"';
                                ?>>
                            <label style="font-weight: normal;" for="<?php echo $park['id'] ?>">
                                &nbsp; <?php echo $park['name'] ?></label>
                            <br>
                        <?php endforeach; ?>
                    </div>
                </div>
            </form>
        </div>
    </details>
    <?php
}

function apply_parks_set_filter($items, $park_id_column)
{
    $fitems = apply_parks_filter($items, $park_id_column);
    $parks_set_type = $_SESSION['parks_set_type'];

    if ($parks_set_type == 1) {
        $parks_species = getAllParkSpecies();
        $selected_items = array();
        foreach ($fitems as $item) {
            $item_in_set = "true";
            foreach ($_SESSION["parks_list"] as $park_id) {
                if(!(in_array($item['id'], $parks_species[$park_id]))) {
                    $item_in_set = "false";
                    break;
                }
            }
            if($item_in_set == "true") {
                $selected_items[] = $item;
            }
        }
        $fitems = $selected_items;
    }
    return $fitems;
}