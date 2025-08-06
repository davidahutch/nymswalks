<?php
include 'broadgroups_filter.php';
include 'dates_filter.php';
include 'months_filter.php';
include 'mushrooms_filter.php';
include 'parks_filter.php';
include 'text_filter.php';
include 'walks_filter.php';
include 'years_filter.php';
include 'view_editors.php';
include 'sp_entries_filter.php';
include 'obs_count_filter.php';
include 'parks_set_filter.php';

if (isset($_POST['clear_filters'])) {

    $_SESSION["parks_list"] = array();
    foreach ($_SESSION["all_parks_list"] as $park) {
        $_SESSION["parks_list"][] = $park['id'];
    }
    $_SESSION["all_parks"] = "true";
    unset($_SESSION['parks_list']);
    unset($_SESSION["nyc_parks"]);
    unset($_SESSION["non_nyc_parks"]);
    unset($_SESSION["exclude_rv_parks"]);

    $_SESSION["from_date"] = date("Y-m-d");
    $_SESSION["to_date"] = date("Y-m-d");
    unset($_SESSION["date_filter_applied"]);

    $_SESSION["from_year"] = 2009;
    $_SESSION["to_year"] = date("Y");
    unset($_SESSION["year_filter_applied"]);

    $_SESSION["months_list"] = array();
    foreach ($_SESSION["all_months_list"] as $month) {
        $_SESSION["months_list"][] = $month['id'];
    }
    $_SESSION["all_months"] = "true";
    $_SESSION["time_data_period_years"] = 1;
    $_SESSION["time_data_period_months"] = 1;

    $_SESSION["all_broadgroups"] = true;
    $_SESSION["broadgroups_list"] = array();
    foreach ($_SESSION["all_broadgroups_list"] as $broadgroup) {
        $_SESSION["broadgroups_list"][] = $broadgroup['id'];
    }

    unset($_SESSION["mushrooms_list"]);
    unset($_SESSION["broadgroups_list"]);
    unset($_SESSION["text_filter_list"]);

    unset($_SESSION["exclude_small_walks"]);
    unset($_SESSION["sp_entries_display"]);
    unset($_SESSION["obs_count_display"]);
    unset($_SESSION["parks_set_type"]);
}



