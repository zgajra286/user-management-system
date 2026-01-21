<?php
include 'db.php';

if(!isset($_GET['ID'])){
    die("No ID provided");
}

$ID = $_GET['ID'];

$sql = "DELETE FROM add_users WHERE ID = $ID";

if($conn->query($sql) === TRUE){
    header("Location: index.php");
    exit;
} else {
    echo "Error deleting: " . $conn->error;
}
?>

