<?php

function show_dates_filter()
{
    $from_date_value = (isset($_SESSION['from_date'])) ? $_SESSION['from_date'] : date("Y-m-d");
    $to_date_value = (isset($_SESSION['to_date'])) ? $_SESSION['to_date'] : date("Y-m-d");
    $dates_filter_string = "all dates";
    if ((isset($_SESSION['date_filter_applied']))) {
        $dates_filter_string = date("M d, Y", strtotime($from_date_value))
            . " to " . date("M d, Y", strtotime($to_date_value));
    }
    ?>

    <details class="nyms_filter_details">
        <summary class="nyms_filter_summary"><?php echo $dates_filter_string ?></summary>
        <div class="nyms_filter_details_content">
                <form method="post">
                    <div class="nyms_form_group">
                        from:
                        <input class="nyms_date_input" type="date" id='from_date' name='from_date'
                               value=<?php echo $from_date_value; ?>
                               class="form-control">
                    </div>
                    <div class="nyms_form_group">
                        to:
                        <input class="nyms_date_input" type="date" id='to_date' name='to_date'
                               value=<?php echo $to_date_value; ?>
                               class="form-control">
                    </div>
                    <button class="nyms_btn" type="submit">apply</button>
                    <button class="nyms_btn" type="submit" name="reset_dates" value="reset_dates">reset</button>
                </form>
            </div>
        </details>
    <?php
}
function apply_dates_filter($items, $date_column)
{
    if (isset($_SESSION['date_filter_applied'])) {
        $start = strtotime($_SESSION['from_date']);
        $end = strtotime($_SESSION['to_date']);
        $selected_items = array();

        foreach ($items as $item) {
            $item_date = strtotime($item[$date_column]);
            if ($item_date >= $start && $item_date <= $end) {
                $selected_items[] = $item;
            }
        }
        return $selected_items;
    }
    return $items;
}
