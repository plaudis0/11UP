<?php
define('MODE', 'prod');
$query = "SELECT * FROM users";
$res = mysqli_query($link, $query);

if (!$res and MODE === 'dev'){
    die(mysqli_error($link));
}

function query($link, $query){
    $res = mysqli_query($link, $query);
    if (!$res and MODE === 'dev'){
        die(mysqli_error($link));
    }
}

$query($link, "SELECT * FROM users");
?>