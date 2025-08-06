<?php

function show_obs_count_filter()
{
    $obs_count_display = isset($_SESSION['obs_count_display']) ? $_SESSION['obs_count_display'] : '0';
    $options = array(array(0, 'observation count > 0'), array(1, 'observation count > 1'),
        array(2, 'observation count > 2'), array(3, 'observation count > 5'), array(4, 'observation count > 10'));
    ?>
    <details class="nyms_filter_details">
        <summary class="nyms_filter_summary"><?php echo $options[$obs_count_display][1] ?></summary>
        <div style="padding: 12px; margin-top: 10px;">
            <form method="POST">
                <?php foreach ($options as $option):
                    $checked = $option[0] == $obs_count_display ? 'checked="checked"' : '';
                    ?>
                    <input type="radio" name="obs_count_display" id="obs_count_display"
                           value="<?php echo $option[0] ?>" <?php echo $checked ?>/>
                    <label class='nyms_filter_label' for="obs_count_display"><?php echo $option[1] ?></label>
                    <br>
                <?php endforeach; ?>
                <br>
                <button class="nyms_btn" type="submit" onclick="showLoadingMessage()">apply</button>
            </form>
        </div>
    </details>
    <?php
}

function apply_obs_count_filter($items)
{
    $obs_count_lookups = array(0, 1, 2, 5, 10);
    $obs_counted_items = array();
    $obs_count_display = $obs_count_lookups[$_SESSION['obs_count_display']];
    if ($obs_count_display > 0) {
        foreach ($items as $item) {
            if ($item['obs_count'] > $obs_count_display) {
                array_push($obs_counted_items, $item);
            }
        }
        $items = $obs_counted_items;
    }
    return $items;
}