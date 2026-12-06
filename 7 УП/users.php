<?php
session_start();

$link = mysqli_connect('localhost', 'root', '', 'mydb');

if (!isset($_SESSION['auth'])) {
    header('Location: login.php');
}
?>

<h2><b>Пользователи</b></h2>

<?php
$query = "SELECT * FROM login";
$res = mysqli_query($link, $query);

while ($user = mysqli_fetch_assoc($res)) {
    echo $user['name'] . ' ' . $user['surname'] . ' — ';
    echo '<a href="profile.php?id=' . $user['id'] . '">профиль</a>';
    echo '<br>';
}
?>
