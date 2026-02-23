<?php
include '../config/db_connect.php';  // database connection file

session_start(); // start session for login tracking

if ($_SERVER["REQUEST_METHOD"] == "POST") 
{
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $role = trim($_POST['role']);

    // Query to check if user exists with given credentials
    $query = "SELECT * FROM login_details WHERE username = '$username' AND password = '$password' AND role = '$role' LIMIT 1";

    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) 
    {
        // Login successful
        $_SESSION['username'] = $username;
        $_SESSION['role'] = $role;

        // ✅ If user is Resident or Supervisor, fetch resident_id and building_id
        if ($role == 'Resident' || $role == 'Supervisor' || $role == 'resident' || $role == 'supervisor')
        {
            // Fetch resident_id for the logged-in user
            $res_query = "SELECT resident_id FROM resident WHERE username = '$username' AND password = '$password' LIMIT 1";
            $res_result = mysqli_query($conn, $res_query);

            if ($res_result && mysqli_num_rows($res_result) > 0) 
            {
                $res_row = mysqli_fetch_assoc($res_result);
                $res_id = $res_row['resident_id'];
                $_SESSION['resident_id'] = $res_id;

                // ✅ Fetch building_id based on resident_id
                $search_query = "SELECT building_id FROM flat WHERE resident_id = $res_id LIMIT 1";
                $search_result = mysqli_query($conn, $search_query);

                if ($search_result && mysqli_num_rows($search_result) > 0) 
                {
                    $search_row = mysqli_fetch_assoc($search_result);
                    $_SESSION['building_id'] = $search_row['building_id'];
                }
            }
        }

        // ✅ Redirect based on role
        if ($role == 'Admin' || $role == 'admin') 
        {
            header("Location: ../admin/admin_dashboard.php");
        } 
        elseif ($role == 'Supervisor' || $role == 'supervisor') 
        {
            header("Location: ../supervisor/supervisor_dashboard.php");
        } 
        elseif ($role == 'Resident' || $role == 'resident') 
        {
            header("Location: ../resident/resident_dashboard.php");
        }
        exit();
    } 
    else 
    {
        echo "<script>alert('Invalid username, password, or role.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
  <link rel="stylesheet" href="styles/style_2.css">
</head>
<body>
  <div class="login-box">
    <h2>Login</h2>
    <form method="POST">
      <input type="text" name="username" placeholder="Username" required autocomplete="off">
      <input type="password" name="password" placeholder="Password" required autocomplete="off">

      <select name="role" required autocomplete="off">
        <option value="">Select Role</option>
        <option value="Admin">Admin</option>
        <option value="Supervisor">Supervisor</option>
        <option value="Resident">Resident</option>
      </select>

      <button type="submit" name="submit">Login</button>

      <p>Don't have an account? <a href="register.php">Register here</a></p>
    </form>
  </div>
</body>
</html>
