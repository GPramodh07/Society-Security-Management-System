<?php
include('../config/db_connect.php');
session_start();

if (isset($_GET['delete_id'])) {
    $vendor_id = $_GET['delete_id'];

    $query = "DELETE FROM vendor WHERE vendor_id = '$vendor_id'";
    $result = mysqli_query($conn, $query);

    if ($result) {
        echo "<script>
                alert('Vendor record deleted successfully!');
                window.location.href='vendor_details.php';
              </script>";
    } else {
        $error = mysqli_error($conn);
        echo "<script>
                alert('Error deleting record: $error');
                window.location.href='vendor_details.php';
              </script>";
    }
} else {
    echo "<script>
            alert('No Vendor ID specified.');
            window.location.href='vendor_details.php';
          </script>";
}

$conn->close();
?>
