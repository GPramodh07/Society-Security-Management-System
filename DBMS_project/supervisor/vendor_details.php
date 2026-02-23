<?php 
include('../config/db_connect.php');
session_start();

$supervisor_id = $_SESSION['resident_id'] ?? null;
$supervisor_building_id = $_SESSION['building_id'] ?? null;

// echo "supervisor_id: " . $supervisor_id . "<br>";
// echo "supervisor_building_id: " . $supervisor_building_id . "<br>";

if (!$supervisor_id || !$supervisor_building_id) 
{
    echo "<script>
            alert('No building assigned to this supervisor. Please phone admin.');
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
    <title>Vendor Details</title>
    <link rel="stylesheet" href="styles/style_4.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color: black;">
    <header>
        <h1>Vendor and Regular Visitor Details</h1>
    </header>

    <div class="main-flex">
        <!-- Vendor Table -->
        <div class="details-container">
            <table class="table table-bordered border-dark">
                <thead>
                    <tr>
                        <th>Vendor Name</th>
                        <th>phone</th>
                        <th>Role</th>
                        <th>Flat ID</th>
                        <th>Check In</th>
                        <th>Check Out</th>
                        <th>Created At</th>
                        <th>Code</th>
                        <th>Operations</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $query = "SELECT * FROM vendor";
                        $result = mysqli_query($conn, $query);

                        while($row = mysqli_fetch_assoc($result))
                        {
                            $vendor_id = $row['vendor_id'];

                            echo "<tr>
                                    <td>" . $row['vendor_name'] . "</td>
                                    <td>" . $row['phone'] . "</td>
                                    <td>" . $row['role'] . "</td>
                                    <td>" . $row['flat_id'] . "</td>
                                    <td>" . $row['check_in'] . "</td>
                                    <td>" . $row['check_out'] . "</td>
                                    <td>" . $row['created_at'] . "</td>
                                    <td>" . $row['code'] . "</td>
                                    <td>
                                        <a href='vendor_details_update.php?update_id={$vendor_id}' class='edit-btn'>Edit</a>
                                        <a href='vendor_details_delete.php?delete_id={$vendor_id}' class='delete-btn' onclick=\"return confirm('Are you sure you want to delete this record?');\">Delete</a>
                                    </td>
                                </tr>";
                        }
                    ?>
                </tbody>
            </table>
            <a href="supervisor_dashboard.php" class="back-btn">Back to Dashboard</a>
            <a href="logout.php" class="back-btn">Logout</a>
        </div>

        <!-- Right Side: Codes and Add Vendor -->
        <div class="right-side">
            <div class="codes-container">
                <table class="table table-bordered border-dark">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Code</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            $query = "SELECT * FROM vendor_regular_codes";
                            $result = mysqli_query($conn, $query);

                            while($row = mysqli_fetch_assoc($result))
                            {
                                echo "<tr>
                                        <td>" . $row['name'] . "</td>
                                        <td>" . $row['code'] . "</td>
                                    </tr>";
                            }
                        ?>
                    </tbody>
                </table>

                <!-- Add Code Form -->
                <?php
                    if (isset($_POST['submit_code'])) 
                    {
                        $name = $_POST['name'];
                        $code = $_POST['code'];

                        $query = "SELECT * FROM vendor_regular_codes WHERE code = '$code' LIMIT 1";
                        $result = mysqli_query($conn, $query);

                        if ($result && mysqli_num_rows($result) > 0) 
                        {
                            echo "<script>alert('This code already exists!'); window.history.back();</script>";
                        } 
                        else 
                        {
                            $insert_query = "INSERT INTO vendor_regular_codes (name, code) VALUES ('$name', '$code')";
                            if (mysqli_query($conn, $insert_query)) {
                                echo "<script>alert('Code added successfully.'); window.location.href='vendor_details.php';</script>";
                            } else {    
                                echo "<p class='error-message'>Error: " . mysqli_error($conn) . "</p>";
                            }
                        }
                    }   
                ?>

                <form method="POST">
                    <h3>Codes</h3>
                    <input type="text" name="name" placeholder="Name" required autocomplete="off">
                    <input type="text" name="code" placeholder="Code" required autocomplete="off">
                    <button type="submit" name="submit_code">Add Code</button>
                </form>
            </div>

            <!-- Add Vendor Form -->
            <div class="add-vendor">
                <?php
                    if(isset($_POST['submit_visitor']))
                    {
                        $vendor_name = $_POST['vendor_name'];
                        $phone = $_POST['phone'];
                        $role = $_POST['role'];
                        $flat_id = $_POST['flat_id'];
                        $check_in = $_POST['check_in'];
                        $check_out = $_POST['check_out'];
                        $code = $_POST['code'];

                        // Check if code exists
                        $check_code = "SELECT * FROM vendor_regular_codes WHERE code = '$code' LIMIT 1";
                        $res = mysqli_query($conn, $check_code);

                        if($res && mysqli_num_rows($res) > 0)
                        {
                            // Optional: Check if flat exists to avoid foreign key error
                            $check_flat = "SELECT * FROM flat WHERE flat_id = '$flat_id' LIMIT 1";
                            $flat_res = mysqli_query($conn, $check_flat);

                            if($flat_res && mysqli_num_rows($flat_res) > 0)
                            {
                                $insert_query = "INSERT INTO vendor (vendor_name, phone, role, flat_id, check_in, check_out, code) 
                                                 VALUES ('$vendor_name', '$phone', '$role', '$flat_id', '$check_in', '$check_out', '$code')";

                                if(mysqli_query($conn, $insert_query))
                                {
                                    echo "<script>alert('Vendor added successfully.'); window.location.href='vendor_details.php';</script>";
                                }
                                else
                                {
                                    echo "<p class='error-message'>Error: " . mysqli_error($conn) . "</p>";
                                }
                            }
                            else
                            {
                                echo "<script>alert('Invalid Flat ID!'); window.history.back();</script>";
                            }

                        }
                        else
                        {
                            echo "<script>alert('Unknown person! Add code first.'); window.history.back();</script>";
                        }
                    }
                ?>

                <h3>Add Vendor/Regular Visitor</h3>
                <form method="POST">
                    <input type="text" name="vendor_name" placeholder="Vendor Name" required autocomplete="off">
                    <input type="text" name="phone" placeholder="phone" required autocomplete="off">
                    <select name="role" required autocomplete="off">
                        <option value="">Select Role</option>
                        <option value="Milk">Milk</option>
                        <option value="Newspaper">Newspaper</option>
                        <option value="Grocery">Grocery</option>
                        <option value="Water">Water</option>
                        <option value="Others">Others</option>
                    </select>
                    <input type="text" name="flat_id" placeholder="Flat ID" required autocomplete="off">
                    <input type="datetime-local" name="check_in" placeholder="Check In" required autocomplete="off">
                    <input type="datetime-local" name="check_out" placeholder="Check Out" required autocomplete="off">
                    <input type="text" name="code" placeholder="Code" required autocomplete="off">    
                    <button type="submit" name="submit_visitor">Add Vendor</button>
                </form>
            </div>

            <div class="flat-container">
                <?php
                    echo "<h2>Your Assigned Building ID: $supervisor_building_id</h2>";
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
                            $flat_query = "SELECT flat_id, resident_id FROM flat WHERE building_id = $supervisor_building_id";
                            $flat_result = mysqli_query($conn, $flat_query);

                            while($flat_row = mysqli_fetch_assoc($flat_result))
                            {
                                echo "<tr>
                                        <td>" . $flat_row['flat_id'] . "</td>
                                        <td>" . $flat_row['resident_id'] . "</td>
                                    </tr>";
                            }
                        ?>
                    </tbody>
            </div>

        </div>
    </div>

</body>
</html>
