<?php
session_start();

$link = mysqli_connect('localhost', 'root', '', 'mydb');

if (!isset($_SESSION['auth'])) {
    header('Location: login.php');
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];   
} else {
    $id = $_SESSION['auth_id']; 
}



$query = "select * from login where id='$id'"; 
$res = mysqli_query($link, $query);
$user = mysqli_fetch_assoc($res);

$birth = new DateTime($user['birthday']);
$today = new DateTime('now');
$age = $birth->diff($today)->y;

echo 'Логин: ' . $user['login'] . '<br>';
echo 'Имя: ' . $user['name'] . '<br>';
echo 'Отчество: ' . $user['patronymic'] . '<br>';
echo 'Фамилия: ' . $user['surname'] . '<br>';
echo 'Возраст: ' . $age . '<br>';
?>
<a href="users.php">Все пользователи</a>
