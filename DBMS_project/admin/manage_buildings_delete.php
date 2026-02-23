<?php 
include ('../config/db_connect.php');

$id = $_GET['delete_id'];

$query = "DELETE FROM building WHERE building_id = '$id'";
$result = mysqli_query($conn, $query);

if($result) {
    echo "<script>
            alert('Deleted successfully!');
            window.location.href='manage_buildings.php';
          </script>";
} 
else {
    $error = mysqli_error($conn);

    echo "<script>
            alert('Error: $error');
            window.location.href='manage_buildings.php';
          </script>";
}
?>
