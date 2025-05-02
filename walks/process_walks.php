<?php
require_once '../process.php';
$mysqli = new mysqli('localhost', 'root', '', 'walkie') or die(mysqli_connect_error($mysqli));

$id = 0;
$site_id = "";
$update = false;
$walk_id = 0;

session_start();

if (isset($_POST["site_filter_walks"])) {
    $site_filter = $_POST["site_filter_walks"];
    $_SESSION["site_filter_walks"] = $site_filter;
    if ($site_filter == "all_sites_walks") {
        unset($_SESSION["site_filter_walks"]);
        unset($_SESSION["selected_sites_walks"]);
    }
}

if (isset($_POST["selected_site_walks"])) {
    $selected_site = $_POST["selected_site_walks"];
    if (!isset($_SESSION['selected_sites_walks'])) {
        $_SESSION['selected_sites_walks'] = array();
    }
    if (!in_array($selected_site, $_SESSION['selected_sites_walks'])) {
        $_SESSION['selected_sites_walks'][] = $selected_site;
    }
    asort($_SESSION['selected_sites_walks']);
    $sites_list_str = getSitesListString();
}

if (isset($_POST["save_sites_walks"])) {
    $params = array();
    if (isset($_SESSION['from_date_walks']) && isset($_SESSION['to_date_walks'])) {
        $params["from_date_walks"] = $_SESSION['from_date_walks'];
        $params["to_date_walks"] = $_SESSION['to_date_walks'];
    }
    header("location: walks.php?" . update_parameters($params));
}

if (isset($_POST["date_filter_walks"])) {

    $date_filter = $_POST["date_filter_walks"];
    $_SESSION["date_filter_walks"] = $date_filter;

    if ($date_filter == "all_dates_walks") {
        unset($_SESSION["date_filter_walks"]);
        unset($_SESSION["from_date_walks"]);
        unset($_SESSION["to_date_walks"]);
        unset($_SESSION["date_filter_applied_walks"]);
        header("location: walks.php?" . update_parameters(array('from_date_walks' => null, 'to_date_walks' => null)));
    }
}

if (isset($_POST["date_filter_applied_walks"])) {
    $_SESSION["date_filter_applied_walks"] = true;
}

function getSitesListString()
{
    $sites_list_str = "";
    if (isset($_SESSION['selected_sites_walks'])) {
        foreach ($_SESSION['selected_sites_walks'] as $site) {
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

    $query = "SELECT * FROM walk";
    $params_array = array();

    if (isset($_SESSION['selected_sites_walks'])) {
        $index = 0;
        foreach ($_SESSION['selected_sites_walks'] as $site_id) {
            if ($index == 0) {
                $query .= " WHERE site_id = ( ? )";
                array_push($params_array, $site_id);
            } else {
                $query .= " OR site_id = ( ? ) ";
                array_push($params_array, $site_id);
            }
            $index++;
        }
    }

    if (isset($_GET['from_date_walks']) && isset($_GET['to_date_walks'])) {

        $_SESSION['from_date_walks'] = $_GET['from_date_walks'];
        $_SESSION['to_date_walks'] = $_GET['to_date_walks'];

        if (isset($_SESSION['selected_sites_walks'])) {
            $query .= " AND date BETWEEN ? AND ?";
        } else {
            $query .= " WHERE date BETWEEN ? AND ?";
        }

        array_push($params_array, $_GET['from_date_walks'], $_GET['to_date_walks']);
    }

    if (isset($_GET['order_by'])) {
        $query .= " ORDER BY " . $order_by . " " . $order;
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

    return $result;
}

if (isset($_GET["walk_id"])) {
    $walk_id = $_GET["walk_id"];
    header("location: walk.php");
}
?>


