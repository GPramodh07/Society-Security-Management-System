<?php
include('../config/db_connect.php');
session_start();

if (isset($_GET['delete_id'])) {
    $visitor_id = $_GET['delete_id'];

    $query = "DELETE FROM visitor WHERE visitor_id = '$visitor_id'";
    $result = mysqli_query($conn, $query);

    if ($result) {
        echo "<script>
                alert('Visitor record deleted successfully!');
                window.location.href='visitors_details.php';
              </script>";
    } else {
        $error = mysqli_error($conn);
        echo "<script>
                alert('Error deleting record: $error');
                window.location.href='visitors_details.php';
              </script>";
    }
} else {
    echo "<script>
            alert('No Visitor ID specified.');
            window.location.href='visitors_details.php';
          </script>";
}

$conn->close();
?>
