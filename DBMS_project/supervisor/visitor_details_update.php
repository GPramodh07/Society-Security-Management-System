<?php 
include ('../config/db_connect.php');

$id = $_GET['update_id'];

// Fetch visitor data
$search_query = "SELECT visitor_name, contact, flat_id, approval_status, check_in, check_out FROM visitor WHERE visitor_id = '$id'";
$search_result = mysqli_query($conn, $search_query);

$row = mysqli_fetch_assoc($search_result);

$visitor_name = $row['visitor_name'];
$contact = $row['contact'];
$flat_id = $row['flat_id'];
$approval_status = $row['approval_status'];
$check_in = $row['check_in'];
$check_out = $row['check_out'];

// Update form submission
if(isset($_POST['update']))
{
    $visitor_name = $_POST['visitor_name'];
    $contact = $_POST['contact'];
    $flat_id = $_POST['flat_id'];
    $approval_status = $_POST['approval_status'];
    $check_in = $_POST['check_in'];
    $check_out = $_POST['check_out'];

    // Update query without updated_at
    $query = "UPDATE visitor 
              SET visitor_name='$visitor_name', contact='$contact', flat_id='$flat_id', approval_status='$approval_status', check_in='$check_in', check_out='$check_out'
              WHERE visitor_id='$id'";

    $result = mysqli_query($conn, $query);

    if($result)
    {
        echo "<script>
                alert('Updated successfully.');
                window.location.href = 'visitors_details.php';
              </script>";
    }
    else
    {
        echo "<script>
                alert('Update failed.');
                window.location.href = 'visitors_details.php';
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
    <title>Update Visitor</title>
    <link rel="stylesheet" href="styles/update.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color: black;">
    <header>
        <h1>Update Visitor</h1>
    </header>

    <div class="main-flex">

        <!-- Left side: visitor info -->
        <div class="container-box info-box">
            <h2>Visitor Details</h2>
            <p><strong>ID:</strong> <?php echo $id; ?></p>
            <p><strong>Name:</strong> <?php echo $visitor_name; ?></p>
            <p><strong>Contact:</strong> <?php echo $contact; ?></p>
            <p><strong>Flat ID:</strong> <?php echo $flat_id; ?></p>
            <p><strong>Approval Status:</strong> <?php echo $approval_status; ?></p>
            <p><strong>Check-In:</strong> <?php echo $check_in; ?></p>
            <p><strong>Check-Out:</strong> <?php echo $check_out; ?></p>
        </div>

        <!-- Right side: update form -->
        <div class="container-box">
            <h2>Visitor Form</h2>
            <form method="POST">
                <input type="text" name="visitor_name" placeholder="Visitor Name" value="<?php echo $visitor_name; ?>" required>
                <input type="text" name="contact" placeholder="Contact" value="<?php echo $contact; ?>" required>
                <input type="number" name="flat_id" placeholder="Flat ID" value="<?php echo $flat_id; ?>" required>

                <select name="approval_status" required>
                    <option value="" disabled>Select Approval Status</option>
                    <option value="Pending" <?php if($approval_status=="Pending") echo "selected"; ?>>Pending</option>
                    <option value="Approved" <?php if($approval_status=="Approved") echo "selected"; ?>>Approved</option>
                    <option value="Denied" <?php if($approval_status=="Denied") echo "selected"; ?>>Denied</option>
                </select>

                <input type="datetime-local" name="check_in" value="<?php echo $check_in; ?>" required>
                <input type="datetime-local" name="check_out" value="<?php echo $check_out; ?>">

                <button type="submit" name="update">Update</button>
            </form>
        </div>

    </div>
</body>
</html>
