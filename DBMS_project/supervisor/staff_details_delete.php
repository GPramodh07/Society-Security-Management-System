<?php
include('../config/db_connect.php');
session_start();

if (isset($_GET['delete_id'])) {
    $staff_id = $_GET['delete_id'];

    $query = "DELETE FROM staff WHERE staff_id = '$staff_id'";
    $result = mysqli_query($conn, $query);

    if ($result) {
        echo "<script>
                alert('Staff record deleted successfully!');
                window.location.href='staff_details.php';
              </script>";
    } else {
        $error = mysqli_error($conn);
        echo "<script>
                alert('Error deleting record: $error');
                window.location.href='staff_details.php';
              </script>";
    }
} else {
    echo "<script>
            alert('No Staff ID specified.');
            window.location.href='staff_details.php';
          </script>";
}

$conn->close();
?>
