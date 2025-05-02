<?php

$page = 1;
$num_results_on_page = 10;
$total_pages = 0;
$site_id = 0;
$mysqli = new mysqli('localhost', 'root', '', 'walkie') or die(mysqli_connect_error($mysqli));

session_start();

function load_walk_data()
{
    global $mysqli;
    global $site_id;

    unset($_SESSION['walk_date']);
    unset($_SESSION['date_ranges']);

    if (isset($_GET['walk_id'])) {
        $_SESSION['walk_id'] = $_GET['walk_id'];
    }

    $query = "SELECT * FROM walk WHERE ID = ? ";
    $params_array = array();
    $params_array[] = $_SESSION['walk_id'];

    $stmt = $mysqli->prepare($query);
    $stmt->execute($params_array);

    $result = $stmt->get_result();
    $stmt->close();
    $row = $result->fetch_array();

    $site_id = $row['SITE_ID'];
    $_SESSION['walk_date'] = $row['DATE'];
    return $row;
}

function load_observations()
{
    global $mysqli;
    global $page;
    global $num_results_on_page;
    global $total_pages;
    global $site_id;

    if (isset($_GET['page'])) {
        $page = $_GET['page'];
    }
    $calc_page = ($page - 1) * $num_results_on_page;

    $query = "SELECT species.ID FROM observation INNER JOIN species ON species.ID = observation.species_ID 
                  WHERE observation.WALK_ID = ? ORDER BY species.BINOMIAL";

    $params_array = array();
    $params_array[] = $_SESSION['walk_id'];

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
        $row['SPECIES_NAME'] = getSpeciesName($species_id);
        $row['IN_SITE'] = get_site_occurrence_count($site_id, $species_id);
        $row['NEAR_DATE'] = get_near_date_occurrence_count($_SESSION['walk_date'], $species_id);
        $results[] = $row;
    }

    return $results;
}
function get_site_occurrence_count($site_id, $species_id)
{
    global $mysqli;

    $query = "SELECT * FROM observation INNER JOIN walk ON walk.ID = observation.walk_ID WHERE walk.SITE_ID = ? AND SPECIES_ID = ?";
    $params_array = array();
    $params_array[] = $site_id;
    $params_array[] = $species_id;
    $stmt = $mysqli->prepare($query);
    $stmt->execute($params_array);
    $occurences = $stmt->get_result()->num_rows;
    $stmt->close();

    return $occurences;
}
function get_near_date_occurrence_count($date, $species_id)
{
    global $mysqli;

    if (!isset($_SESSION['date_ranges'])) {
        load_date_ranges($date);
    }

    $params_array = $_SESSION['date_ranges'];
    $params_array[] = $species_id;

    $query = "SELECT * FROM observation INNER JOIN walk ON walk.ID = observation.walk_ID
            WHERE ((DAYOFYEAR(walk.DATE) >= ? AND DAYOFYEAR(walk.DATE) <= ?)
            OR (DAYOFYEAR(walk.DATE) >= ? AND DAYOFYEAR(walk.DATE) <= ?))
            AND SPECIES_ID = ?";

    $stmt = $mysqli->prepare($query);
    $stmt->execute($params_array);
    $occurences = $stmt->get_result()->num_rows;
    $stmt->close();

    return $occurences;
}
function load_date_ranges()
{
    $doy = strtotime($_SESSION['walk_date']);
    $startdate1 = date("z", strtotime("-15 days", $doy));
    $enddate1 = date("z", strtotime("+15 days", $doy));
    $startdate2 = 0;
    $enddate2 = 0;

    // if start date is in previous year...
    if ($enddate1 < $startdate1) {
        $startdate1 = 1;
        $startdate2 = 365 - $enddate1;
        $enddate2 = 365;
    }

    $_SESSION['date_ranges'] = array();
    $_SESSION['date_ranges'][] = $startdate1;
    $_SESSION['date_ranges'][] = $enddate1;
    $_SESSION['date_ranges'][] = $startdate2;
    $_SESSION['date_ranges'][] = $enddate2;
}
?>