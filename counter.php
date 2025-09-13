<?php
    // if(is_file("../methods/config.php")) include_once("../methods/config.php");

// Get the current count
$sql = "SELECT visitcount FROM visits WHERE id = 1";
$result = $conn->query($sql);

// Increment the count
$count = 0;

if($result && mysqli_num_rows($result) > 0){
    // Output data of each row
    $row = $result->fetch_assoc();
    $count = $row['visitcount'];
} else {
    // Initialize count if not present
    $count = 0;
}



// Update the count in the database
$sql = "UPDATE visits SET visitcount = $count+1 WHERE id = 1";
$conn->query($sql);

?>
