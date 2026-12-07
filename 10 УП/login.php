<form action="" method="POST">
<input name="login">
<input name="password" type="password">
<input type="submit">
</form>


<?php
$login = mysqli_real_escape_string($link, $_POST['login']);
$password = mysqli_real_escape_string($link, $_POST['password']);

$query = "SELECT * FROM users WHERE login='$login'
AND password='$password'";
$res = mysqli_query($link, $query);
$user = mysqli_fetch_assoc($res);

if (!empty($user)) {
echo "Вы успешно вошли!";
} else {
echo "Неверный пароль";
}



// zadanie 5
$login = mysqli_real_escape_string($link, $_GET['login']);

$query = "SELECT * FROM users WHERE login='$login'";
$res = mysqli_query($link, $query);
$row = mysqli_fetch_assoc($res);

var_dump($row);


?>

<a href="?id=2">ссылка</a>
<?php
// 6 zadanie
    // $id = $_GET['id'];
    // $id = mysqli_real_escape_string($link, $_GET['id']); // не работает
    $id = (int) $_GET['id'];
    $query = "SELECT name, cost FROM prods WHERE id=$id";
    $res = mysqli_query($link, $query);
    $row = mysqli_fetch_assoc($res);


// 7 zadanie
$from = (int)($_GET['from'] ?? 0);
$query = "SELECT * FROM products LIMIT $from";
$res = mysqli_query($link, $query);

for ($data = []; $row = mysqli_fetch_assoc($res); $data[] = $row);
var_dump($data);
?>