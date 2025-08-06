<?php
require_once '../process.php';

// ** FORM POST HANDLING ****************************************************************************



// ** TABLE DATA LOADING FUNCTIONS ************************************************************************************

function getWalk()
{
    global $mysqli;
    $query = "SELECT w.WalkID, w.walkDate, p.ParkName 
        FROM walks AS w 
        INNER JOIN parks AS p ON w.parkId = p.ParkID
        WHERE w.WalkID = ( ? )";
    $stmt = $mysqli->prepare($query);
    $stmt->execute(array($_SESSION['walk_id']));
    $result = $stmt->get_result();
    $stmt->close();
    $walkData = $result->fetch_array();
    $_SESSION['walk_date'] = $walkData['walkDate'];
    $walkData['WALK_NAME'] = $walkData['ParkName'] . " - " . date("M j, Y", strtotime($walkData['walkDate']));
    return $walkData;
}

function getWalkObservations()
{
    global $mysqli;
    $query = "SELECT m.MushroomID, m.Genus, m.Species
        FROM observations As o 
        Inner JOIN mushroom AS m ON m.MushroomID = o.MushroomID
        Inner JOIN walks AS w ON w.WalkID = o.WalkId
        WHERE o.WalkId = ( ? )";
    $stmt = $mysqli->prepare($query);
    $stmt->execute(array($_SESSION['walk_id']));
    $result = $stmt->get_result();
    $stmt->close();
    $observations = array();
    while ($row = mysqli_fetch_assoc($result)) {
        $row['BINOMIAL'] = $row['Genus'] . " " . $row['Species'];
        $observations[] = $row;
    }
    $observations = process_order_by($observations, "BINOMIAL");
    $observations = paginate_items($observations);
    return $observations;
}