<?php
include('../config/db_connect.php');
session_start();

if (isset($_GET['delete_id'])) {
    $maintenance_id = $_GET['delete_id'];

    $query = "DELETE FROM maintenance WHERE maintenance_id = '$maintenance_id'";
    $result = mysqli_query($conn, $query);

    if ($result) {
        echo "<script>
                alert('Maintenance record deleted successfully!');
                window.location.href='maintenance_details.php';
              </script>";
    } else {
        $error = mysqli_error($conn);
        echo "<script>
                alert('Error deleting record: $error');
                window.location.href='maintenance_details.php';
              </script>";
    }
} else {
    echo "<script>
            alert('No Maintenance ID specified.');
            window.location.href='maintenance_details.php';
          </script>";
}

$conn->close();
?>
