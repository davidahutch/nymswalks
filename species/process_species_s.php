<?php
require_once '../process.php';
$mysqli = new mysqli('localhost', 'root', '', 'walkie') or die(mysqli_connect_error($mysqli));

$id = 0;
$walk_id = "";
$species_id = "";
$update = false;

session_start();

function load_species_data()
{
    global $mysqli;

    if (isset($_GET['species_id'])) {
        $_SESSION['species_id'] = $_GET['species_id'];
    }

    $query = "SELECT * FROM species WHERE ID = ? ";
    $params_array = array();
    $params_array[] = $_SESSION['species_id'];

    $stmt = $mysqli->prepare($query);
    $stmt->execute($params_array);

    $result = $stmt->get_result();
    $stmt->close();
    $row = $result->fetch_array();

    return $row;
}

function load_observations()
{
    global $mysqli;
    global $page;
    global $num_results_on_page;
    global $total_pages;

    if (isset($_GET['page'])) {
        $page = $_GET['page'];
    }

    $calc_page = ($page - 1) * $num_results_on_page;

    $query = "SELECT * FROM observation INNER JOIN walk ON walk.ID = observation.walk_ID WHERE observation.SPECIES_ID = ? ";

    $params_array = array();
    $params_array[] = $_SESSION['species_id'];

    if (isset($_SESSION['selected_sites_spess'])) {
        $index = 0;
        foreach ($_SESSION['selected_sites_spess'] as $site_id) {
            if ($index == 0) {
                $query .= "AND (walk.SITE_ID = ( ? )";
                array_push($params_array, $site_id);
            } else {
                $query .= "OR walk.SITE_ID =( ? ) ";
                array_push($params_array, $site_id);
            }
            $index++;
        }

        $query .=")";
    }

    if (isset($_GET['from_date_spess']) && isset($_GET['to_date_spess'])) {

        $_SESSION['from_date_spess'] = $_GET['from_date_spess'];
        $_SESSION['to_date_spess'] = $_GET['to_date_spess'];
        $query .= " AND walk.DATE BETWEEN ? AND ?";
        array_push($params_array, $_GET['from_date_spess'], $_GET['to_date_spess']);
    }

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
        $observation_id = $row['ID'];
        $row['WALK_NAME'] = getWalkName($row['WALK_ID']);
        $results[] = $row;
    }
    echo $query;
    return $results;
}

function getWalkName($walk_id)
{
    $mysqli = new mysqli('localhost', 'root', '', 'walkie');
    $walks = $mysqli->query("SELECT * FROM walk WHERE ID = $walk_id");
    $row = $walks->fetch_array();
    return $row['NAME'];
}

if (isset($_POST["site_filter_spess"])) {
    $site_filter_spess = $_POST["site_filter_spess"];
    $_SESSION["site_filter_spess"] = $site_filter_spess;
    if ($site_filter_spess == "all_sites_spess") {
        unset($_SESSION["site_filter_spess"]);
        unset($_SESSION["selected_sites_spess"]);
    }
}

if (isset($_POST["selected_site_spess"])) {
    $selected_site = $_POST["selected_site_spess"];
    if (!isset($_SESSION['selected_sites_spess'])) {
        $_SESSION['selected_sites_spess'] = array();
    }
    if (!in_array($selected_site, $_SESSION['selected_sites_spess'])) {
        $_SESSION['selected_sites_spess'][] = $selected_site;
    }
    asort($_SESSION['selected_sites_spess']);
    $sites_list_str = getSitesListString();
}

if (isset($_POST["save_sites_spess"])) {

    $params = array();
    if (isset($_SESSION['from_date_spess']) && isset($_SESSION['to_date_spess'])) {
        $params["from_date_spess"] = $_SESSION['from_date_spess'];
        $params["to_date_spess"] = $_SESSION['to_date_spess'];
    }
    header("location: species_s.php?" . update_parameters($params));
}

if (isset($_POST["date_filter_spess"])) {

    $date_filter = $_POST["date_filter_spess"];
    $_SESSION["date_filter_spess"] = $date_filter;

    if ($date_filter == "all_dates_spess") {
        unset($_SESSION["date_filter_spess"]);
        unset($_SESSION["from_date_spess"]);
        unset($_SESSION["to_date_spess"]);
        unset($_SESSION["date_filter_applied_spess"]);
        header("location: species_s.php?" . update_parameters(array('from_date_spess' => null, 'to_date_spess' => null)));
    }
}

if (isset($_POST["date_filter_applied_spess"])){
    $_SESSION["date_filter_applied_spess"] = true;
}

function getSitesListString()
{
    $sites_list_str = "";
    if (isset($_SESSION['selected_sites_spess'])) {
        foreach ($_SESSION['selected_sites_spess'] as $site) {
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

    if (isset($_SESSION['selected_sites_spess'])) {
        $index = 0;
        foreach ($_SESSION['selected_sites_spess'] as $site_id) {
            if ($index == 0) {
                $query .= "WHERE walk.SITE_ID = ( ? )";
                array_push($params_array, $site_id);
            } else {
                $query .= "OR walk.SITE_ID =( ? ) ";
                array_push($params_array, $site_id);
            }
            $index++;
        }
    }

    if (isset($_GET['from_date_spess']) && isset($_GET['to_date_spess'])) {

        $_SESSION['from_date_spess'] = $_GET['from_date_spess'];
        $_SESSION['to_date_spess'] = $_GET['to_date_spess'];

        if (isset($_SESSION['selected_sites_spess'])) {
            $query .= " AND walk.DATE BETWEEN ? AND ?";
        } else {
            $query .= " WHERE walk.DATE BETWEEN ? AND ?";
        }

        array_push($params_array, $_GET['from_date_spess'], $_GET['to_date_spess']);
    }

    if (isset($_GET['order_by'])) {
        if($_GET['order_by'] == "species_name") {
            $query .= " ORDER BY species.BINOMIAL " . $order;
        }
        if($_GET['order_by'] == "walk_name") {
            $query .= " ORDER BY walk.NAME " . $order;
        }
        if($_GET['order_by'] == "walk_date") {
            $query .= " ORDER BY walk.DATE " . $order;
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

    echo $query;

    return $result;
}

function getCategoryName($category_id)
{
    global $mysqli;
    $category = $mysqli->query("SELECT * FROM category WHERE ID = $category_id");
    $row = $category->fetch_array();
    return $row['NAME'];
}
function getWalkDate($walk_id)
{
    global $mysqli;
    $walk = $mysqli->query("SELECT * FROM walk WHERE ID = $walk_id");
    $row = $walk->fetch_array();
    return $row['DATE'];
}
?>