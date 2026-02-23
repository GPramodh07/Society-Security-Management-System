<?php
include('../config/db_connect.php');

$id = $_GET['update_id'];

// Fetch flat details
$search_query = "SELECT * FROM flat WHERE flat_id = '$id'";
$search_result = mysqli_query($conn, $search_query);

$row = mysqli_fetch_assoc($search_result);

$building_id = $row['building_id'];
$resident_id = $row['resident_id'];
$flat_number = $row['flat_number'];
$floor_number = $row['floor_number'];
$flat_type = $row['flat_type'];
$status = $row['status'];
$rent_amount = $row['rent_amount'];

if(isset($_POST['update'])) {
    $building_id = $_POST['building_id'];
    $resident_id = $_POST['resident_id'];
    $flat_number = $_POST['flat_number'];
    $floor_number = $_POST['floor_number'];
    $flat_type = $_POST['flat_type'];
    $status = $_POST['status'];
    $rent_amount = $_POST['rent_amount'];

    $query = "UPDATE flat 
              SET building_id='$building_id', resident_id='$resident_id', flat_number='$flat_number', floor_number='$floor_number', flat_type='$flat_type', status='$status', rent_amount='$rent_amount'
              WHERE flat_id = '$id'";

    $result = mysqli_query($conn, $query);

    if($result) {
        echo "<script>
                alert('Flat Updated.');
                window.location.href = 'manage_flats.php';
              </script>";
    } else {
        echo "<script>
                alert('Update Failed.');
                window.location.href = 'manage_flats.php';
              </script>";
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Flat</title>
    <link rel="stylesheet" href="styles/update.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color: black;">
    <header>
        <h1>Update Flat</h1>
    </header>

    <div class="main-flex">

        <!-- Left side: echoed flat info -->
        <div class="container-box info-box">
            <h2>Flat Details</h2>
            <p><strong>Flat ID:</strong> <?php echo $id; ?></p>
            <p><strong>Building ID:</strong> <?php echo $building_id; ?></p>
            <p><strong>Resident ID:</strong> <?php echo $resident_id; ?></p>
            <p><strong>Flat Number:</strong> <?php echo $flat_number; ?></p>
            <p><strong>Floor Number:</strong> <?php echo $floor_number; ?></p>
            <p><strong>Flat Type:</strong> <?php echo $flat_type; ?></p>
            <p><strong>Status:</strong> <?php echo $status; ?></p>
            <p><strong>Rent Amount:</strong> <?php echo $rent_amount; ?></p>
        </div>

        <!-- Right side: update form -->
        <div class="container-box">
            <h2>Update Form</h2>
            <form method="POST">
                <input type="number" name="building_id" placeholder="Building ID" value="<?php echo $building_id; ?>" required>
                <input type="number" name="resident_id" placeholder="Resident ID" value="<?php echo $resident_id; ?>" required>
                <input type="text" name="flat_number" placeholder="Flat Number" value="<?php echo $flat_number; ?>" required>
                <input type="number" name="floor_number" placeholder="Floor Number" value="<?php echo $floor_number; ?>" required>
                <select name="flat_type" required>
                    <option value="">Flat Type</option>
                    <option value="1BHK" <?php if($flat_type=="1BHK") echo "selected"; ?>>1BHK</option>
                    <option value="2BHK" <?php if($flat_type=="2BHK") echo "selected"; ?>>2BHK</option>
                    <option value="3BHK" <?php if($flat_type=="3BHK") echo "selected"; ?>>3BHK</option>
                </select>
                <select name="status" required>
                    <option value="">Occupancy Status</option>
                    <option value="Occupied" <?php if($status=="Occupied") echo "selected"; ?>>Occupied</option>
                    <option value="Vacant" <?php if($status=="Vacant") echo "selected"; ?>>Vacant</option>
                </select>
                <input type="number" name="rent_amount" placeholder="Rent Amount" value="<?php echo $rent_amount; ?>" required>
                <button type="submit" name="update">Update</button>
            </form>
        </div>

    </div>

</body>
</html>
