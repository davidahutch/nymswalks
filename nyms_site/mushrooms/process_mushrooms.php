<?php
require_once '../process.php';

// ------------------------------------------------------------------------------------------------------------------
// Mushrooms Overview -----------------------------------------------------------------------------------------------
// ------------------------------------------------------------------------------------------------------------------
function getMushroom()
{
    global $mysqli;
    $query = "SELECT m.Genus, m.Species, b.BroadGroupName
        FROM mushroom AS m
        LEFT JOIN broadgroups as b ON b.BroadGroupID = m.BroadGroupID
        WHERE MushroomID = ? ";
    $stmt = $mysqli->prepare($query);
    $stmt->execute(array($_SESSION['mushroom_id']));
    $result = $stmt->get_result();
    $stmt->close();
    $mushroom_data = $result->fetch_array();
    $mushroom_data['BINOMIAL'] = $mushroom_data['Genus'] . " " . $mushroom_data['Species'];
    return $mushroom_data;
}

function getObservationCount(){
    $mushroom_id = isset($_SESSION['mushroom_id']) ? $_SESSION['mushroom_id'] : 1;
    $obs_count = 0;
    foreach ($_SESSION["observations"] as $observation) {
        if ($observation['MushroomID'] == $mushroom_id) {
            $obs_count++;
        }
    }
    return $obs_count;
}

function getParksWithMushroom()
{
    $parks_species = getAllParkSpecies();
    $matching_parks = array();
    foreach (getAllParksList() as $park) {
        if (in_array($_SESSION['mushroom_id'], $parks_species[$park['id']])) {
            $matching_parks[] = $park['id'];
        }
    }
    return getListString($matching_parks, getAllParksList(), false);
}

function getMushroomObservations()
{
    if (!isset($_SESSION["observations"])) {
        $_SESSION["observations"] = getAllObservations();
    }
    $mushroom_id = isset($_SESSION['mushroom_id']) ? $_SESSION['mushroom_id'] : 1;
    $observations = array();
    foreach ($_SESSION["observations"] as $observation) {
        if ($observation['MushroomID'] == $mushroom_id) {
            array_push($observations, $observation);
        }
    }
    $observations = apply_parks_filter($observations, 'ParkID');
    $observations = apply_dates_filter($observations, "walkDate");
    $observations = process_order_by($observations, "WalkId");
    $observations = paginate_items($observations);
    return $observations;
}

// ------------------------------------------------------------------------------------------------------------------
// Mushroom Time Series Data ----------------------------------------------------------------------------------------
// ------------------------------------------------------------------------------------------------------------------
function getMushroomTimeSeriesData()
{
    $mushroom_id = isset($_SESSION['mushroom_id']) ? $_SESSION['mushroom_id'] : 1;
    foreach (loadMushroomTimeSeriesData() as $mushroom) {
        if ($mushroom['id'] == $mushroom_id) {
            $mushroom_obs_data = array($mushroom);
            break;
        }
    }
    $mushroom_obs_data = apply_years_filter($mushroom_obs_data);
    $mushroom_obs_data = collate_years($mushroom_obs_data);
    $mushroom_obs_data = add_years_summary($mushroom_obs_data, getDivisor());
    $mushroom_obs_data = process_order_by($mushroom_obs_data, "name");
    return $mushroom_obs_data[0];
}

function loadMushroomTimeSeriesData()
{
    if (!isset($_SESSION["observations"])) {
        $_SESSION["observations"] = getAllObservations();
    }
    $observations = $_SESSION["observations"];
    $mushrooms_obs_data = array();
    foreach ($observations as $observation) {
        if (in_array($observation['ParkID'], $_SESSION["parks_list"])) {
            $mushroom_id = strval($observation["MushroomID"]);
            if (!array_key_exists($mushroom_id, $mushrooms_obs_data)) {
                $obs_mushroom['id'] = $mushroom_id;
                $obs_mushroom['name'] = $observation['Genus'] . " " . $observation['Species'];
                $obs_mushroom['BroadGroupID'] = $observation['BroadGroupID'];
                $obs_mushroom['ParkID'] = $observation['ParkID'];
                $obs_mushroom['BroadGroupName'] = $observation['BroadGroupName'];
                $obs_mushroom['years'] = array();
                $mushrooms_obs_data[$mushroom_id] = $obs_mushroom;
            }
            $year = $observation["YEAR"];
            if (!array_key_exists($year, $mushrooms_obs_data[$mushroom_id]['years'])) {
                $mushrooms_obs_data[$mushroom_id]['years'][$year]['months'] = array();
                $mushrooms_obs_data[$mushroom_id]['years'][$year]['count'] = 0;
            }
            $month = getShortMonthNames()[$observation["MONTH"] - 1];
            if (!array_key_exists($month, $mushrooms_obs_data[$mushroom_id]['years'][$year]['months'])) {
                $mushrooms_obs_data[$mushroom_id]['years'][$year]['months'][$month] = 0;
            }
            $mushrooms_obs_data[$mushroom_id]['years'][$year]['months'][$month]++;
            $mushrooms_obs_data[$mushroom_id]['years'][$year]['count']++;
        }
    }
    return $mushrooms_obs_data;
}

// ------------------------------------------------------------------------------------------------------------------
// Mushroom Seasonal Data -------------------------------------------------------------------------------------------
// ------------------------------------------------------------------------------------------------------------------
function getMushroomSeasonalData()
{
    $mushroom_id = isset($_SESSION['mushroom_id']) ? $_SESSION['mushroom_id'] : 1;
    foreach (loadMushroomsSeasonalData() as $mushroom) {
        if ($mushroom['id'] == $mushroom_id) {
            $mushroom_seasonal_data = array($mushroom);
            break;
        }
    }
    $mushroom_seasonal_data = adjust_period_start_month($mushroom_seasonal_data);
    $mushroom_seasonal_data = collate_months($mushroom_seasonal_data);
    $mushroom_seasonal_data = add_months_summary($mushroom_seasonal_data);
    $mushroom_seasonal_data = applyAverages($mushroom_seasonal_data);
    $mushroom_seasonal_data = process_order_by($mushroom_seasonal_data, "name");
    return $mushroom_seasonal_data[0];
}

function loadMushroomsSeasonalData()
{
    $from_year = (isset($_SESSION["from_year"])) ? intval($_SESSION["from_year"]) : 2009;
    $to_year = (isset($_SESSION["to_year"])) ? intval($_SESSION["to_year"]) : intval(date("Y"));
    $seasonal_data = array();
    foreach (loadMushroomTimeSeriesData() as $mushroom) {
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
        $counts_by_item_array["ParkID"] = $mushroom["ParkID"];
        $counts_by_item_array["months"] = $monthTotals;
        $seasonal_data[] = $counts_by_item_array;
    }
    return $seasonal_data;
}

// ------------------------------------------------------------------------------------------------------------------
// Mushrooms Overview -----------------------------------------------------------------------------------------------
// ------------------------------------------------------------------------------------------------------------------
function getMushrooms()
{
    $mushrooms = loadMushroomsTimeSeriesData();
    $mushrooms = apply_parks_set_filter($mushrooms, 'ParkID');
    $mushrooms = apply_broadgroups_filter($mushrooms, 'BroadGroupID');
    $mushrooms = apply_sp_entries_filter($mushrooms, "id", "name");
    $mushrooms = apply_text_filter($mushrooms, "name");
    $mushrooms = apply_obs_count_filter($mushrooms);
    $mushrooms = process_order_by($mushrooms, "name");
    $mushrooms = paginate_items($mushrooms);
    return $mushrooms;
}

// ------------------------------------------------------------------------------------------------------------------
// Mushrooms Time Series Data ---------------------------------------------------------------------------------------
// ------------------------------------------------------------------------------------------------------------------
function getMushroomsTimeSeriesData()
{
    $mushrooms_obs_data = loadMushroomsTimeSeriesData();
    $mushrooms_obs_data = apply_parks_set_filter($mushrooms_obs_data, 'ParkID');
    $mushrooms_obs_data = apply_broadgroups_filter($mushrooms_obs_data, 'BroadGroupID');
    $mushrooms_obs_data = apply_text_filter($mushrooms_obs_data, "name");
    $mushrooms_obs_data = apply_years_filter($mushrooms_obs_data);
    $mushrooms_obs_data = collate_years($mushrooms_obs_data);
    $mushrooms_obs_data = add_years_summary($mushrooms_obs_data, getDivisor());
    $mushrooms_obs_data = apply_sp_entries_filter($mushrooms_obs_data, "id", "name");
    $mushrooms_obs_data = apply_obs_count_filter($mushrooms_obs_data);
    $mushrooms_obs_data = process_order_by($mushrooms_obs_data, "name");
    $mushrooms_obs_data = paginate_items($mushrooms_obs_data);
    return $mushrooms_obs_data;
}

function loadMushroomsTimeSeriesData()
{
    if (!isset($_SESSION["observations"])) {
        $_SESSION["observations"] = getAllObservations();
    }
    $observations = $_SESSION["observations"];
    $mushrooms_obs_data = array();
    foreach ($observations as $observation) {
        if (in_array($observation['ParkID'], $_SESSION["parks_list"])) {
            $mushroom_id = strval($observation["MushroomID"]);
            if (!array_key_exists($mushroom_id, $mushrooms_obs_data)) {
                $obs_mushroom['id'] = $mushroom_id;
                $obs_mushroom['name'] = $observation['Genus'] . " " . $observation['Species'];
                $obs_mushroom['BroadGroupID'] = $observation['BroadGroupID'];
                $obs_mushroom['BroadGroupName'] = $observation['BroadGroupName'];
                $obs_mushroom['ParkID'] = $observation['ParkID'];
                $obs_mushroom['years'] = array();
                $mushrooms_obs_data[$mushroom_id] = $obs_mushroom;
            }
            $year = $observation["YEAR"];
            if (!array_key_exists($year, $mushrooms_obs_data[$mushroom_id]['years'])) {
                $mushrooms_obs_data[$mushroom_id]['years'][$year]['months'] = array();
                $mushrooms_obs_data[$mushroom_id]['years'][$year]['count'] = 0;
            }
            $month = getShortMonthNames()[$observation["MONTH"] - 1];
            if (!array_key_exists($month, $mushrooms_obs_data[$mushroom_id]['years'][$year]['months'])) {
                $mushrooms_obs_data[$mushroom_id]['years'][$year]['months'][$month] = 0;
            }
            $mushrooms_obs_data[$mushroom_id]['years'][$year]['months'][$month]++;
            $mushrooms_obs_data[$mushroom_id]['years'][$year]['count']++;
            $mushrooms_obs_data[$mushroom_id]['obs_count']++;
        }
    }
    return $mushrooms_obs_data;
}

// ------------------------------------------------------------------------------------------------------------------
// Mushrooms Seasonal Data ------------------------------------------------------------------------------------------
// ------------------------------------------------------------------------------------------------------------------
function getMushroomsSeasonalData()
{
    $mushrooms_seasonal_data = loadMushroomsSeasonalData();
    $mushrooms_seasonal_data = apply_parks_set_filter($mushrooms_seasonal_data, 'ParkID');
    $mushrooms_seasonal_data = apply_broadgroups_filter($mushrooms_seasonal_data, 'BroadGroupID');
    $mushrooms_seasonal_data = apply_text_filter($mushrooms_seasonal_data, "name");
    $mushrooms_seasonal_data = adjust_period_start_month($mushrooms_seasonal_data);
    $mushrooms_seasonal_data = collate_months($mushrooms_seasonal_data);
    $mushrooms_seasonal_data = add_months_summary($mushrooms_seasonal_data);
    $mushrooms_seasonal_data = applyAverages($mushrooms_seasonal_data);
    $mushrooms_seasonal_data = apply_sp_entries_filter($mushrooms_seasonal_data, "id", "name");
    $mushrooms_seasonal_data = apply_obs_count_filter($mushrooms_seasonal_data);
    $mushrooms_seasonal_data = process_order_by($mushrooms_seasonal_data, "name");
    $mushrooms_seasonal_data = paginate_items($mushrooms_seasonal_data);
    return $mushrooms_seasonal_data;
}
