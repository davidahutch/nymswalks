<?php
function show_walks_filter()
{
    $exclude_small_walks = isset($_SESSION["exclude_small_walks"]) ? $_SESSION["exclude_small_walks"] : false;
    $walks_filter_string = "all walk sizes";
    if ($exclude_small_walks) {
        $walks_filter_string = "walk sizes > 10 observations";
    }
    ?>
    <details class="nyms_filter_details">
        <summary class="nyms_filter_summary"><?php echo $walks_filter_string ?></summary>
            <div style="padding: 12px; margin-top: 10px;">
                <form id="filter_parks_form" method="POST">
                    <input type="hidden" name="exclude_small_walks" value="0"/>
                    <input type="checkbox" name="exclude_small_walks" id="exclude_small_walks"
                           value="exclude_small_walks" <?php echo $exclude_small_walks ? 'checked="true"' : '' ?>>
                    <label class="nyms_filter_label" for="exclude_small_walks">exclude small walks</label>
                    <br>
                    <br>
                    <button class="nyms_btn" type="submit" onclick="showLoadingMessage()">apply</button>
                </form>
            </div>
        </details>
    <?php
}
function apply_walks_filter($items)
{
    if ($_SESSION["exclude_small_walks"] == "exclude_small_walks") {
        $selected_items = array();
        foreach ($items as $item) {
            if (intval($item['ObsCount']) > 10) {
                $selected_items[] = $item;
            }
        }
        $items = $selected_items;
    }
    return $items;
}
