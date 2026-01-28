<?php
require_once './DB.php';
$id = $_POST['id'];
$sql = "SELECT * FROM venture WHERE id='$id'";
$result = mysqli_query($conn, $sql);
// output data of each row
while ($row = mysqli_fetch_array($result)) {
    $image = $row ['image'];
}
unlink($image);

$query = "DELETE from venture WHERE id='$id'";
mysqli_query($conn, $query);

?>