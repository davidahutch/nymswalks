<?php

function show_sp_entries_filter()
{
    $sp_entries_display = isset($_SESSION['sp_entries_display']) ? $_SESSION['sp_entries_display'] : '0';
    $options = array(array(0, 'all sp. entries'), array(1, 'no sp. entries'), array(2, 'listed sp. entries'));
    ?>
    <details class="nyms_filter_details">
        <summary class="nyms_filter_summary"><?php echo $options[$sp_entries_display][1] ?></summary>
        <div style="padding: 12px; margin-top: 10px;">
            <form method="POST">
                <?php foreach ($options as $option):
                    $checked = $option[0] == $sp_entries_display ? 'checked="checked"' : '';
                    ?>
                    <input type="radio" name="sp_entries_display" id="sp_entries_display" value="<?php echo $option[0]?>" <?php echo $checked ?>/>
                    <label class='nyms_filter_label' for="sp_entries_display"><?php echo $option[1] ?></label>
                    <br>
                <?php endforeach; ?>
                <br>
                <button class="nyms_btn" type="submit" onclick="showLoadingMessage()">apply</button>
            </form>
        </div>
    </details>
    <?php
}

function apply_sp_entries_filter($items, $mushroom_id_column, $mushroom_name_column)
{
    if ($_SESSION['sp_entries_display'] == 1) {
        $non_sp_items = array();
        foreach ($items as $item) {
            $name = $item[$mushroom_name_column];
            if (!((str_contains($name, 'sp.')) || (str_contains($name, 'spp.')))) {
                $non_sp_items[] = $item;
            }
        }
        $items = $non_sp_items;
    }
    elseif ($_SESSION['sp_entries_display'] == 2) {
        if(!isset($_SESSION['sp_inclusions'])) {
            $_SESSION['sp_inclusions'] = getSpInclusions();
        }
        $listed_sp_items = array();
        foreach ($items as $item) {
            $name = $item[$mushroom_name_column];
            if (!((str_contains($name, 'sp.')) || (str_contains($name, 'spp.')))) {
                $listed_sp_items[] = $item;
            }
            elseif(in_array($item[$mushroom_id_column], $_SESSION['sp_inclusions'])) {
                $listed_sp_items[] = $item;
            }
        }
        $items = $listed_sp_items;
    }
    return $items;
}