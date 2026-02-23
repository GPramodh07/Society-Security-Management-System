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
    <title>Maintenance Details</title>
    <link rel="stylesheet" href="styles/style_3.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color: black;">
    <header>
        <h1>Staff Details</h1>
    </header>

    <div class="mina-flex">
        <div class="staff-container">
            <table class="table table-bordered border-dark">
                <thead>
                    <tr>
                        <th scope="col">Staff Name</th>
                        <th scope="col">Role</th>
                        <th scope="col">Phone</th>
                        <th scope="col">Shift Time</th>
                        <th scope="col">Assigned Building</th>
                        <th scope="col">Created At</th>
                        <th scope="col">Updated At</th>
                        <th scope="col">Operations</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $query = "SELECT * FROM staff";
                        $result = mysqli_query($conn, $query);

                        while($row = mysqli_fetch_assoc($result))
                        {
                            $staff_id = $row['staff_id'];
                            echo "<tr>
                                    <td>" . $row['staff_name'] . "</td>
                                    <td>" . $row['role'] . "</td>
                                    <td>" . $row['phone'] . "</td>
                                    <td>" . $row['shift_time'] . "</td>
                                    <td>" . $row['assigned_building_id'] . "</td>
                                    <td>" . $row['created_at'] . "</td>
                                    <td>" . $row['updated_at'] . "</td>
                                    <td>
                                        <a href='staff_details_update.php?update_id={$staff_id}' class='edit-btn'>Edit</a>
                                        <a href='staff_details_delete.php?delete_id={$staff_id}' class='delete-btn' onclick=\"return confirm('Are you sure you want to delete this record?');\">Delete</a>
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
        
        <div class="building-container">
            <table class="table table-bordered border-dark">
                <thead>
                    <tr>
                        <th scope="col">Building ID</th>
                        <th scope="col">Building Name</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $building_query = "SELECT * FROM building";
                        $building_result = mysqli_query($conn, $building_query);

                        while($building_row = mysqli_fetch_assoc($building_result))
                        {
                            echo "<tr>
                                    <td>" . $building_row['building_id'] . "</td>
                                    <td>" . $building_row['building_name'] . "</td>
                                </tr>";
                        }
                    ?>
                </tbody>
            </table>
        </div>

        <div class="add-staff">

            <?php
                if (isset($_POST['submit'])) 
                {
                    $staff_name = $_POST['staff_name'];
                    $role = $_POST['role'];
                    $phone = $_POST['phone'];
                    $shift_time = $_POST['shift_time'];
                    $assigned_building_id = $_POST['assigned_building_id'];

                    $insert_query = "INSERT INTO staff (staff_name, role, phone, shift_time, assigned_building_id, created_at, updated_at) 
                                     VALUES ('$staff_name', '$role', '$phone', '$shift_time', '$assigned_building_id', NOW(), NOW())";

                    if (mysqli_query($conn, $insert_query)) 
                    {
                        echo "<script>alert('Staff details added successfully.'); window.location.href = 'staff_details.php';</script>";
                    } 
                    else 
                    {
                        echo "<script>alert('Error adding staff details: " . mysqli_error($conn) . "');</script>";
                    }
                }
            ?>

            <h2>Add Staff Details</h2>

            <form method="post">
                <input type="text" name="staff_name" placeholder="Staff Name" required autocomplete="off">

                <select name="role" required>
                    <option value="">Select Role</option>
                    <option value="Cleaner">Cleaner</option>
                    <option value="Security">Security</option>
                    <option value="Electrician">Electrician</option>
                    <option value="Plumber">Plumber</option>
                    <option value="Gardener">Gardener</option>
                    <option value="Others">Others</option>
                </select>

                <input type="text" name="phone" placeholder="Phone" required autocomplete="off">

                <select name="shift_time" required>
                    <option value="">Select Shift Time</option>
                    <option value="Morning">Morning</option>
                    <option value="Afternoon">Afternoon</option>
                    <option value="Night">Night</option>
                    <option value="6 AM to 7 AM">6 AM to 7 AM</option>
                    <option value="7 AM to 8 AM">7 AM to 8 AM</option>
                    <option value="8 AM to 9 AM">8 AM to 9 AM</option>
                    <option value="9 AM to 10 AM">9 AM to 10 AM</option>
                    <option value="10 AM to 11 AM">10 AM to 11 AM</option>
                    <option value="11 AM to 12 PM">11 AM to 12 PM</option>
                    <option value="12 PM to 1 PM">12 PM to 1 PM</option>
                    <option value="1 PM to 2 PM">1 PM to 2 PM</option>
                    <option value="2 PM to 3 PM">2 PM to 3 PM</option>
                    <option value="3 PM to 4 PM">3 PM to 4 PM</option>
                    <option value="4 PM to 5 PM">4 PM to 5 PM</option>
                    <option value="5 PM to 6 PM">5 PM to 6 PM</option>
                    <option value="6 PM to 7 PM">6 PM to 7 PM</option>
                    <option value="7 PM to 8 PM">7 PM to 8 PM</option>
                </select>

                <input type="text" name="assigned_building_id" placeholder="Assigned Building ID" required autocomplete="off">

                <button type="submit" name="submit">Add Staff</button>
            </form>
        </div>
        </div>
    </div>
</body>
</html>