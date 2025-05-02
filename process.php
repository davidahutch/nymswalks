<?php

$mysqli = new mysqli('localhost', 'root', '', 'walkie');

$page = 1;
$num_results_on_page = 10;
$from_date = null;
$to_date = null;
$order_by = "";
$order = "";
$total_pages = 0;

if (isset($_GET["edit"])) {
    $id = $_GET["edit"];
    header("location:" . $id . "/" . $id . ".php?page=1");
}

function get_table_description($table_name, $is_filtered)
{
    global $total_pages;
    global $page;

    $filter_title = "";
    if (isset($_GET['from_date']) && isset($_GET['to_date'])) {
        $filter_title = "filtered ";
    }
    if ($is_filtered) {
        $filter_title = "filtered ";
    }

    $title = ($total_pages < 10) && strlen($filter_title) == 0  ? "all " . $table_name :
        $filter_title . " " . $table_name . " " . (($page - 1) * 10 + 1) . " to " . min((($page - 1) * 10 + 10),
            $total_pages) . " of " . $total_pages;

    echo $title;
}

function build_pagination_link($view, $page, $text)
{
    $page_link = update_parameters(array('page' => $page));
    $link = "<li class=\"page-item\"><a href=\"$view?$page_link\">$text</a></li>";
    echo $link;
}

function getSitesList()
{
    global $mysqli;
    $sites = $mysqli->query("SELECT * FROM site");
    while ($row = $sites->fetch_array()) {
        $data[] = $row;
    }
    return $data;
}

function getSpeciesList()
{
    global $mysqli;
    $sites = $mysqli->query("SELECT * FROM species ORDER BY BINOMIAL");
    while ($row = $sites->fetch_array()) {
        $data[] = $row;
    }
    return $data;
}

function getAreasList()
{
    global $mysqli;
    $sites = $mysqli->query("SELECT * FROM area");
    while ($row = $sites->fetch_array()) {
        $data[] = $row;
    }
    return $data;
}

function getSiteName($site_id)
{
    global $mysqli;
    $sites = $mysqli->query("SELECT * FROM site WHERE ID = $site_id");
    $row = $sites->fetch_array();
    return $row['NAME'];
}

function getAreaName($area_id)
{
    global $mysqli;
    $sites = $mysqli->query("SELECT * FROM area WHERE ID = $area_id");
    $row = $sites->fetch_array();
    return $row['NAME'];
}

function update_parameters($updates)
{
    $params_array = $_GET;

//    if(isset($_SESSION['from_date'])){
//        $params_array['from_date'] = $_SESSION['from_date'];
//    }
//    if(isset($_SESSION['to_date'])){
//        $params_array['to_date'] = $_SESSION['to_date'];
//    }

    foreach ($updates as $update_key => $update_value) {
        if ($update_value == null) {
            unset($params_array[$update_key]);
        } else {
            $params_array[$update_key] = $update_value;
        }
    }

    $sorted_params = array();
    if (isset($params_array['walk'])) {
        $sorted_params['walk'] = $params_array['walk'];
    }
    if (isset($params_array['from_date_obs'])) {
        $sorted_params['from_date_obs'] = $params_array['from_date_obs'];
        $sorted_params['to_date_obs'] = $params_array['to_date_obs'];
    }
    if (isset($params_array['from_date_walks'])) {
        $sorted_params['from_date_walks'] = $params_array['from_date_walks'];
        $sorted_params['to_date_walks'] = $params_array['to_date_walks'];
    }
    if (isset($params_array['order_by'])) {
        $sorted_params['order_by'] = $params_array['order_by'];
    }
    if (isset($params_array['order'])) {
        $sorted_params['order'] = $params_array['order'];
    }
    if (isset($params_array['page'])) {
        $sorted_params['page'] = $params_array['page'];
    }

    return http_build_query($sorted_params, '', null);
}

function get_checked_value($value_name, $value, $is_default)
{
    if (isset($_SESSION[$value_name])) {
        if ($_SESSION[$value_name] == $value) {
            return 'checked="checked"';
        }
    }
    if ($is_default) {
        return 'checked="checked"';
    }
    return '';
}

function getSpeciesName($species_id)
{
    global $mysqli;
    $species = $mysqli->query("SELECT * FROM species WHERE ID = $species_id");
    $row = $species->fetch_array();
    return $row['BINOMIAL'];
}