<?php
include('../config/db_connect.php');
session_start();

// Get supervisor's resident_id from session
$supervisor_id = $_SESSION['resident_id'] ?? null;

if (!$supervisor_id) {
    echo "<script>
        alert('Session expired! Please log in again.');
        window.location.href = '../login/login.php';
    </script>";
    exit();
}

// Get the maintenance record to update
$id = $_GET['update_id'];

$search_query = "SELECT * FROM maintenance WHERE maintenance_id = '$id'";
$search_result = mysqli_query($conn, $search_query);

$row = mysqli_fetch_assoc($search_result);

$flat_id = $row['flat_id'];
$amount = $row['amount'];
$due_date = $row['due_date'];
$payment_status = $row['payment_status'];
$payment_mode = $row['payment_mode'];

if(isset($_POST['update'])) {
    $flat_id = $_POST['flat_id'];
    $amount = $_POST['amount'];
    $due_date = $_POST['due_date'];
    $payment_status = $_POST['payment_status'];
    $payment_mode = $_POST['payment_mode'];

    $update_query = "UPDATE maintenance 
                     SET flat_id='$flat_id', amount='$amount', due_date='$due_date', payment_status='$payment_status', payment_mode='$payment_mode', updated_at=NOW()
                     WHERE maintenance_id='$id'";

    if(mysqli_query($conn, $update_query)) {
        echo "<script>
                alert('Maintenance record updated successfully!');
                window.location='maintenance_details.php';
              </script>";
    } else {
        echo "<script>
                alert('Update failed!');
                window.location='maintenance_details.php';
              </script>";
        exit();
    }
}

// Get the supervisor's assigned building
$building_query = "SELECT building_id FROM building WHERE supervisor_id = $supervisor_id LIMIT 1";
$building_result = mysqli_query($conn, $building_query);
$building_row = mysqli_fetch_assoc($building_result);
$assigned_building_id = $building_row['building_id'];
$_SESSION['building_id'] = $assigned_building_id;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Maintenance</title>
    <link rel="stylesheet" href="styles/update.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color: black;">
    <header>
        <h1>Update Maintenance Record</h1>
    </header>

    <div class="main-flex">

        <!-- Left side: current maintenance info -->
        <div class="container-box info-box">
            <h2>Maintenance Details</h2>
            <p><strong>Maintenance ID:</strong> <?php echo $id; ?></p>
            <p><strong>Flat ID:</strong> <?php echo $flat_id; ?></p>
            <p><strong>Amount:</strong> <?php echo $amount; ?></p>
            <p><strong>Due Date:</strong> <?php echo $due_date; ?></p>
            <p><strong>Payment Status:</strong> <?php echo $payment_status; ?></p>
            <p><strong>Payment Mode:</strong> <?php echo $payment_mode; ?></p>
        </div>

        <!-- Right side: update form -->
        <div class="container-box">
            <h2>Update Form</h2>
            <form method="POST">
                <input type="number" name="flat_id" placeholder="Flat ID" value="<?php echo $flat_id; ?>" required>
                <input type="number" step="0.01" name="amount" placeholder="Amount" value="<?php echo $amount; ?>" required>
                <input type="date" name="due_date" placeholder="Due Date" value="<?php echo $due_date; ?>" required>

                <select name="payment_status" required>
                    <option value="">Select Payment Status</option>
                    <option value="Paid" <?php if($payment_status=="Paid") echo "selected"; ?>>Paid</option>
                    <option value="Due" <?php if($payment_status=="Due") echo "selected"; ?>>Due</option>
                </select>

                <select name="payment_mode" required>
                    <option value="">Select Payment Mode</option>
                    <option value="Cash" <?php if($payment_mode=="Cash") echo "selected"; ?>>Cash</option>
                    <option value="Online" <?php if($payment_mode=="Online") echo "selected"; ?>>Online</option>
                    <option value="UPI" <?php if($payment_mode=="UPI") echo "selected"; ?>>UPI</option>
                    <option value="Cheque" <?php if($payment_mode=="Cheque") echo "selected"; ?>>Cheque</option>
                </select>

                <button type="submit" name="update">Update Record</button>
            </form>
        </div>

    </div>
</body>
</html>
