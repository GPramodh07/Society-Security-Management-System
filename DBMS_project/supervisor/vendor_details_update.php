<?php
include('../config/db_connect.php');
session_start();

$supervisor_id = $_SESSION['resident_id'] ?? null;
$supervisor_building_id = $_SESSION['building_id'] ?? null;

if (!$supervisor_id || !$supervisor_building_id) {
    echo "<script>
            alert('No building assigned to this supervisor. Please log in again.');
            window.location.href = '../login/login.php';
        </script>";
    exit();
}

// Get vendor id to update
$vendor_id = $_GET['update_id'] ?? null;

if (!$vendor_id) {
    echo "<script>
            alert('Invalid Vendor ID.');
            window.location.href='vendor_details.php';
          </script>";
    exit();
}

// Fetch current vendor details
$query = "SELECT * FROM vendor WHERE vendor_id = $vendor_id LIMIT 1";
$result = mysqli_query($conn, $query);

if (!$result || mysqli_num_rows($result) == 0) {
    echo "<script>
            alert('Vendor not found.');
            window.location.href='vendor_details.php';
          </script>";
    exit();
}

$vendor = mysqli_fetch_assoc($result);

// Handle form submission
if (isset($_POST['submit'])) {
    $vendor_name = $_POST['vendor_name'];
    $phone = $_POST['phone'];
    $role = $_POST['role'];
    $flat_id = $_POST['flat_id'];
    $check_in = $_POST['check_in'];
    $check_out = $_POST['check_out'];
    $code = $_POST['code'];

    $update_query = "UPDATE vendor SET
                        vendor_name='$vendor_name',
                        phone='$phone',
                        role='$role',
                        flat_id='$flat_id',
                        check_in='$check_in',
                        check_out='$check_out',
                        code='$code'
                     WHERE vendor_id = $vendor_id";

    if (mysqli_query($conn, $update_query)) {
        echo "<script>
                alert('Vendor details updated successfully!');
                window.location.href='vendor_details.php';
              </script>";
    } else {
        echo "<p class='error-message'>Error: " . mysqli_error($conn) . "</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Update Vendor Details</title>
<link rel="stylesheet" href="styles/vendor_update.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color: black;">
<header>
    <h1>Update Vendor Details</h1>
</header>

<div class="main-flex">
    <div class="details-container">
        <form method="POST">
            <div class="form-group">
                <label>Vendor Name: </label>
                <input type="text" name="vendor_name" value="<?php echo htmlspecialchars($vendor['vendor_name']); ?>" required>
            </div>

            <div class="form-group">
                <label>Phone: </label>
                <input type="text" name="phone" value="<?php echo htmlspecialchars($vendor['phone']); ?>" required>
            </div>

            <div class="form-group">
                <label>Role: </label>
                <select name="role" required>
                    <option value="Milk" <?php if($vendor['role']=='Milk') echo 'selected'; ?>>Milk</option>
                    <option value="Newspaper" <?php if($vendor['role']=='Newspaper') echo 'selected'; ?>>Newspaper</option>
                    <option value="Grocery" <?php if($vendor['role']=='Grocery') echo 'selected'; ?>>Grocery</option>
                    <option value="Water" <?php if($vendor['role']=='Water') echo 'selected'; ?>>Water</option>
                    <option value="Others" <?php if($vendor['role']=='Others') echo 'selected'; ?>>Others</option>
                </select>
            </div>

            <div class="form-group">
                <label>Flat ID: </label>
                <input type="number" name="flat_id" value="<?php echo htmlspecialchars($vendor['flat_id']); ?>" required>
            </div>

            <div class="form-group">
                <label>Check In: </label>
                <input type="datetime-local" name="check_in" value="<?php echo date('Y-m-d\TH:i', strtotime($vendor['check_in'])); ?>" required>
            </div>

            <div class="form-group">
                <label>Check Out: </label>
                <input type="datetime-local" name="check_out" value="<?php echo $vendor['check_out'] ? date('Y-m-d\TH:i', strtotime($vendor['check_out'])) : ''; ?>">
            </div>

            <div class="form-group">
                <label>Code: </label>
                <input type="text" name="code" value="<?php echo htmlspecialchars($vendor['code']); ?>" required>
            </div>

            <button type="submit" name="submit">Update Vendor</button>
        </form>
    </div>
</div>

</body>
</html>
