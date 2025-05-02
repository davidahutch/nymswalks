<?php
require_once '../process.php';
$mysqli = new mysqli('localhost', 'root', '', 'walkie') or die(mysqli_connect_error($mysqli));

$id = 0;
$area_id = "";
$update = false;
$walk_id = 0;

session_start();

if (isset($_POST["area_filter"])) {
    $area_filter = $_POST["area_filter"];
    $_SESSION["area_filter"] = $area_filter;
    if ($area_filter == "all_areas") {
        unset($_SESSION["area_filter"]);
        unset($_SESSION["selected_areas"]);
    }
}

if (isset($_POST["selected_area"])) {

    $selected_area = $_POST["selected_area"];

    if (!isset($_SESSION['selected_areas'])) {
        $_SESSION['selected_areas'] = array();
    }
    if (!in_array($selected_area, $_SESSION['selected_areas'])) {
        $_SESSION['selected_areas'][] = $selected_area;
    }

    asort($_SESSION['selected_areas']);

    $areas_list_str = getAreasListString();

    echo $areas_list_str;
}

if (isset($_POST["save_areas"])) {
    header("location: sites.php?" . update_parameters(array()));
}

function getAreasListString()
{
    $areas_list_str = "";
    if (isset($_SESSION['selected_areas'])) {
        foreach ($_SESSION['selected_areas'] as $area) {
            $areas_list_str .= getAreaName($area) . ", ";
        }
        $areas_list_str = substr($areas_list_str, 0, -2);
    }
    return $areas_list_str;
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

    $query = "SELECT * FROM site";
    $params_array = array();

    if (isset($_SESSION['selected_areas'])) {
        $index = 0;
        foreach ($_SESSION['selected_areas'] as $area_id) {
            if ($index == 0) {
                $query .= " WHERE area_id = ( ? )";
                array_push($params_array, $area_id);
            } else {
                $query .= " OR area_id = ( ? ) ";
                array_push($params_array, $area_id);
            }
            $index++;
        }
    }

    if (isset($_GET['from_date']) && isset($_GET['to_date'])) {

        $_SESSION['from_date'] = $_GET['from_date'];
        $_SESSION['to_date'] = $_GET['to_date'];

        if (isset($_SESSION['selected_areas'])) {
            $query .= " AND date BETWEEN ? AND ?";
        } else {
            $query .= " WHERE date BETWEEN ? AND ?";
        }

        array_push($params_array, $_GET['from_date'], $_GET['to_date']);
    }

    if (isset($_GET['order_by'])) {
        $query .= " ORDER BY " . $order_by . " " . $order;
    }

    // store all matching sites total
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


