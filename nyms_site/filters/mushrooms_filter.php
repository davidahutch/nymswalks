<?php

function show_mushroom_filter()
{
    $mushrooms_filter_string = "all species";
    if ((isset($_SESSION["mushrooms_list"])) && !empty($_SESSION["mushrooms_list"])) {
        $mushrooms_filter_string = "selected species: "
            . getListString($_SESSION["mushrooms_list"], getAllMushroomsList(), true);
    }
    ?>
    <details class="nyms_filter_details">
        <summary class="nyms_filter_summary"><?php echo $mushrooms_filter_string ?></summary>
            <div style="padding: 12px; margin-top: 10px;">
                <form method="POST">
                    <div class="form-group">
                        <select class='nyms_select' name='mushroom_selection' id='mushroom_selection' name='mushroom_selection'>
                            <option value="">&nbsp;add to species list...</option>
                            <?php
                            foreach (getFilteredMushroomsList() as $mushroom):
                                echo '<option value="' . $mushroom['id'] . '">' . $mushroom['name'] . '</option>';
                            endforeach;
                            ?>
                        </select>
                    </div>
                    <button class="nyms_btn" type="submit">apply</button>
                    <button class="nyms_btn" type="submit" name="reset_mushrooms" value="reset_mushrooms">reset</button>
                </form>
            </div>
        </details>
    <?php
}

function apply_mushrooms_filter($items, $mushroom_id_column)
{
    if (!empty($_SESSION["mushrooms_list"])) {
        $selected_items = array();
        foreach ($items as $item) {
            if (in_array($item[$mushroom_id_column], $_SESSION["mushrooms_list"])) {
                $selected_items[] = $item;
            }
        }
        return $selected_items;
    }
    return $items;
}
