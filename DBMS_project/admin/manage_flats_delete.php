<?php
include('../config/db_connect.php');

if (isset($_GET['delete_id'])) {
    $flat_id = $_GET['delete_id'];

    $query = "DELETE FROM flat WHERE flat_id = '$flat_id'";
    $result = mysqli_query($conn, $query);

    if ($result) {
        echo "<script>
                alert('Flat deleted successfully!');
                window.location.href='manage_flats.php';
              </script>";
    } else {
        $error = mysqli_error($conn);
        echo "<script>
                alert('Error deleting flat: $error');
                window.location.href='manage_flats.php';
              </script>";
    }
} else {
    echo "<script>
            alert('No Flat ID specified.');
            window.location.href='manage_flats.php';
          </script>";
}

$conn->close();
?>
