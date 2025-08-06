<?php

function showPageSizeEditor()
{
    $rows_per_page = isset($_SESSION['rows_per_page']) ? $_SESSION['rows_per_page'] : 16;
    $page_sizes = array(array(1, 'rows per page: 16'), array(2, 'rows per page: 25'),
        array(3, 'rows per page: 50'), array(4, 'rows per page: 100'), array(5, 'rows per page: 200'));
    ?>
    <div class="nyms_form_group">
        <select class="nyms_select" name='rows_per_page' id='rows_per_page'
                name='rows_per_page'>
            <?php foreach ($page_sizes as $option):
                $selected = $option[0] == $rows_per_page ? 'selected="selected"' : '';
                echo '<option value="' . $option[0] . '" ' . $selected . '>&nbsp;' . $option[1] . '</option>';
            endforeach; ?>
        </select>
    </div>
    <?php
}

function showYearsPeriodSettingsEditor()
{
    $period = $_SESSION['time_data_period_years'];
    $periods = array(array(1, 'data period: one year'), array(2, 'data period: two years'),
        array(3, 'data period: three years'), array(5, 'data period: five years'));
    ?>
    <div class="nyms_form_group">
        <select class="nyms_select" name='time_data_period_years' id='time_data_period_years'
                name='time_data_period_years'>
            <?php foreach ($periods as $option):
                $selected = $option[0] == $period ? 'selected="selected"' : '';
                echo '<option value="' . $option[0] . '" ' . $selected . '>&nbsp;' . $option[1] . '</option>';
            endforeach; ?>
        </select>
    </div>
    <?php
}


function showMonthsPeriodSettingsEditor()
{
    $period = isset($_SESSION['time_data_period_months']) ? $_SESSION['time_data_period_months'] : 1;
    $periods = array(array(1, 'data period: 1 month'), array(2, 'data period: 2 months'),
        array(3, 'data period: 3 months'));
    $start_month = isset($_SESSION['period_start_month']) ? $_SESSION['period_start_month'] : 1;
    $shortMonthNames = array();
    for ($i = 1; $i <= 12; $i++) {
        $shortMonthNames[] = date('M', mktime(0, 0, 0, $i, 10));
    }
    $seasonal_data_type = $_SESSION['seasonal_data_type'];
    $types = array(array('totals', 'show: observation totals'), array('averages', 'show: observation averages'));

    ?>
    <div class="nyms_form_group">
        <select class="nyms_select" name='time_data_period_months' id='time_data_period_months'
                name='time_data_period_months'>
            <?php foreach ($periods as $option):
                $selected = $option[0] == $period ? 'selected="selected"' : '';
                echo '<option value="' . $option[0] . '" ' . $selected . '>&nbsp;' . $option[1] . '</option>';
            endforeach; ?>
        </select>
    </div>
    <div class="nyms_form_group">
        <select class="nyms_select" name='period_start_month' id='period_start_month' name='period_start_month'>
            <?php for ($i = 0; $i < 12; $i++) {
                $selected = $shortMonthNames[$i] == $start_month ? 'selected="selected"' : '';
                echo '<option value="' . $shortMonthNames[$i] . '" ' . $selected . '>&nbsp; start month: ' . date('F', mktime(0, 0, 0, $i + 1, 10)) . '</option>';
            } ?>
        </select>
    </div>
    <div class="nyms_form_group">
        <select class="nyms_select" name='seasonal_data_type' id='seasonal_data_type' name='seasonal_data_type'>
            <?php foreach ($types as $option):
                $selected = $option[0] == $seasonal_data_type ? 'selected="selected"' : '';
                echo '<option value="' . $option[0] . '" ' . $selected . '>&nbsp;' . $option[1] . '</option>';
            endforeach; ?>
        </select>
    </div>
    <?php
}
