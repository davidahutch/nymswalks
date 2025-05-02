<?php
require_once '../process.php';
$mysqli = new mysqli('localhost', 'root', '', 'walkie') or die(mysqli_connect_error($mysqli));

$id = 0;
$name = "";
$update = false;

session_start();

function load_filtered_rows()
{
    global $mysqli;

    $result = $mysqli->query("SELECT * FROM `area`") or die(mysqli_connect_error($mysqli));
    return $result;
}
?>


