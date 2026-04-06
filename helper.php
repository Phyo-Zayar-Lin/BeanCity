<?php

function get_user_info($con, $userID){
    $userID = mysqli_real_escape_string($con, $userID);

    $query = "SELECT * FROM users WHERE userID = '$userID' LIMIT 1";
    $result = mysqli_query($con, $query);

    if(!$result){
        die("Query Failed: " . mysqli_error($con));
    }

    if(mysqli_num_rows($result) > 0){
        return mysqli_fetch_assoc($result);
    } else {
        return array();
    }
}
?>