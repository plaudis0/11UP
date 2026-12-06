<?php

$id = $_SESSION['id'];
$link = mysqli_connect('localhost', 'root', '', 'mydb'); 
$query = "select * from login where id='$id'";
$res = mysqli_query($link, $query);
$user = mysqli_fetch_assoc($res);
$hash = $user['password'];

if (password_verify($_POST['password'], $hash)){
    $_SESSION['auth'] = true;
    $_SESSION['id'] = $user['id'];
}
?>

<form action="" method="POST">
    <input name="name" value="<?=  $user['name'] ?>">
    <input name="surname" value="<<?= $user['surname'] ?>">
    <input type="submit" name="submit">
</form>


<?php
if (!empty($_POST['submit'])){
    $name = $_POST['name'];
    $surname = $_POST['surname'];

    $query = "update login set name='name', surname='surname' where id=$id";
}