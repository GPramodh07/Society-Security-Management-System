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
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Maintenance Information</title>
  <link rel="stylesheet" href="styles/styles_2.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color: black;">

  <header>
      <h1>Maintenance Information</h1>
  </header>

  <div class="mina-flex">
      <!-- LEFT: Pending Dues -->
      <div class="due-container box-style">
          <h2>Pending Dues</h2>
          <table class="table table-bordered border-dark">
              <thead>
                  <tr>
                      <th>Maintenance ID</th>
                      <th>Amount</th>
                      <th>Due Date</th>
                      <th>Payment Status</th>
                      <th>Payment Mode</th>
                      <th>Created At</th>
                      <th>Updated At</th>
                  </tr>
              </thead>
              <tbody>
                  <?php
                  $query = "SELECT * FROM maintenance WHERE flat_id = $login_flat_id AND payment_status = 'Due'";
                  $result = mysqli_query($conn, $query);

                  if ($result && mysqli_num_rows($result) > 0) {
                      while ($row = mysqli_fetch_assoc($result)) {
                          echo "<tr>
                              <td>{$row['maintenance_id']}</td>
                              <td>{$row['amount']}</td>
                              <td>{$row['due_date']}</td>
                              <td>{$row['payment_status']}</td>
                              <td>{$row['payment_mode']}</td>
                              <td>{$row['created_at']}</td>
                              <td>{$row['updated_at']}</td>
                          </tr>";
                      }
                  } else {
                      echo "<tr><td colspan='7'>No pending dues.</td></tr>";
                  }
                  ?>
              </tbody>
          </table>
      </div>

      <!-- RIGHT: Paid History -->
      <div class="paid-container box-style">
          <h2>Paid History</h2>
          <table class="table table-bordered border-dark">
              <thead>
                  <tr>
                      <th>Maintenance ID</th>
                      <th>Amount</th>
                      <th>Due Date</th>
                      <th>Payment Status</th>
                  </tr>
              </thead>
              <tbody>
                  <?php
                  $query = "SELECT * FROM maintenance WHERE flat_id = $login_flat_id AND payment_status = 'Paid'";
                  $result = mysqli_query($conn, $query);

                  if ($result && mysqli_num_rows($result) > 0) {
                      while ($row = mysqli_fetch_assoc($result)) {
                          echo "<tr>
                              <td>{$row['maintenance_id']}</td>
                              <td>{$row['amount']}</td>
                              <td>{$row['due_date']}</td>
                              <td>{$row['payment_status']}</td>
                          </tr>";
                      }
                  } else {
                      echo "<tr><td colspan='4'>No paid history yet.</td></tr>";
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
