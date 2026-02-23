<?php
include('../config/db_connect.php');
session_start();

$login_resident_id = $_SESSION['resident_id'] ?? null;

if ($login_resident_id) {
    // Fetch flat_id and building_id for the logged-in resident
    $flat_query = "SELECT flat_id, building_id FROM flat WHERE resident_id = $login_resident_id LIMIT 1";
    $flat_result = mysqli_query($conn, $flat_query);

    if ($flat_result && mysqli_num_rows($flat_result) > 0) {
        $flat_row = mysqli_fetch_assoc($flat_result);
        $login_flat_id = $flat_row['flat_id'];
        $login_building_id = $flat_row['building_id'];

        $_SESSION['flat_id'] = $login_flat_id;
        $_SESSION['building_id'] = $login_building_id;
    } else {
        echo "<script>
            alert('No flat assigned to this resident. Please contact admin.');
            window.location.href = '../login/login.php';
        </script>";
        exit();
    }
} else {
    echo "<script>
        alert('Session expired! Please log in again.');
        window.location.href = '../login/login.php';
    </script>";
    exit();
}

// // Debug output (you can remove these echo lines if not needed)
// echo "resident id : " . htmlspecialchars($login_resident_id) . "<br>";
// echo "flat id :  " . htmlspecialchars($login_flat_id) . "<br>";
// echo "building id : " . htmlspecialchars($login_building_id) . "<br>";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Visitors</title>
  <link rel="stylesheet" href="styles/styles_1.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>

  </style>
  
</head>

<body style="background-color: black;">
    <header>
        <h1>Visitors Information</h1>
    </header>

    <div class="main-flex">
        <div class="top-container">
            <h2>Pending Visitors</h2>

            <table class="table table-bordered border-dark">
                <thead>
                    <tr>
                        <th scope="col">Visitor Name</th>
                        <th scope="col">Contact</th>
                        <th scope="col">Approval Status</th>
                        <th scope="col">Check In</th>
                        <th scope="col">Check Out</th>
                        <th scope="col">Created At</th>
                        <th scope="col">Update</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        // Ensure flat id is an integer to prevent SQL issues
                        $login_flat_id = intval($login_flat_id);

                        // Corrected query with proper quotes around 'Pending'
                        $query = "SELECT visitor_id,visitor_name, contact, approval_status, check_in, check_out, created_at
                                  FROM visitor
                                  WHERE flat_id = $login_flat_id";

                        $result = mysqli_query($conn, $query);

                        if ($result && mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                // Use null coalescing and escape output
                                $visitor_name    = htmlspecialchars($row['visitor_name'] ?? '');
                                $contact         = htmlspecialchars($row['contact'] ?? '');
                                $approval_status = htmlspecialchars($row['approval_status'] ?? '');
                                $check_in        = htmlspecialchars($row['check_in'] ?? '');
                                $check_out       = htmlspecialchars($row['check_out'] ?? '');
                                $created_at      = htmlspecialchars($row['created_at'] ?? '');

                                $visitor_id = htmlspecialchars($row['visitor_id'] ?? '');

                                echo "<tr>
                                        <td>{$visitor_name}</td>
                                        <td>{$contact}</td>
                                        <td>{$approval_status}</td>
                                        <td>{$check_in}</td>
                                        <td>{$check_out}</td>
                                        <td>{$created_at}</td>
                                        <td>
                                            <a href='visitor_update.php?update_id={$visitor_id}' class='edit-btn' onclick=\"return confirm('Are you sure you want to edit this record?');\">Edit</a>
                                        </td>
                                      </tr>";
                            }
                        }
                        else {
                            echo "<tr><td colspan='7' class='text-center'>No visitors found.</td></tr>";
                        }
                    ?>
                </tbody>
            </table>

        </div>

        <div class="bottom-container">
            <h2>Vendors</h2>

            <table class="table table-bordered border-dark">
                <thead>
                    <tr>
                        <th scope="col">Vendor Name</th>
                        <th scope="col">Phone</th>
                        <th scope="col">Role</th>
                        <th scope="col">Check In</th>
                        <th scope="col">Check Out</th>
                        <th scope="col">Created At</th>
                        <th scope="col">Code</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        // reuse integer flat id
                        $login_flat_id = intval($login_flat_id);

                        // Correct vendor query (fixed missing quote and semicolon)
                        $vendor_query = "SELECT vendor_name, phone, role, check_in, check_out, created_at , code
                                         FROM vendor
                                         WHERE flat_id = $login_flat_id";

                        $vendor_result = mysqli_query($conn, $vendor_query);

                        if ($vendor_result && mysqli_num_rows($vendor_result) > 0) {
                            while ($vrow = mysqli_fetch_assoc($vendor_result)) {
                                // Use null coalescing and escape output; use vendor-specific variable names
                                $vendor_name = htmlspecialchars($vrow['vendor_name'] ?? '');
                                $phone       = htmlspecialchars($vrow['phone'] ?? '');
                                $role        = htmlspecialchars($vrow['role'] ?? '');
                                $v_check_in  = htmlspecialchars($vrow['check_in'] ?? '');
                                $v_check_out = htmlspecialchars($vrow['check_out'] ?? '');
                                $v_created   = htmlspecialchars($vrow['created_at'] ?? '');
                                $v_code   = htmlspecialchars($vrow['code'] ?? '');


                                echo "<tr>
                                        <td>{$vendor_name}</td>
                                        <td>{$phone}</td>
                                        <td>{$role}</td>
                                        <td>{$v_check_in}</td>
                                        <td>{$v_check_out}</td>
                                        <td>{$v_created}</td>
                                        <td>{$v_code}</td>
                                      </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='7' class='text-center'>No vendors found.</td></tr>";
                        }
                    ?>
                </tbody>
            </table>
        </div>

    </div>

    <a href="resident_dashboard.php">Back To Dashboard</a>
    <a href="logout.php">Logout</a>
</body>
</html>
