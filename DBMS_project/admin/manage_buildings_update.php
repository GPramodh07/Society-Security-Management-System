<?php
include('../config/db_connect.php');

$id = $_GET['update_id'];

// Fetch building details
$search_query = "SELECT * FROM building WHERE building_id = '$id'";
$search_result = mysqli_query($conn, $search_query);

$row = mysqli_fetch_assoc($search_result);

$building_name = $row['building_name'];
$address = $row['address'];
$total_floors = $row['total_floors'];
$total_flats = $row['total_flats'];
$supervisor_id = $row['supervisor_id'];
$contact_number = $row['contact_number'];

if(isset($_POST['update'])) {
    $building_name = $_POST['building_name'];
    $address = $_POST['address'];
    $total_floors = $_POST['total_floors'];
    $total_flats = $_POST['total_flats'];
    $supervisor_id = $_POST['supervisor_id'];
    $contact_number = $_POST['contact_number'];

    $query = "UPDATE building 
              SET building_name='$building_name', address='$address', total_floors='$total_floors', total_flats='$total_flats', supervisor_id='$supervisor_id', contact_number='$contact_number'
              WHERE building_id = '$id'";

    $result = mysqli_query($conn, $query);

    if($result) {
        echo "<script>
                alert('Building Updated.');
                window.location.href = 'manage_buildings.php';
              </script>";
    } else {
        echo "<script>
                alert('Update Failed.');
                window.location.href = 'manage_buildings.php';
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
    <title>Update Building</title>
    <link rel="stylesheet" href="styles/update.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color: black;">
    <header>
        <h1>Update Building</h1>
    </header>

    <div class="main-flex">

        <!-- Left side: echoed building info -->
        <div class="container-box info-box">
            <h2>Building Details</h2>
            <p><strong>ID:</strong> <?php echo $id; ?></p>
            <p><strong>Name:</strong> <?php echo $building_name; ?></p>
            <p><strong>Address:</strong> <?php echo $address; ?></p>
            <p><strong>Total Floors:</strong> <?php echo $total_floors; ?></p>
            <p><strong>Total Flats:</strong> <?php echo $total_flats; ?></p>
            <p><strong>Supervisor ID:</strong> <?php echo $supervisor_id; ?></p>
            <p><strong>Contact Number:</strong> <?php echo $contact_number; ?></p>
        </div>

        <!-- Right side: update form -->
        <div class="container-box">
            <h2>Update Form</h2>
            <form method="POST">
                <input type="text" name="building_name" placeholder="Building Name" value="<?php echo $building_name; ?>" required>
                <input type="text" name="address" placeholder="Address" value="<?php echo $address; ?>" required>
                <input type="number" name="total_floors" placeholder="Total Floors" value="<?php echo $total_floors; ?>" required>
                <input type="number" name="total_flats" placeholder="Total Flats" value="<?php echo $total_flats; ?>" required>
                <input type="number" name="supervisor_id" placeholder="Supervisor ID" value="<?php echo $supervisor_id; ?>" required>
                <input type="text" name="contact_number" placeholder="Contact Number" value="<?php echo $contact_number; ?>" required>
                <button type="submit" name="update">Update</button>
            </form>
        </div>

    </div>
</body>
</html>
