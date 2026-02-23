<?php
include('../config/db_connect.php');
session_start();

// Get supervisor's resident_id from session
$supervisor_id = $_SESSION['resident_id'] ?? null;
$supervisor_building_id = $_SESSION['building_id'] ?? null;

if (!$supervisor_id || !$supervisor_building_id) {
    echo "<script>
            alert('No building assigned to this supervisor. Please contact admin.');
            window.location.href = '../login/login.php';
          </script>";
    exit();
}

// Get the staff record to update
$id = $_GET['update_id'];
$search_query = "SELECT * FROM staff WHERE staff_id = '$id'";
$search_result = mysqli_query($conn, $search_query);
$row = mysqli_fetch_assoc($search_result);

$staff_name = $row['staff_name'];
$role = $row['role'];
$phone = $row['phone'];
$shift_time = $row['shift_time'];
$assigned_building_id = $row['assigned_building_id'];

if(isset($_POST['update'])) {
    $staff_name = $_POST['staff_name'];
    $role = $_POST['role'];
    $phone = $_POST['phone'];
    $shift_time = $_POST['shift_time'];
    $assigned_building_id = $_POST['assigned_building_id'];

    $update_query = "UPDATE staff 
                     SET staff_name='$staff_name', role='$role', phone='$phone', shift_time='$shift_time', assigned_building_id='$assigned_building_id', updated_at=NOW()
                     WHERE staff_id='$id'";

    if(mysqli_query($conn, $update_query)) {
        echo "<script>
                alert('Staff details updated successfully!');
                window.location='staff_details.php';
              </script>";
    } else {
        echo "<script>
                alert('Update failed!');
                window.location='staff_details.php';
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
    <title>Update Staff Details</title>
    <link rel="stylesheet" href="styles/update.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color: black;">
    <header>
        <h1>Update Staff Details</h1>
    </header>

    <div class="mina-flex">

        <!-- Left side: current staff info -->
        <div class="container-box info-box">
            <h2>Staff Details</h2>
            <p><strong>Staff ID:</strong> <?php echo $id; ?></p>
            <p><strong>Name:</strong> <?php echo $staff_name; ?></p>
            <p><strong>Role:</strong> <?php echo $role; ?></p>
            <p><strong>Phone:</strong> <?php echo $phone; ?></p>
            <p><strong>Shift Time:</strong> <?php echo $shift_time; ?></p>
            <p><strong>Assigned Building:</strong> <?php echo $assigned_building_id; ?></p>
        </div>

        <!-- Right side: update form -->
        <div class="container-box">
            <h2>Update Form</h2>
            <form method="POST">
                <input type="text" name="staff_name" placeholder="Staff Name" value="<?php echo $staff_name; ?>" required autocomplete="off">

                <select name="role" required>
                    <option value="">Select Role</option>
                    <option value="Cleaner" <?php if($role=="Cleaner") echo "selected"; ?>>Cleaner</option>
                    <option value="Security" <?php if($role=="Security") echo "selected"; ?>>Security</option>
                    <option value="Electrician" <?php if($role=="Electrician") echo "selected"; ?>>Electrician</option>
                    <option value="Plumber" <?php if($role=="Plumber") echo "selected"; ?>>Plumber</option>
                    <option value="Gardener" <?php if($role=="Gardener") echo "selected"; ?>>Gardener</option>
                    <option value="Others" <?php if($role=="Others") echo "selected"; ?>>Others</option>
                </select>

                <input type="text" name="phone" placeholder="Phone" value="<?php echo $phone; ?>" required autocomplete="off">

                <select name="shift_time" required>
                    <option value="">Select Shift Time</option>
                    <option value="Morning" <?php if($shift_time=="Morning") echo "selected"; ?>>Morning</option>
                    <option value="Afternoon" <?php if($shift_time=="Afternoon") echo "selected"; ?>>Afternoon</option>
                    <option value="Night" <?php if($shift_time=="Night") echo "selected"; ?>>Night</option>
                    <option value="6 AM to 7 AM" <?php if($shift_time=="6 AM to 7 AM") echo "selected"; ?>>6 AM to 7 AM</option>
                    <option value="7 AM to 8 AM" <?php if($shift_time=="7 AM to 8 AM") echo "selected"; ?>>7 AM to 8 AM</option>
                    <option value="8 AM to 9 AM" <?php if($shift_time=="8 AM to 9 AM") echo "selected"; ?>>8 AM to 9 AM</option>
                    <option value="9 AM to 10 AM" <?php if($shift_time=="9 AM to 10 AM") echo "selected"; ?>>9 AM to 10 AM</option>
                    <option value="10 AM to 11 AM" <?php if($shift_time=="10 AM to 11 AM") echo "selected"; ?>>10 AM to 11 AM</option>
                    <option value="11 AM to 12 PM" <?php if($shift_time=="11 AM to 12 PM") echo "selected"; ?>>11 AM to 12 PM</option>
                    <option value="12 PM to 1 PM" <?php if($shift_time=="12 PM to 1 PM") echo "selected"; ?>>12 PM to 1 PM</option>
                    <option value="1 PM to 2 PM" <?php if($shift_time=="1 PM to 2 PM") echo "selected"; ?>>1 PM to 2 PM</option>
                    <option value="2 PM to 3 PM" <?php if($shift_time=="2 PM to 3 PM") echo "selected"; ?>>2 PM to 3 PM</option>
                    <option value="3 PM to 4 PM" <?php if($shift_time=="3 PM to 4 PM") echo "selected"; ?>>3 PM to 4 PM</option>
                    <option value="4 PM to 5 PM" <?php if($shift_time=="4 PM to 5 PM") echo "selected"; ?>>4 PM to 5 PM</option>
                    <option value="5 PM to 6 PM" <?php if($shift_time=="5 PM to 6 PM") echo "selected"; ?>>5 PM to 6 PM</option>
                    <option value="6 PM to 7 PM" <?php if($shift_time=="6 PM to 7 PM") echo "selected"; ?>>6 PM to 7 PM</option>
                    <option value="7 PM to 8 PM" <?php if($shift_time=="7 PM to 8 PM") echo "selected"; ?>>7 PM to 8 PM</option>
                </select>

                <input type="text" name="assigned_building_id" placeholder="Assigned Building ID" value="<?php echo $assigned_building_id; ?>" required autocomplete="off">

                <button type="submit" name="update">Update Staff</button>
            </form>
        </div>

</div>
</body>
</html>
