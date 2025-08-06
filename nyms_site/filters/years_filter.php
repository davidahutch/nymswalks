<?php

function show_years_filter()
{
    $from_year_value = (isset($_SESSION['from_year'])) ? $_SESSION['from_year'] : 2009;
    $to_year_value = (isset($_SESSION['to_year'])) ? $_SESSION['to_year'] : date("Y");
    $years_filter_string = "all years";
    $from_years = array();
    for ($i = 2009; $i <= 2025; $i++) {
        $from_years[] = $i;
    }
    $to_years = array();
    for ($i = $from_year_value; $i <= 2025; $i++) {
        $to_years[] = $i;
    }
    if ((isset($_SESSION['year_filter_applied']))) {
        $years_filter_string = "years: " . $from_year_value . " to " . $to_year_value;
    }
    ?>

    <details class="nyms_filter_details">
        <summary class="nyms_filter_summary"><?php echo $years_filter_string ?></summary>
            <div style="padding: 12px;">
                <form method="post">
                    <div class="form-group">
                        from:
                        <select class="nyms_select_inline" name='from_year' id='from_year'>
                            <?php foreach ($from_years as $year):
                                $selected = $year == $from_year_value ? 'selected="selected"' : '';
                                echo '<option value="' . $year . '" ' . $selected . '>&nbsp;' . $year . '</option>';
                            endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        to:
                        <select class="nyms_select_inline" name='to_year' id='to_year'>
                            <?php foreach ($to_years as $year):
                                $selected = $year == $to_year_value ? 'selected="selected"' : '';
                                echo '<option value="' . $year . '" ' . $selected . '>&nbsp;' . $year . '</option>';
                            endforeach; ?>
                        </select>
                    </div>
                    <button class="nyms_btn" type="submit">apply</button>
                    <button class="nyms_btn" type="submit" name="reset_years" value="reset_years">reset</button>
                </form>
            </div>
        </details>
    <?php
}
function apply_years_filter($items)
{
    $from_year = (isset($_SESSION["from_year"])) ? intval($_SESSION["from_year"]) : 2009;
    $to_year = (isset($_SESSION["to_year"])) ? intval($_SESSION["to_year"]) : intval(date("Y"));
    $year_filtered_items = array();
    foreach ($items as $item) {
        $item_data = array();
        $item_data['id'] = $item['id'];
        $item_data['name'] = $item['name'];
        $item_data['years'] = array();
        for ($i = $from_year; $i <= $to_year; $i++) {
            $item_data['years'][$i] = $item['years'][$i];
        }
        $year_filtered_items[] = $item_data;
    }
    return $year_filtered_items;
}

