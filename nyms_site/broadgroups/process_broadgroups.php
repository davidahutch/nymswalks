<?php
require_once '../process.php';

// ------------------------------------------------------------------------------------------------------------------
// Broad Group Overview ---------------------------------------------------------------------------------------------
// ------------------------------------------------------------------------------------------------------------------
function getBroadGroup()
{
    global $mysqli;
    if (isset($_GET['broadgroup_id'])) {
        $_SESSION['broadgroup_id'] = $_GET['broadgroup_id'];
    }
    $query = "SELECT * FROM broadgroups AS b WHERE b.BroadGroupID = ( ? ) ";
    $stmt = $mysqli->prepare($query);
    $stmt->execute(array($_SESSION['broadgroup_id']));
    $result = $stmt->get_result();
    $stmt->close();
    return $result->fetch_array();
}

// ------------------------------------------------------------------------------------------------------------------
// Broad Group Time Series Data -------------------------------------------------------------------------------------
// ------------------------------------------------------------------------------------------------------------------
function getBroadGroupObservationsData()
{
    $broadgroup_obs_data = loadBroadGroupObservationData();
    $broadgroup_obs_data = apply_years_filter($broadgroup_obs_data);
    $broadgroup_obs_data = apply_sp_entries_filter($broadgroup_obs_data, 'id', 'name');
    $broadgroup_obs_data = collate_years($broadgroup_obs_data);
    $broadgroup_obs_data = add_years_summary($broadgroup_obs_data, getDivisor());
    $broadgroup_obs_data = process_order_by($broadgroup_obs_data, "name");
    $broadgroup_obs_data = paginate_items($broadgroup_obs_data);
    return $broadgroup_obs_data;
}

function loadBroadGroupObservationData()
{
    if (!isset($_SESSION['mushrooms'])) {
        $_SESSION["mushrooms"] = getAllMushrooms();
    }
    $mushrooms = $_SESSION["mushrooms"];
    if (!isset($_SESSION["observations"])) {
        $_SESSION["observations"] = getAllObservations();
    }
    $observations = $_SESSION["observations"];
    $broad_group_id = isset($_SESSION['broadgroup_id']) ? $_SESSION['broadgroup_id'] : 1;
    $group_mushroom_ids = array();
    foreach ($mushrooms as $mushroom) {
        if ($mushroom['BroadGroupID'] == $broad_group_id) {
            $group_mushroom_ids[] = $mushroom['MushroomID'];
        }
    }
    $time_series_data = array();
    foreach ($observations as $observation) {
        $mushroom_id = strval($observation["MushroomID"]);
        if (in_array($mushroom_id, $group_mushroom_ids)) {
            if (!array_key_exists($mushroom_id, $time_series_data)) {
                $new_mushroom['id'] = $mushroom_id;
                $new_mushroom['name'] = $observation["BINOMIAL"];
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
// Broad Group Seasonal Data ----------------------------------------------------------------------------------------
// ------------------------------------------------------------------------------------------------------------------
function getBroadGroupSeasonalData()
{
    $broadgroup_seasonal_data = loadBroadGroupSeasonalData();
    $broadgroup_seasonal_data  = apply_sp_entries_filter($broadgroup_seasonal_data, 'id', 'name');
    $broadgroup_seasonal_data = adjust_period_start_month($broadgroup_seasonal_data);
    $broadgroup_seasonal_data = collate_months($broadgroup_seasonal_data);
    $broadgroup_seasonal_data = add_months_summary($broadgroup_seasonal_data);
    $broadgroup_seasonal_data = applyAverages($broadgroup_seasonal_data);
    $broadgroup_seasonal_data = process_order_by($broadgroup_seasonal_data, "name");
    $broadgroup_seasonal_data = paginate_items($broadgroup_seasonal_data);
    return $broadgroup_seasonal_data;
}

function loadBroadGroupSeasonalData()
{
    $broadgroup_obs_data = loadBroadGroupObservationData();
    $from_year = (isset($_SESSION["from_year"])) ? intval($_SESSION["from_year"]) : 2009;
    $to_year = (isset($_SESSION["to_year"])) ? intval($_SESSION["to_year"]) : intval(date("Y"));
    $seasonal_data = array();
    foreach ($broadgroup_obs_data as $mushroom) {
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
        $counts_by_item_array["months"] = $monthTotals;
        $seasonal_data[] = $counts_by_item_array;
    }
    return $seasonal_data;
}

// ------------------------------------------------------------------------------------------------------------------
// Broad Groups Overview --------------------------------------------------------------------------------------------
// ------------------------------------------------------------------------------------------------------------------
function getBroadGroupsTable()
{
    if (!isset($_SESSION["broadgroups"])) {
        $_SESSION["broadgroups"] = loadBroadGroups();
    }
    $broadgroups = $_SESSION["broadgroups"];
    $broadgroups = apply_broadgroups_filter($broadgroups, "BroadGroupID");
    $broadgroups = process_order_by($broadgroups, "BroadGroupName");
    $broadgroups = paginate_items($broadgroups);
    return $broadgroups;
}

function loadBroadGroups()
{
    global $mysqli;
    $query = "SELECT b.BroadGroupID, b.BroadGroupName, 
        COUNT(DISTINCT m.MushroomID) as SpeciesCount,
        COUNT(DISTINCT o.ObservationID) AS obs_count
        FROM broadgroups AS b 
        INNER JOIN mushroom AS m ON b.BroadGroupID = m.BroadGroupID
        INNER JOIN observations AS o ON m.MushroomID = o.MushroomID
        GROUP BY b.BroadGroupID";
    $stmt = $mysqli->prepare($query);
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();
    $broadgroups = array();
    while ($broadgroup = mysqli_fetch_assoc($result)) {
        $broadgroups[] = $broadgroup;
    }
    return $broadgroups;
}

// ------------------------------------------------------------------------------------------------------------------
// Broad Groups Time Series Data ------------------------------------------------------------------------------------
// ------------------------------------------------------------------------------------------------------------------
function getBroadGroupsTimeSeriesTable()
{
    $broadgroups_obs_data = loadBroadGroupsTimeSeriesData();
    $broadgroups_obs_data = apply_years_filter($broadgroups_obs_data);
    $broadgroups_obs_data = collate_years($broadgroups_obs_data);
    $broadgroups_obs_data = add_years_summary($broadgroups_obs_data, getDivisor());
    $broadgroups_obs_data = apply_broadgroups_filter($broadgroups_obs_data, "id");
    $broadgroups_obs_data = process_order_by($broadgroups_obs_data, "name");
    $broadgroups_obs_data = paginate_items($broadgroups_obs_data);
    return $broadgroups_obs_data;
}

function loadBroadGroupsTimeSeriesData()
{
    if (!isset($_SESSION["broadgroups_obs_data"])) {
        if (!isset($_SESSION["observations"])) {
            $_SESSION["observations"] = getAllObservations();
        }
        $observations = $_SESSION["observations"];
        $broadgroups_obs_data = array();
        foreach ($observations as $observation) {
            $broad_group_id = strval($observation["BroadGroupID"]);
            if (!array_key_exists($broad_group_id, $broadgroups_obs_data)) {
                $obs_broad_group['id'] = $broad_group_id;
                $obs_broad_group['name'] = $observation["BroadGroupName"];
                $obs_broad_group['years'] = array();
                $broadgroups_obs_data[$broad_group_id] = $obs_broad_group;
            }
            $year = $observation["YEAR"];
            if (!array_key_exists($year, $broadgroups_obs_data[$broad_group_id]['years'])) {
                $broadgroups_obs_data[$broad_group_id]['years'][$year]['months'] = array();
                $broadgroups_obs_data[$broad_group_id]['years'][$year]['count'] = 0;
            }
            $month = getShortMonthNames()[$observation["MONTH"] - 1];
            if (!array_key_exists($month, $broadgroups_obs_data[$broad_group_id]['years'][$year]['months'])) {
                $broadgroups_obs_data[$broad_group_id]['years'][$year]['months'][$month] = 0;
            }
            $broadgroups_obs_data[$broad_group_id]['years'][$year]['months'][$month]++;
            $broadgroups_obs_data[$broad_group_id]['years'][$year]['count']++;
        }
        $_SESSION["broadgroups_obs_data"] = $broadgroups_obs_data;
    }
    return $_SESSION["broadgroups_obs_data"];
}

// ------------------------------------------------------------------------------------------------------------------
// Broad Groups Seasonal Data ---------------------------------------------------------------------------------------
// ------------------------------------------------------------------------------------------------------------------
function getBroadGroupsSeasonalDataTable()
{
    $broadgroups_seasonal_data = loadBroadGroupsSeasonalData();
    $broadgroups_seasonal_data = adjust_period_start_month($broadgroups_seasonal_data);
    $broadgroups_seasonal_data = collate_months($broadgroups_seasonal_data);
    $broadgroups_seasonal_data = add_months_summary($broadgroups_seasonal_data);
    $broadgroups_seasonal_data = applyAverages($broadgroups_seasonal_data);
    $broadgroups_seasonal_data = apply_broadgroups_filter($broadgroups_seasonal_data, "id");
    $broadgroups_seasonal_data = process_order_by($broadgroups_seasonal_data, "name");
    $broadgroups_seasonal_data = paginate_items($broadgroups_seasonal_data);
    return $broadgroups_seasonal_data;
}

function loadBroadGroupsSeasonalData()
{
    $from_year = (isset($_SESSION["from_year"])) ? intval($_SESSION["from_year"]) : 2009;
    $to_year = (isset($_SESSION["to_year"])) ? intval($_SESSION["to_year"]) : intval(date("Y"));
    $broad_groups_seasonal_data = array();
    foreach (loadBroadGroupsTimeSeriesData() as $broadgroup) {
        $monthTotals = array();
        foreach (getShortMonthNames() as $month) {
            $monthTotals[$month] = 0;
        }
        foreach (array_keys($broadgroup["years"]) as $year) {
            if ($year >= $from_year && $year <= $to_year) {
                foreach (array_keys($broadgroup["years"][$year]["months"]) as $month) {
                    $month_count = $broadgroup["years"][$year]['months'][$month];
                    $monthTotals[$month] += $month_count;
                }
            }
        }
        $seasonal_data_item = array();
        $seasonal_data_item["id"] = $broadgroup["id"];
        $seasonal_data_item["name"] = $broadgroup["name"];
        $seasonal_data_item["months"] = $monthTotals;
        $broad_groups_seasonal_data[] = $seasonal_data_item;
    }
    return $broad_groups_seasonal_data;
}