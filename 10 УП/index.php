<?php
$query = "SELECT * FROM users";
$res = mysqli_query($link, $query) or die(mysqli_error($link));

$query = "SELECT * FROM users --комментарий";
$res = mysqli_query($link, $query) or die(mysqli_error($link));

$query = "SELECT * FROM users /*
комментарий 
*/";
$res = mysqli_query($link, $query) or die(mysqli_error($link));


$query = "SELECT * FROM users WHERE login='D'Artagnan'";
$res = mysqli_query($link, $query) or die(mysqli_error($link)); // выведет ошибку


$login = "D\'Artagnan'";
$query = "SELECT * FROM users WHERE login='$login'";
$res = mysqli_query($link, $query) or die(mysqli_error($link));


$login = $_POST['login'];
$query = "SELECT * FROM users WHERE login='$login'";
$res = mysqli_query($link, $query) or die(mysqli_error($link));


$link = mysqli_real_escape_string($link, $_POST['login']);
$query = "SELECT * FROM users WHERE login='$login'";
$res = mysqli_query($link, $query) or die(mysqli_error($link));


// zadanie 3
?>

<form action="" method="POST">
    <input name="title">
    <textarea name="text"></textarea>
    <input type="submit">
</form>

<?php
$host = 'localhost';
$user = 'root';
$password = '';
$name = 'mydbDamir';

$link = mysqli_connect($host,$user,$password,$name);
error_reporting(0);
ini_set('display_errors', 'off');
$query = "select * from users";
$res = mysqli_query($link, $query) or die(mysqli_error($link));
?>