<?php
require_once '../process.php';
$mysqli = new mysqli('localhost', 'root', '', 'walkie') or die(mysqli_connect_error($mysqli));

$id = 0;
$walk_id = "";
$species_id = "";
$update = false;

session_start();

if (isset($_POST["site_filter_spe"])) {
    $site_filter_spe = $_POST["site_filter_spe"];
    $_SESSION["site_filter_spe"] = $site_filter_spe;
    if ($site_filter_spe == "all_sites_spe") {
        unset($_SESSION["site_filter_spe"]);
        unset($_SESSION["selected_sites_spe"]);
    }
}

if (isset($_POST["selected_site_spe"])) {
    $selected_site = $_POST["selected_site_spe"];
    if (!isset($_SESSION['selected_sites_spe'])) {
        $_SESSION['selected_sites_spe'] = array();
    }
    if (!in_array($selected_site, $_SESSION['selected_sites_spe'])) {
        $_SESSION['selected_sites_spe'][] = $selected_site;
    }
    asort($_SESSION['selected_sites_spe']);
    $sites_list_str = getSitesListString();
}

if (isset($_POST["save_sites_spe"])) {

    $params = array();
    if (isset($_SESSION['from_date_spe']) && isset($_SESSION['to_date_spe'])) {
        $params["from_date_spe"] = $_SESSION['from_date_spe'];
        $params["to_date_spe"] = $_SESSION['to_date_spe'];
    }
    header("location: observations.php?" . update_parameters($params));
}

if (isset($_POST["date_filter_spe"])) {

    $date_filter = $_POST["date_filter_spe"];
    $_SESSION["date_filter_spe"] = $date_filter;

    if ($date_filter == "all_dates_spe") {
        unset($_SESSION["date_filter_spe"]);
        unset($_SESSION["from_date_spe"]);
        unset($_SESSION["to_date_spe"]);
        unset($_SESSION["date_filter_applied_spe"]);
        header("location: observations.php?" . update_parameters(array('from_date_spe' => null, 'to_date_spe' => null)));
    }
}

if (isset($_POST["date_filter_applied_spe"])){
    $_SESSION["date_filter_applied_spe"] = true;
}

function getSitesListString()
{
    $sites_list_str = "";
    if (isset($_SESSION['selected_sites_spe'])) {
        foreach ($_SESSION['selected_sites_spe'] as $site) {
            $sites_list_str .= getSiteName($site) . ", ";
        }
        $sites_list_str = substr($sites_list_str, 0, -2);
    }
    return $sites_list_str;
}

function load_filtered_rows()
{
    global $mysqli;
    global $order_by;
    global $order;
    global $page;
    global $num_results_on_page;
    global $total_pages;

    if (isset($_GET['page'])) {
        $page = $_GET['page'];
    }
    $calc_page = ($page - 1) * $num_results_on_page;
    $order_by = isset($_GET['order_by']) ? $_GET['order_by'] : 'name';
    $order = isset($_GET['order']) ? $_GET['order'] : 'asc';

    $query = "SELECT * FROM species ";

    $params_array = array();

    if (isset($_GET['order_by'])) {
        if ($_GET['order_by'] == 'binomial') {
            $query .= " ORDER BY binomial " . $order;
        }

        if ($_GET['order_by'] == 'category_id') {
            $query .= " ORDER BY category_id " . $order;
        }

    }

    // store all matching walks total
    $stmt = $mysqli->prepare($query);
    $stmt->execute($params_array);
    $total_pages = $stmt->get_result()->num_rows;
    $stmt->close();

    // get page-delimited results
    $query .= " LIMIT ?, ?";

    array_push($params_array, $calc_page, $num_results_on_page);
    $stmt = $mysqli->prepare($query);
    $stmt->execute($params_array);
    $result = $stmt->get_result();
    $stmt->close();

    $results = array();
    while ($row = mysqli_fetch_assoc($result)) {
        $species_id = $row['ID'];
        $row['OBS_COUNT'] = getObservationCount($species_id);
        $results[] = $row;
    }

    echo $query;

    return $results;
}

function getCategoryName($category_id)
{
    global $mysqli;
    $category = $mysqli->query("SELECT * FROM category WHERE ID = $category_id");
    $row = $category->fetch_array();
    return $row['NAME'];
}

function getObservationCount($species_id){

    global $mysqli;

    $query = "SELECT * FROM observation WHERE observation.SPECIES_ID = ?";
    $params_array = array();
    $params_array[] = $species_id;
    $stmt = $mysqli->prepare($query);
    $stmt->execute($params_array);
    $occurences = $stmt->get_result()->num_rows;
    $stmt->close();

    return $occurences;
}
?>


