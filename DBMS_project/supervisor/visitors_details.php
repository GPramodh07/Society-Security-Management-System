<?php 
include('../config/db_connect.php');
session_start();

// Get supervisor's resident_id from session
$supervisor_id = $_SESSION['resident_id'] ?? null;

if ($supervisor_id) {
    // Query to get building_id for this supervisor
    $query = "SELECT building_id FROM building WHERE supervisor_id = $supervisor_id LIMIT 1";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $supervisor_building = $row['building_id'];

        // Store building_id in session
        $_SESSION['building_id'] = $supervisor_building;

        $assigned_building_id = $supervisor_building;
    } else {
        echo "<script>
            alert('No building assigned to this supervisor. Please contact admin.');
            window.location.href = '../login/login.php';
        </script>";
        exit();
    }
} else {
    echo "<script>
        alert('Session expired! Please log in again.');
        window.location.href = '../login/login.php';
    </script>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visitors Details</title>
    <link rel="stylesheet" href="styles/style_2.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color: black;">
    <header>
        <h1>Visitors Details</h1>
    </header>

    <div class="main-flex">
        <div class="maintenance-container">
            <table class="table table-bordered border-dark">
                <thead>
                    <tr>
                        <th scope="col">Visitor Name</th>
                        <th scope="col">Contact</th>
                        <th scope="col">Flat ID</th>
                        <th scope="col">Approval Status</th>
                        <th scope="col">Check In</th>
                        <th scope="col">Check Out</th>
                        <th scope="col">Created At</th>
                        <th scope="col">Operations</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $query = "SELECT * FROM visitor";
                        $result = mysqli_query($conn , $query);

                        while($row = mysqli_fetch_assoc($result)) 
                        {
                            $visitor_id = $row['visitor_id'];
                            echo "<tr>
                                    <td>" . ($row['visitor_name'] ?? '') . "</td>
                                    <td>" . ($row['contact'] ?? '') . "</td>
                                    <td>" . ($row['flat_id'] ?? '') . "</td>
                                    <td>" . ($row['approval_status'] ?? '') . "</td>
                                    <td>" . ($row['check_in'] ?? '') . "</td>
                                    <td>" . ($row['check_out'] ?? '') . "</td>
                                    <td>" . ($row['created_at'] ?? '') . "</td>

                                    <td>
                                        <a href='visitor_details_update.php?update_id={$visitor_id}' class='edit-btn'>Edit</a>
                                        <a href='visitor_details_delete.php?delete_id={$visitor_id}' class='delete-btn' onclick=\"return confirm('Are you sure you want to delete this record?');\">Delete</a>
                                    </td>
                                  </tr>";
                        }
                    ?>
                </tbody>
            </table>
            <a href="supervisor_dashboard.php" class="back-btn">Back to Dashboard</a>
            <a href="logout.php" class="back-btn">Logout</a>
        </div>

        <div class="right-side">
            <div class="add-maintenance-form">
                <?php
                    if(isset($_POST['submit'])) {
                        $visitor_name = $_POST['visitor_name'];
                        $contact = $_POST['contact'];
                        $flat_id = $_POST['flat_id'];
                        $approval_status = $_POST['approval_status'];
                        $check_in = $_POST['check_in'];
                        $check_out = $_POST['check_out'];

                        $insert_query = "INSERT INTO visitor (visitor_name, contact, flat_id, approval_status, check_in, check_out, created_at)
                                         VALUES ('$visitor_name', '$contact', '$flat_id', '$approval_status', '$check_in', '$check_out', NOW())";

                        if(mysqli_query($conn, $insert_query)) {
                            echo "<script>
                                    alert('Visitor record added successfully!');
                                    window.location = 'visitors_details.php';
                                </script>";
                        } else {
                            echo "<p class='error-message'>Error: " . mysqli_error($conn) . "</p>";
                        }
                    }
                ?>

                <h2>Add Visitor Record</h2>
                <form method="POST">
                    <input type="text" name="visitor_name" placeholder="Visitor Name" required autocomplete="off">
                    <input type="text" name="contact" placeholder="Contact" required autocomplete="off">
                    <input type="number" name="flat_id" placeholder="Flat ID" required autocomplete="off">

                    <select name="approval_status" required>
                        <option value="" disabled selected>Select Approval Status</option>
                        <option value="Pending">Pending</option>
                        <option value="Approved">Approved</option>
                        <option value="Denied">Denied</option>
                    </select>

                    <label>Check In:</label>
                    <input type="datetime-local" name="check_in" required>

                    <label>Check Out:</label>
                    <input type="datetime-local" name="check_out">

                    <button type="submit" name="submit">Add Visitor</button>
                </form>
            </div>

            <div class="flat-details">
                <?php
                    echo "<h2>Your Assigned Building ID: $assigned_building_id</h2>";
                ?>

                <table class="table table-bordered border-dark">
                    <thead>
                        <tr>
                            <th scope="col">Flat ID</th>
                            <th scope="col">Resident ID</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            $flat_query = "SELECT flat_id, resident_id FROM flat WHERE building_id = $assigned_building_id";
                            $flat_result = mysqli_query($conn , $flat_query);

                            while($flat_row = mysqli_fetch_assoc($flat_result)) {
                                echo "<tr>
                                        <td>" . ($flat_row['flat_id'] ?? '') . "</td>
                                        <td>" . ($flat_row['resident_id'] ?? '') . "</td>
                                    </tr>";
                            }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
