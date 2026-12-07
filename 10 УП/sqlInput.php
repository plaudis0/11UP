<?php
$field = $_POST['fields'];

if ($field == 'id' || $field == 'login' || $field == 'email') {
    $query = "SELECT $field FROM users";
} else {
    die('Недопустимое поле');
}

$res = mysqli_query($link, $query);

for ($data = []; $row = mysqli_fetch_assoc($res); $data[] = $row);
var_dump($data);

?>