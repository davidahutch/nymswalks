<?php
session_start();
require_once '../process.php';
// ------------------------------------------------------------------------------------------------------------------
// Park Overview ----------------------------------------------------------------------------------------------------
// ------------------------------------------------------------------------------------------------------------------
function getPark()
{
    global $mysqli;
    $query = "SELECT p.parkID, p.ParkName, p.Borough, p.City, p.State,
        COUNT(DISTINCT w.WalkID) AS WalksCount,
        COUNT(DISTINCT o.ObservationID) AS ObsCount
        FROM parks AS p
        LEFT JOIN walks AS w ON p.parkID = w.ParkID
        LEFT JOIN observations AS o ON p.parkID = o.ParkID
        WHERE p.ParkID = ( ? ) 
        GROUP BY p.ParkID";
    $stmt = $mysqli->prepare($query);
    $stmt->execute(array($_SESSION['park_id']));
    $result = $stmt->get_result();
    $stmt->close();
    $park_data = $result->fetch_array();
    return $park_data;
}

function getParkLocation($park_data){
    $location = $park_data['Borough'];
    if(strlen($location) > 0){
        $location .= ', ';
    }
    $location .= $park_data['City'] . ", " . $park_data['State'];
    return $location;
}

function getParkObservations($parkID){
    $park_observations = array();
    foreach (getAllObservations() as $item) {
        if ($item['ParkID'] == $parkID) {
            $park_observations[] = $item;
        }
    }
    return $park_observations;
}

function getParksSpeciesCount($parkID){
    $park_species = array();
    foreach (getParkObservations($parkID) as $item) {
        $mushroomID = $item['MushroomID'];
        if (!(in_array($mushroomID, $park_species))) {
            $park_species[] = $mushroomID;
        }
    }
    return count($park_species);
}

function getParkWalks()
{
    global $mysqli;
    $query = "SELECT w.WalkID, w.walkDate, COUNT(DISTINCT o.ObservationID) AS ObsCount
        FROM walks AS w
        LEFT JOIN observations AS o ON w.WalkID = o.WalkId
        WHERE w.parkID = ( ? )
        GROUP BY w.walkID";
    $stmt = $mysqli->prepare($query);
    $stmt->execute(array($_SESSION['park_id']));
    $result = $stmt->get_result();
    $stmt->close();

    $walks = array();
    while ($row = mysqli_fetch_assoc($result)) {
        $row['MONTH'] = date("n", strtotime($row['walkDate']));
        $walks[] = $row;
    }
    $walks = apply_dates_filter($walks, 'walkDate');
    $walks = apply_months_filter($walks);
    $walks = apply_walks_filter($walks);
    $walks = process_order_by($walks, "walkDate");
    $walks = paginate_items($walks);
    return $walks;
}

// ------------------------------------------------------------------------------------------------------------------
// Park Time Series Data --------------------------------------------------------------------------------------------
// ------------------------------------------------------------------------------------------------------------------
function getParkTimeSeriesData()
{
    $park_obs_data = loadParkObservationData();
    $park_obs_data = apply_broadgroups_filter($park_obs_data, 'BroadGroupID');
    $park_obs_data = apply_years_filter($park_obs_data);
    $park_obs_data = apply_sp_entries_filter($park_obs_data, "id", "name");
    $park_obs_data = collate_years($park_obs_data);
    $park_obs_data = add_years_summary($park_obs_data, getDivisor());
    $park_obs_data = apply_obs_count_filter($park_obs_data);
    $park_obs_data = process_order_by($park_obs_data, "name");
    $park_obs_data = paginate_items($park_obs_data);
    return $park_obs_data;
}

function loadParkObservationData()
{
    if (!isset($_SESSION["observations"])) {
        $_SESSION["observations"] = getAllObservations();
    }
    $observations = $_SESSION["observations"];
    $park_id = isset($_SESSION['park_id']) ? $_SESSION['park_id'] : 1;
    $time_series_data = array();

    foreach ($observations as $observation) {
        if ($observation['ParkID'] == $park_id) {
            $mushroom_id = strval($observation["MushroomID"]);
            if (!array_key_exists($mushroom_id, $time_series_data)) {
                $new_mushroom['id'] = $mushroom_id;
                $new_mushroom['name'] = $observation["BINOMIAL"];
                $new_mushroom['BroadGroupID'] = $observation["BroadGroupID"];
                $new_mushroom['years'] = array();
                $new_mushroom['obs_count'] = 0;
                $time_series_data[$mushroom_id] = $new_mushroom;
            }
            $year = $observation["YEAR"];
            if (!array_key_exists($year, $time_series_data[$mushroom_id]['years'])) {
                $time_series_data[$mushroom_id]['years'][$year]['months'] = array();
                $time_series_data[$mushroom_id]['years'][$year]['count'] = 0;
            }
            $month = getShortMonthNames()[$observation["MONTH"] - 1];
            if (!array_key_exists($month, $time_series_data[$mushroom_id]['years'][$year]['months'])) {
                $time_series_data[$mushroom_id]['years'][$year]['months'][$month] = 0;
            }
            $time_series_data[$mushroom_id]['years'][$year]['months'][$month]++;
            $time_series_data[$mushroom_id]['years'][$year]['count']++;
            $time_series_data[$mushroom_id]['obs_count']++;
        }
    }
    return $time_series_data;
}

// ------------------------------------------------------------------------------------------------------------------
// Park Seasonal Data -----------------------------------------------------------------------------------------------
// ------------------------------------------------------------------------------------------------------------------
function getParkSeasonalData()
{
    $park_seasonal_data = loadParkSeasonalData();
    $park_seasonal_data = apply_broadgroups_filter($park_seasonal_data, 'BroadGroupID');
    $park_seasonal_data = apply_sp_entries_filter($park_seasonal_data, "id", "name");
    $park_seasonal_data = adjust_period_start_month($park_seasonal_data);
    $park_seasonal_data = collate_months($park_seasonal_data);
    $park_seasonal_data = add_months_summary($park_seasonal_data);
    $park_seasonal_data = applyAverages($park_seasonal_data);
    $park_seasonal_data = apply_obs_count_filter($park_seasonal_data);
    $park_seasonal_data = process_order_by($park_seasonal_data, "name");
    $park_seasonal_data = paginate_items($park_seasonal_data);
    return $park_seasonal_data;
}

function loadParkSeasonalData()
{
    $park_obs_data = loadParkObservationData();
    $from_year = (isset($_SESSION["from_year"])) ? intval($_SESSION["from_year"]) : 2009;
    $to_year = (isset($_SESSION["to_year"])) ? intval($_SESSION["to_year"]) : intval(date("Y"));
    $seasonal_data = array();
    foreach ($park_obs_data as $mushroom) {
        $monthTotals = array();
        foreach (getShortMonthNames() as $month) {
            $monthTotals[$month] = 0;
        }
        foreach (array_keys($mushroom["years"]) as $year) {
            if ($year >= $from_year && $year <= $to_year) {
                foreach (array_keys($mushroom["years"][$year]["months"]) as $month) {
                    $month_total = $mushroom["years"][$year]['months'][$month];
                    $monthTotals[$month] += $month_total;
                }
            }
        }
        $counts_by_item_array = array();
        $counts_by_item_array["id"] = $mushroom["id"];
        $counts_by_item_array["name"] = $mushroom["name"];
        $counts_by_item_array["BroadGroupID"] = $mushroom["BroadGroupID"];
        $counts_by_item_array["months"] = $monthTotals;
        $seasonal_data[] = $counts_by_item_array;
    }
    return $seasonal_data;
}

// ------------------------------------------------------------------------------------------------------------------
// Parks Overview ---------------------------------------------------------------------------------------------------
// ------------------------------------------------------------------------------------------------------------------
function getParksTable()
{
    if (!isset($_SESSION["parks"])) {
        $_SESSION["parks"] = getAllParks();
    }
    $parks = $_SESSION["parks"];
    $parks = apply_parks_filter($parks, 'parkID');
    $parks = process_order_by($parks, 'ParkName');
    $parks = paginate_items($parks);
    return $parks;
}

// ------------------------------------------------------------------------------------------------------------------
// Parks Time Series Data -------------------------------------------------------------------------------------------
// ------------------------------------------------------------------------------------------------------------------
function getParksTimeSeriesData()
{
    $parks_obs_data = loadParksTimeSeriesData();
    $parks_obs_data = apply_years_filter($parks_obs_data);
    $parks_obs_data = collate_years($parks_obs_data);
    $parks_obs_data = add_years_summary($parks_obs_data, getDivisor());
    $parks_obs_data = apply_parks_filter($parks_obs_data, "id");
    $parks_obs_data = process_order_by($parks_obs_data, "name");
    $parks_obs_data = paginate_items($parks_obs_data);
    return $parks_obs_data;
}

function loadParksTimeSeriesData()
{
    if (!isset($_SESSION["parks_obs_data"])) {
        if (!isset($_SESSION["observations"])) {
            $_SESSION["observations"] = getAllObservations();
        }
        $observations = $_SESSION["observations"];
        $parks_obs_data = array();
        foreach ($observations as $observation) {
            $park_id = strval($observation["ParkID"]);
            if (!array_key_exists($park_id, $parks_obs_data)) {
                $obs_park['id'] = $park_id;
                $obs_park['name'] = $observation["ParkName"];
                $obs_park['years'] = array();
                $parks_obs_data[$park_id] = $obs_park;
            }
            $year = $observation["YEAR"];
            if (!array_key_exists($year, $parks_obs_data[$park_id]['years'])) {
                $parks_obs_data[$park_id]['years'][$year]['months'] = array();
                $parks_obs_data[$park_id]['years'][$year]['count'] = 0;
            }
            $month = getShortMonthNames()[$observation["MONTH"] - 1];
            if (!array_key_exists($month, $parks_obs_data[$park_id]['years'][$year]['months'])) {
                $parks_obs_data[$park_id]['years'][$year]['months'][$month] = 0;
            }
            $parks_obs_data[$park_id]['years'][$year]['months'][$month]++;
            $parks_obs_data[$park_id]['years'][$year]['count']++;
        }
        $_SESSION["parks_obs_data"] = $parks_obs_data;
    }
    return $_SESSION["parks_obs_data"];
}

// ------------------------------------------------------------------------------------------------------------------
// Parks Seasonal Data ----------------------------------------------------------------------------------------------
// ------------------------------------------------------------------------------------------------------------------
function getParksSeasonalDataTable()
{
    $parks_seasonal_data = loadParksSeasonalData();
    $parks_seasonal_data = adjust_period_start_month($parks_seasonal_data);
    $parks_seasonal_data = collate_months($parks_seasonal_data);
    $parks_seasonal_data = add_months_summary($parks_seasonal_data);
    $parks_seasonal_data = applyAverages($parks_seasonal_data);
    $parks_seasonal_data = apply_parks_filter($parks_seasonal_data, "id");
    $parks_seasonal_data = process_order_by($parks_seasonal_data, "name");
    $parks_seasonal_data = paginate_items($parks_seasonal_data);
    return $parks_seasonal_data;
}

function loadParksSeasonalData()
{
    $from_year = (isset($_SESSION["from_year"])) ? intval($_SESSION["from_year"]) : 2009;
    $to_year = (isset($_SESSION["to_year"])) ? intval($_SESSION["to_year"]) : intval(date("Y"));
    $parks_seasonal_data = array();
    foreach (loadParksTimeSeriesData() as $park) {
        $monthTotals = array();
        foreach (getShortMonthNames() as $month) {
            $monthTotals[$month] = 0;
        }
        foreach (array_keys($park["years"]) as $year) {
            if ($year >= $from_year && $year <= $to_year) {
                foreach (array_keys($park["years"][$year]["months"]) as $month) {
                    $month_count = $park["years"][$year]['months'][$month];
                    $monthTotals[$month] += $month_count;
                }
            }
        }
        $seasonal_data_item = array();
        $seasonal_data_item["id"] = $park["id"];
        $seasonal_data_item["name"] = $park["name"];
        $seasonal_data_item["months"] = $monthTotals;
        $parks_seasonal_data[] = $seasonal_data_item;
    }
    return $parks_seasonal_data;
}