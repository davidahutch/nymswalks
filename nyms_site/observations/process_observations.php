<?php
require_once '../process.php';

function getObservations()
{
    if (!isset($_SESSION["observations"])) {
        $_SESSION["observations"] = getAllObservations();
    }
    $observations = $_SESSION["observations"];
    $observations = apply_parks_filter($observations, 'ParkID');
    $observations = apply_dates_filter($observations, 'walkDate');
    $observations = apply_sp_entries_filter($observations, "MushroomID", "Species");
    $observations = apply_months_filter($observations);
    $observations = apply_mushrooms_filter($observations, 'MushroomID');
    $observations = apply_broadgroups_filter($observations, 'BroadGroupID');
    $observations = process_order_by($observations, "ObservationID");
    $observations = paginate_items($observations);

    return $observations;
}





