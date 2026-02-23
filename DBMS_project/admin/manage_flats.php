<?php
    include('../config/db_connect.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Flats</title>
    <link rel="stylesheet" href="styles/style_3.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color: black;">
    <h1>Manage Flats Page</h1>

    <div class="flat-container">
        <table class="table table-bordered border-dark">
            <thead>
                <tr>
                    <th scope="col">Flat ID</th>
                    <th scope="col">Building ID</th>
                    <th scope="col">Resident ID</th>
                    <th scope="col">Flat Number</th>
                    <th scope="col">Floor Number</th>
                    <th scope="col">Flat Type</th>
                    <th scope="col">Rent Amount</th>
                    <th scope="col">Status</th>
                    <th scope="col">Created At</th>
                    <th scope="col">Updated At</th>
                    <th scope="col">Operations</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    $query = "SELECT * FROM flat";
                    $result = mysqli_query($conn , $query);
                        
                    while($row = mysqli_fetch_assoc($result))
                    {
                        $flat_id = $row['flat_id'];
                        echo "<tr>
                                <td>" . $row['flat_id'] . "</td>
                                <td>" . $row['building_id'] . "</td>
                                <td>" . $row['resident_id'] . "</td>
                                <td>" . $row['flat_number'] . "</td>
                                <td>" . $row['floor_number'] . "</td>
                                <td>" . $row['flat_type'] . "</td>
                                <td>" . $row['rent_amount'] . "</td>
                                <td>" . $row['status'] . "</td>
                                <td>" . $row['created_at'] . "</td>
                                <td>" . $row['updated_at'] . "</td>
                                <td>
                                    <a href='manage_flats_update.php?update_id={$flat_id}' class='edit-btn'>Edit</a>
                                    <a href='manage_flats_delete.php?delete_id={$flat_id}' class='delete-btn' onclick=\"return confirm('Are you sure you want to delete this flat?');\">Delete</a>
                            </tr>";
                        }
                    ?>
            </tbody>
        </table>

    </div>

    <div class="resident-container">
        <h2 style="text-align: center;">Resident Details</h2>
        <table class="table table-bordered border-dark">
            <thead>
                <tr>
                    <th scope="col">Resident ID</th>
                    <th scope="col">Resident Name</th>
                    <th scope="col">Role</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    $query = "SELECT * FROM all_resident_details";
                    $result = mysqli_query($conn , $query);

                    while($row = mysqli_fetch_assoc($result))
                    {
                        echo "<tr>
                                <td>" . $row['resident_id'] . "</td>
                                <td>" . $row['residnet_name'] . "</td>
                                <td>" . $row['role'] . "</td>
                            </tr>";
                    }
                ?>
            </tbody>

        </table>
    </div>

    <div class="building-container">
        <h2 style="text-align: center;">Building Details</h2>
        <table class="table table-bordered border-dark">
            <thead>
                <tr>
                    <th scope="col">Building ID</th>
                    <th scope="col">Building Name</th>
                    <th scope="col">Total Flats</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    $query = "SELECT * FROM all_building_details";
                    $result = mysqli_query($conn , $query);
                    while($row = mysqli_fetch_assoc($result))
                    {
                        echo "<tr>
                                <td>" . $row['building_id'] . "</td>
                                <td>" . $row['building_name'] . "</td>
                                <td>" . $row['total_flats'] . "</td>
                            </tr>";
                    }
                ?>
            </tbody>
        </table>
    </div>

    <div class="add-flat-container">
        <?php
            if ($_SERVER["REQUEST_METHOD"] == "POST") 
            {
                $building_id = $_POST['building_id'];
                $flat_number = $_POST['flat_number'];
                $floor_number = $_POST['floor_number'];
                $resident_id = $_POST['resident_id'];
                $flat_type = $_POST['flat_type'];
                $status = $_POST['status'];
                $rent_ammount = $_POST['rent_amount'];
            
                $checkQuery = "SELECT 1 FROM flat WHERE building_id = '$building_id' AND flat_number = '$flat_number' LIMIT 1";
                $checkResult = mysqli_query($conn, $checkQuery);

                if ($checkResult && mysqli_num_rows($checkResult) > 0) 
                {
                    echo "<script>alert('Flat already exists in this building.');</script>";
                }
                else 
                {
                    $query = "INSERT INTO flat (building_id, flat_number, floor_number, resident_id, flat_type, status, rent_amount) VALUES ('$building_id', '$flat_number', '$floor_number', '$resident_id', '$flat_type', '$status', '$rent_ammount')";
                    $result = mysqli_query($conn, $query);
        
                    if ($result) 
                    {
                        echo "<script>alert('Flat added successfully.'); window.location='manage_flats.php';</script>";
                    }
                    else 
                    {
                        echo "<script>alert('Error adding flat.');</script>";
                    }
                }
            }
        ?>

        <h2>Add New Flat</h2>

        <form method="POST" action="">
            <input type="number" name="building_id" placeholder="Building ID" required>
            <input type="text" name="flat_number" placeholder="Flat NUmber" required>
            <input type="number" name="floor_number" placeholder="Floor Number" required>
            <input type="number" name="resident_id" placeholder="Resident ID" required>
            <select name="flat_type"  required>
                <option value="">Flat Type</option>
                <option value="1BHK">1BHK</option>
                <option value="2BHK">2BHK</option>
                <option value="3BHK">3BHK</option>
            </select>
            <select name="status">
                <option value="">Occupancy Status</option>
                <option value="Occupied">Occupied</option>
                <option value="Vacant">Vacant</option>
            </select>
            <input type="number" name="rent_amount" placeholder="Rent Amount" required>
            <input type="submit" value="Add Flat">
    </form>
    </div>

    <button onclick="window.location.href='manage_buildings.php'" class="back-btn">Manage Buildings</button>
    <button onclick="window.location.href='logout.php'" class="logout-btn">Logout</button>

</body>
</html>
