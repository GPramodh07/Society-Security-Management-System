<?php
    include('../config/db_connect.php');
?>

<!DOCTYPE html>
<html lang = "en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>manage Buildings</title>
        <link rel="stylesheet" href="styles/style_2.css">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body style="background-color: black">
        <h1>Manage Buildings Page</h1>

    <div class="main-flex">
        <div class="buildings-container">
            <table class="table table-bordered border-dark">
                <thead>
                    <tr>
                        <th scope="col">Building ID</th>
                        <th scope="col">Building Name</th>
                        <th scope="col">Address</th>
                        <th scope="col">Total Floors</th>
                        <th scope="col">Total Flats</th>
                        <th scope="col">Supervisor ID</th>
                        <th scope="col">Phone</th>
                        <th scope="col">Created Date</th>
                        <th scope="col">Updated Date</th>
                        <th scope="col">Operations</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $query = "SELECT * FROM building";
                        $result = mysqli_query($conn , $query);

                        while($row = mysqli_fetch_assoc($result))
                        {
                            $building_id = $row['building_id'];
                            echo "<tr>
                                    <td>" . $row['building_id'] . "</td>
                                    <td>" . $row['building_name'] . "</td>
                                    <td>" . $row['address'] . "</td>
                                    <td>" . $row['total_floors'] . "</td>
                                    <td>" . $row['total_flats'] . "</td>
                                    <td>" . $row['supervisor_id'] . "</td>
                                    <td>" . $row['contact_number'] . "</td>
                                    <td>" . $row['created_at'] . "</td>
                                    <td>" . $row['updated_at'] . "</td>
                                    <td>
                                        <a href='manage_buildings_update.php?update_id={$building_id}' class='edit-btn'>Edit</a>
                                        <a href='manage_buildings_delete.php?delete_id={$building_id}' class='delete-btn' onclick=\"return confirm('Are you sure you want to delete this building?');\">Delete</a>
                                </tr>";
                        }
                    ?>
                </tbody>
            </table>
        </div>
    <div class="right-side">
        <div class="supervisors-container">
            <h2 style="text-align: center;">Supervisor Details</h2>
            <table class="table table-bordered border-dark">
                <thead>
                    <tr>
                        <th scope="col">Supervisor ID</th>
                        <th scope="col">Supervisor Name</th>
                        <th scope="col">Supervisor phone</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $query = "SELECT * FROM all_supervisors";
                        $result = mysqli_query($conn , $query);

                        while($row = mysqli_fetch_assoc($result))
                        {
                            echo "<tr>
                                    <td>" . $row['resident_id'] . "</td>
                                    <td>" . $row['residnet_name'] . "</td>
                                    <td>" . $row['phone'] . "</td>
                                </tr>";
                        }
                    ?>
                </tbody>
            </table>
        </div>

        <?php
            if(isset($_POST['add_building']))
            {
                $building_name = $_POST['building_name'];
                $address = $_POST['address'];
                $total_floors = $_POST['total_floors'];
                $total_flats = $_POST['total_flats'];
                $supervisor_id = $_POST['supervisor_id'];
                $contact_number = $_POST['contact_number'];

                $checkQuery = "SELECT 1 FROM building WHERE building_name = '$building_name' LIMIT 1";
                $checkResult = mysqli_query($conn, $checkQuery);

                if ($checkResult && mysqli_num_rows($checkResult) > 0) 
                {
                    echo "<script>alert('Building already exists.');</script>";
                }
                else 
                {
                    $query = "INSERT INTO building ( building_name , address , total_floors , total_flats , supervisor_id , contact_number) VALUES ('$building_name','$address', '$total_floors','$total_flats' , '$supervisor_id' ,'$contact_number')";
                    $result = mysqli_query($conn, $query);

                    if ($result) 
                    {
                        echo "<script>alert('Building added successfully'); window.location='manage_buildings.php';</script>";
                    }
                    else 
                    {
                        echo "<script>alert('Error adding building.');</script>";
                    }
                }
            }
        ?>

        <div class="add-building-form">
            <h2>Add New Building</h2>
            <form method="POST">
                <input type="text" name="building_name" placeholder="Building Name" required autocomplete="off">
                <input type="text" name="address" placeholder="Address" required autocomplete="off">
                <input type="number" name="total_floors" placeholder="Total Floors" required autocomplete="off">
                <input type="number" name="total_flats" placeholder="Total Flats" required autocomplete="off">
                <input type="number" name="supervisor_id" placeholder="Supervisor ID" required autocomplete="off">
                <input type="text" name="contact_number" placeholder="Contact Number" required autocomplete="off">
                <button type="submit" name="add_building">Add Building</button> 
            </form>
        </div>
    </div>
    </div>
    <button onclick="window.location.href='manage_flats.php'" class="back-btn">Manage Flats</button>
    <button onclick="window.location.href='logout.php'" class="logout-btn">Logout</button>
    </body>
</html>