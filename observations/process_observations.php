<?php
require_once '../process.php';
$mysqli = new mysqli('localhost', 'root', '', 'walkie') or die(mysqli_connect_error($mysqli));

$id = 0;
$walk_id = "";
$species_id = "";
$update = false;

session_start();

if (isset($_POST["site_filter_obs"])) {
    $site_filter_obs = $_POST["site_filter_obs"];
    $_SESSION["site_filter_obs"] = $site_filter_obs;
    if ($site_filter_obs == "all_sites_obs") {
        unset($_SESSION["site_filter_obs"]);
        unset($_SESSION["selected_sites_obs"]);
    }
}

if (isset($_POST["selected_site_obs"])) {
    $selected_site = $_POST["selected_site_obs"];
    if (!isset($_SESSION['selected_sites_obs'])) {
        $_SESSION['selected_sites_obs'] = array();
    }
    if (!in_array($selected_site, $_SESSION['selected_sites_obs'])) {
        $_SESSION['selected_sites_obs'][] = $selected_site;
    }
    asort($_SESSION['selected_sites_obs']);
    $sites_list_str = getSitesListString();
}

if (isset($_POST["save_sites_obs"])) {

    $params = array();
    if (isset($_SESSION['from_date_obs']) && isset($_SESSION['to_date_obs'])) {
        $params["from_date_obs"] = $_SESSION['from_date_obs'];
        $params["to_date_obs"] = $_SESSION['to_date_obs'];
    }
    header("location: observations.php?" . update_parameters($params));
}

if (isset($_POST["date_filter_obs"])) {

    $date_filter = $_POST["date_filter_obs"];
    $_SESSION["date_filter_obs"] = $date_filter;

    if ($date_filter == "all_dates_obs") {
        unset($_SESSION["date_filter_obs"]);
        unset($_SESSION["from_date_obs"]);
        unset($_SESSION["to_date_obs"]);
        unset($_SESSION["date_filter_applied_obs"]);
        header("location: observations.php?" . update_parameters(array('from_date_obs' => null, 'to_date_obs' => null)));
    }
}

if (isset($_POST["date_filter_applied_obs"])){
    $_SESSION["date_filter_applied_obs"] = true;
}

if (isset($_POST["species_filter_obs"])) {
    $species_filter_obs = $_POST["species_filter_obs"];
    $_SESSION["species_filter_obs"] = $species_filter_obs;
    if ($species_filter_obs == "all_species_obs") {
        unset($_SESSION["species_filter_obs"]);
        unset($_SESSION["selected_species_obs"]);
    }
}

if (isset($_POST["selected_species_obs"])) {

    $selected_species = $_POST["selected_species_obs"];
    if (!isset($_SESSION['selected_species_obs'])) {
        $_SESSION['selected_species_obs'] = array();
    }
    if (!in_array($selected_species, $_SESSION['selected_species_obs'])) {
        $_SESSION['selected_species_obs'][] = $selected_species;
    }
    asort($_SESSION['selected_species_obs']);
    $species_list_str = getSpeciesListString();
}

if (isset($_POST["save_species_obs"])) {

    $params = array();
    if (isset($_SESSION['from_date_obs']) && isset($_SESSION['to_date_obs'])) {
        $params["from_date_obs"] = $_SESSION['from_date_obs'];
        $params["to_date_obs"] = $_SESSION['to_date_obs'];
    }
    header("location: observations.php?" . update_parameters($params));
}

function getSitesListString()
{
    $sites_list_str = "";
    if (isset($_SESSION['selected_sites_obs'])) {
        foreach ($_SESSION['selected_sites_obs'] as $site) {
            $sites_list_str .= getSiteName($site) . ", ";
        }
        $sites_list_str = substr($sites_list_str, 0, -2);
    }
    return $sites_list_str;
}

function getSpeciesListString()
{
    $species_list_str = "";
    if (isset($_SESSION['selected_species_obs'])) {
        foreach ($_SESSION['selected_species_obs'] as $species) {
            $species_list_str .= getSpeciesName($species) . ", ";
        }
        $species_list_str = substr($species_list_str, 0, -2);
    }
    return $species_list_str;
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

    $query = "SELECT * FROM observation INNER JOIN walk ON walk.ID = observation.walk_ID 
        INNER JOIN species ON species.ID = observation.species_ID ";
    $params_array = array();

    if (isset($_SESSION['selected_sites_obs'])) {
        $index = 0;
        foreach ($_SESSION['selected_sites_obs'] as $site_id) {
            if ($index == 0) {
                $query .= " WHERE (walk.SITE_ID = ( ? )";
                array_push($params_array, $site_id);
            } else {
                $query .= " OR walk.SITE_ID =( ? ) ";
                array_push($params_array, $site_id);
            }
            $index++;
        }

        $query .= ")";
    }

    if (isset($_GET['from_date_obs']) && isset($_GET['to_date_obs'])) {

        $_SESSION['from_date_obs'] = $_GET['from_date_obs'];
        $_SESSION['to_date_obs'] = $_GET['to_date_obs'];

        if (isset($_SESSION['selected_sites_obs'])) {
            $query .= " AND walk.DATE BETWEEN ? AND ?";
        } else {
            $query .= " WHERE walk.DATE BETWEEN ? AND ?";
        }

        array_push($params_array, $_GET['from_date_obs'], $_GET['to_date_obs']);
    }

    if (isset($_SESSION['selected_species_obs'])) {
        $index = 0;
        foreach ($_SESSION['selected_species_obs'] as $species_id) {
            if ($index == 0) {

                if (isset($_SESSION['selected_sites_obs']) || isset($_SESSION['from_date_obs'])) {
                    $query .= " AND (SPECIES_ID = ( ? )";
                } else {
                    $query .= " WHERE (SPECIES_ID = ( ? )";
                }
            } else {
                $query .= " OR SPECIES_ID = ( ? ) ";
            }
            array_push($params_array, $species_id);
            $index++;
        }

        $query .= ")";
    }

    echo $query;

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

    return $result;
}

function getWalkName($walk_id)
{
    global $mysqli;
    $walk = $mysqli->query("SELECT * FROM walk WHERE ID = $walk_id");
    $row = $walk->fetch_array();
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


