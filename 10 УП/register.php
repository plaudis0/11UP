<form action="" method="POST">
    <input name="login">
    <input name="password" type="password">
    <!-- <input name="role" type="hidden" value="2"> -->
     <!-- <select name="role">
        <option value="2">ученик</option>
        <option value="3">учитель</option>
     </select> -->
    <input type="submit">
</form>

<?php

// $query = "UPDATE users SET login='user', password='123' WHERE id=1";

// var_dump($_POST);

// $set = '';
// $arr = '';

// foreach ($_POST as $key=>$elem){
//     $arr[] = "$key='$elem'";
// }

// $set = implode(', ');
// var_dump($set);

// $query = "UPDATE users SET $set WHERE id=1";


$allowed = ['login', 'password'];

$set = [];

foreach ($_POST as $key => $elem) {
    if (in_array($key, $allowed, true)) {   
        $elem = mysqli_real_escape_string($link, $elem);
        $set[] = "$key='$elem'";
    }
    
}

if (!$set) {
    die('нет полей для обновления');
}

$set = implode(', ', $set);

$query = "UPDATE users SET $set WHERE id=1";
mysqli_query($link, $query);







// $login = mysqli_real_escape_string($link, $_POST['login'] ?? '');
// $password = mysqli_real_escape_string($link, $_POST['password'] ?? '');

// $role = $_POST['role'] ?? '';

// $query = "INSERT INTO users SET
//     login='$login',
//     password='$password',
//     role='2'";

// mysqli_query($link, $query);

// $login = mysqli_real_escape_string($link, $_POST['login'] ?? '');
// $password = mysqli_real_escape_string($link, $_POST['password'] ?? '');
// $role = $_POST['role'] ?? '';

// if ($role !== 1){
//     $query = "INSERT INTO users SET
//     login='$login',
//     password='$password',
//     role=$role";

//     mysqli_query($link, $query);
//     }
//     else{
//         // попытка взлома
//     }

// if (in_array($role, $list)){
//     $query = "INSERT INTO users SET
//     login='$login',
//     password='$password',
//     role=$role";
// }
// else{
//         // попытка взлома
// }

// $query = "INSERT INTO users SET 
//     login='$login',
//     password='$password',
//     role=$role";

// mysqli_query($link, $query);
?>