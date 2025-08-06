<?php

function show_months_filter()
{
    $months_list = $_SESSION["months_list"];
    $all_months = isset($_SESSION["all_months"]) ? $_SESSION["all_months"] : true;
    if ($all_months) {
        $months_filter_string = "all months";
    } else if (empty($months_list)) {
        $months_filter_string = "no months selected!";
    } else {
        $months_filter_string = "selected months: " . getListString($_SESSION["months_list"], getAllMonthsList(), true);
    }
    ?>
    <details class="nyms_filter_details">
        <summary class="nyms_filter_summary"><?php echo $months_filter_string ?></summary>
            <div style="padding: 12px; margin-top: 10px;">
                <form id="filter_parks_form" method="POST">
                    <div class="form-group">
                        <button class="nyms_btn" type="submit" onclick="showLoadingMessage()">apply</button>
                        <br>
                        <br>
                        <input type="hidden" name="all_months" value="0"/>
                        <input type="checkbox" name="all_months" id="all_months"
                               value="all_months" <?php echo $all_months ? 'checked="true"' : '' ?>>
                        <label class="nyms_filter_label" for="all_months">All Months</label>
                        <br>
                        <br>
                        <div id="month_checkboxes">
                            <?php for ($i = 1; $i <= 12; $i++) { ?>
                                <input type="checkbox" name="selected_months[]" class="month_chkbox"
                                       value="<?php echo $i ?>"
                                    <?php echo ($all_months || in_array($i, $_SESSION["months_list"])) ? 'checked="true"' : '' ?>>
                                <label class="nyms_filter_label"><?php echo getAllMonthsList()[$i - 1]['name']; ?></label>
                                <br>
                            <?php } ?>
                        </div>
                    </div>
                </form>
            </div>
        </details>
    <?php
}
function apply_months_filter($items)
{
    if (isset($_SESSION['months_list']) && sizeof($_SESSION['months_list']) < 12) {
        $selected_items = array();
        foreach ($items as $item) {
            if (in_array($item['MONTH'], $_SESSION['months_list'])) {
                $selected_items[] = $item;
            }
        }
        $items = $selected_items;
    }
    return $items;
}