<?php

$page = 1;
$num_results_on_page = 10;
$total_pages = 0;
$area_id = 0;
$mysqli = new mysqli('localhost', 'root', '', 'walkie') or die(mysqli_connect_error($mysqli));

session_start();
function load_category_data()
{
    global $mysqli;

    if (isset($_GET['category_id'])) {
        $_SESSION['category_id'] = $_GET['category_id'];
    }

    $query = "SELECT * FROM category WHERE ID = ? ";
    $params_array = array();
    $params_array[] = $_SESSION['category_id'];

    $stmt = $mysqli->prepare($query);
    $stmt->execute($params_array);

    $result = $stmt->get_result();
    $stmt->close();
    $row = $result->fetch_array();

    return $row;
}
function load_species()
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
    $order_by = isset($_GET['order_by']) ? $_GET['order_by'] : 'binomial';
    $order = isset($_GET['order']) ? $_GET['order'] : 'asc';

    $params_array = array();
    $params_array[] = $_SESSION['category_id'];

    $query = "SELECT * FROM species WHERE CATEGORY_ID = ?";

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