<?php

$page = 1;
$num_results_on_page = 10;
$total_pages = 0;
$area_id = 0;
$mysqli = new mysqli('localhost', 'root', '', 'walkie') or die(mysqli_connect_error($mysqli));

session_start();

if (isset($_POST["date_filter"])) {

    $date_filter = $_POST["date_filter"];
    $_SESSION["date_filter"] = $date_filter;

    if ($date_filter == "all_dates") {
        unset($_SESSION["date_filter"]);
        unset($_SESSION["from_date"]);
        unset($_SESSION["to_date"]);
        header("location: site.php?" . update_parameters(array('from_date' => null, 'to_date' => null)));
    }
}

function load_site_data()
{
    global $mysqli;

    if (isset($_GET['site_id'])) {
        $_SESSION['site_id'] = $_GET['site_id'];
    }

    $query = "SELECT * FROM site WHERE ID = ? ";
    $params_array = array();
    $params_array[] = $_SESSION['site_id'];

    $stmt = $mysqli->prepare($query);
    $stmt->execute($params_array);

    $result = $stmt->get_result();
    $stmt->close();
    $row = $result->fetch_array();

    return $row;
}

function load_walks()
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

    $params_array = array();
    $params_array[] = $_SESSION['site_id'];

    $query = "SELECT * FROM walk WHERE SITE_ID = ?";

    if (isset($_GET['from_date']) && isset($_GET['to_date'])) {

        $_SESSION['from_date'] = $_GET['from_date'];
        $_SESSION['to_date'] = $_GET['to_date'];


            $query .= " AND date BETWEEN ? AND ?";


        array_push($params_array, $_GET['from_date'], $_GET['to_date']);
    }

    if (isset($_GET['order_by'])) {
        $query .= " ORDER BY " . $order_by . " " . $order;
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
        $results[] = $row;
    }

    return $results;
}