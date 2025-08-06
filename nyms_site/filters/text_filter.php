<?php
function show_text_filter()
{
    if (isset($_SESSION['text_filter_list']) && !empty($_SESSION['text_filter_list'])) {
        $text_filter_string = "names containing:  " . getListString($_SESSION['text_filter_list'], null, true);
    } else {
        $text_filter_string = "use text filters...";
    }
    ?>
    <details class="nyms_filter_details">
        <summary class="nyms_filter_summary"><?php echo $text_filter_string ?></summary>
            <div style="padding: 12px; margin-top: 10px;">
                <form method="POST">
                    <div class="form-group">

                        <input type="text" id="text_filter" name="text_filter"
                               style="width: 150px; height: 24px; padding: 0px;"
                               value="enter text"
                               class="form-control"
                               autofocus>
                    </div>
                    <button class="nyms_btn" type="submit">apply</button>
                    <button class="nyms_btn" type="submit" name="reset_text_filter" value="reset_text_filter">reset</button>
                </form>
            </div>
        </details>
    <?php
}

function apply_text_filter($items, $search_column)
{
    if (!empty($_SESSION["text_filter_list"])) {
        $selected_items = array();
        foreach ($items as $item) {
            foreach ($_SESSION["text_filter_list"] as $search_string) {
                if (str_contains(strtolower($item[$search_column]), strtolower($search_string))) {
                    $selected_items[] = $item;
                }
            }
        }
        return $selected_items;
    }
    return $items;
}
