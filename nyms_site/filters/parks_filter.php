<?php

function show_parks_filter()
{
    $all_parks = isset($_SESSION["all_parks"]) ? $_SESSION["all_parks"] : true;
    $nyc_parks = isset($_SESSION["nyc_parks"]) ? $_SESSION["nyc_parks"] : true;
    $non_nyc_parks = isset($_SESSION["non_nyc_parks"]) ? $_SESSION["non_nyc_parks"] : true;
    $exclude_rv_parks = isset($_SESSION["exclude_rv_parks"]) ? $_SESSION["exclude_rv_parks"] : false;

    if (empty($_SESSION["parks_list"])) {
        $walks_filter_string = "no parks selected!";
    } else {
        if ($all_parks) {
            $walks_filter_string = "all parks";
            if ($exclude_rv_parks) {
                $walks_filter_string .= "  (excl. rarely visited)";
            }
        } else {
            $walks_filter_string = "selected parks: " . getListString($_SESSION["parks_list"], getAllParksList(), true);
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
                        <br>
                        <br>
                        <input type="hidden" name="exclude_rv_parks" value="0"/>
                        <input type="checkbox" name="exclude_rv_parks" id="exclude_rv_parks"
                               value="exclude_rv_parks" <?php echo $exclude_rv_parks ? 'checked="true"' : '' ?>>
                        <label class="nyms_filter_label" for="exclude_rv_parks">Exclude Rarely Visited</label>
                        <br>
                        <br>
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

function apply_parks_filter($items, $park_id_column)
{
    $selected_items = array();
    foreach ($items as $item) {
        if (in_array($item[$park_id_column], $_SESSION["parks_list"])) {
            $selected_items[] = $item;
        }
    }
    return $selected_items;
}
?>
