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

        // Store building_id in session for use on other pages
        $_SESSION['building_id'] = $supervisor_building;

        // Use this variable later in the page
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
    <title>Maintenance Details</title>
    <link rel="stylesheet" href="styles/style_2.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color: black;">
    <header>
        <h1>Maintenance Details</h1>
    </header>

    <div class="main-flex">
        <div class="maintenance-container">
            <table class="table table-bordered border-dark">
                <thead>
                    <tr>
                        <th scope="col">Flat ID</th>
                        <th scope="col">Amount</th>
                        <th scope="col">Due Date</th>
                        <th scope="col">Payment Status</th>
                        <th scope="col">Payment Mode</th>
                        <th scope="col">Created at</th>
                        <th scope="col">Updated at</th>
                        <th scope="col">Operations</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $query = "SELECT * FROM maintenance";
                        $result = mysqli_query($conn , $query);

                        while($row = mysqli_fetch_assoc($result)) 
                        {
                            $maintenance_id = $row['maintenance_id'];
                            echo "<tr>
                                    <td>" . $row['flat_id'] . "</td>
                                    <td>" . $row['amount'] . "</td>
                                    <td>" . $row['due_date'] . "</td>
                                    <td>" . $row['payment_status'] . "</td>
                                    <td>" . $row['payment_mode'] . "</td>
                                    <td>" . $row['created_at'] . "</td>
                                    <td>" . $row['updated_at'] . "</td>
                                    <td>
                                        <a href='maintenance_details_update.php?update_id={$maintenance_id}' class='edit-btn'>Edit</a>
                                        <a href='maintenance_details_delete.php?delete_id={$maintenance_id}' class='delete-btn' onclick=\"return confirm('Are you sure you want to delete this record?');\">Delete</a>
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
                    $flat_id = $_POST['flat_id'];
                    $amount = $_POST['amount'];
                    $due_date = $_POST['due_date'];
                    $payment_status = $_POST['payment_status'];
                    $payment_mode = $_POST['payment_mode'];

                    $insert_query = "INSERT INTO maintenance (flat_id, amount, due_date, payment_status, payment_mode, created_at, updated_at) 
                                     VALUES ('$flat_id', '$amount', '$due_date', '$payment_status', '$payment_mode', NOW(), NOW())";

                    if(mysqli_query($conn, $insert_query)) {
                        echo "<script>
                                alert('Maintenance record added successfully!');
                                window.location = 'maintenance_details.php';
                            </script>";

                    } else {
                        echo "<p class='error-message'>Error: " . mysqli_error($conn) . "</p>";
                    }
                }
            ?>

            <h2>Add Maintenance Record</h2>
            <form method="POST">
                <input type="number" name="flat_id" placeholder="Flat ID" required autocomplete="off">
                <input type="number" step="0.01" name="amount" placeholder="Amount" required autocomplete="off">
                <input type="date" name="due_date" placeholder="Due Date" required autocomplete="off">

                <select name="payment_status" required>
                    <option value="" disabled selected>Select Payment Status</option>
                    <option value="Paid">Paid</option>
                    <option value="Due">Due</option>
                </select>

                <select name="payment_mode" required>
                    <option value="" disabled selected>Select Payment Mode</option>
                    <option value="Cash">Cash</option>
                    <option value="Online">Online</option>
                    <option value="UPI">UPI</option>
                    <option value="Cheque">Cheque</option>
                </select>

                <button type="submit" name="submit">Add Record</button>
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
                                    <td>" . $flat_row['flat_id'] . "</td>
                                    <td>" . $flat_row['resident_id'] . "</td>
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
