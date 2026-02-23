<?php
    include ('../config/db_connect.php');

    session_start();

    // echo "resident id: " . $_SESSION['resident_id'];

    $login_resident_id = $_SESSION['resident_id'];

    if($login_resident_id)
    {
        $search_query = "SELECT flat_id  FROM flat WHERE resident_id = $login_resident_id LIMIT 1";
        $search_query1 = "SELECT building_id FROM flat WHERE resident_id = $login_resident_id LIMIT 1";

        $search_result = mysqli_query($conn, $search_query);
        $search_result1 = mysqli_query($conn , $search_query1);

        if(($search_result && mysqli_num_rows($search_result) >0) && ($search_result1 && mysqli_num_rows($search_result1) > 0))
        {
            $search_row = mysqli_fetch_assoc($search_result);
            $search_row1 = mysqli_fetch_assoc($search_result1);

            $flat_id = $search_row['flat_id'];
            $building_id = $search_row1['building_id'];

            $_SESSION['flat_id'] = $flat_id;
            $_SESSION['building_id'] = $building_id;

            $login_flat_id = $flat_id;
            $login_building_id = $building_id;
        }
        else
        {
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

    // echo "flat id: " . $_SESSION['flat_id'];
    // echo "Building id" . $_SESSION['building_id'];

    echo "Flat ID".$login_flat_id;

    echo "Building ID".$login_building_id;

    echo "Resident ID : " .$login_resident_id;
?>



