<?php
// $user_id = $_SESSION['id'];
// $query = "SELECT * FROM notes WHERE user_id=$user_id";

// for ($data = []; $row = mysqli_fetch_assoc($res); $data[] = $row);

// foreach ($data as $key => $note){
//     echo '<a href="note.php?id=' . $note['id'].'">' . $key . '</a>';
// }
// $note_id = $_GET['id'];
// $query = "SELECT * FROM notes WHERE id=$note_id";


// $id = $_GET['id'];
// $user_id = $_SESSION['id'];
// $query = "SELECT * FROM notes WHERE id=$id and user_id=$user_id";
// $note = mysqli_fetch_assoc($res);
// if ($note) {
//     // показываем
// }
// else {
//     // попытка ображения к чужой или несуществующей записи
// }


// ИСПРАВЛЕННЫЙ ВАРИАНТ
// session_start();

// $id = (int)($_GET['id'] ?? 0);
// $user_id = (int)($_SESSION['id'] ?? 0);

// $query = "SELECT * FROM notes WHERE id=$id AND user_id=$user_id";
// $res = mysqli_query($link, $query);

// $note = mysqli_fetch_assoc($res);

// if ($note) {
//     var_dump($note);
// } else {
//     echo "Такой записи не существует!";
// }


$id = $_GET['id'];
$query = "SELECT * FROM notes WHERE id=$id";

$note = mysqli_fetch_assoc($res);

if ($note){
    $user_id = $_SESSION['id'];
    
    if ($note['user_id'] === $user_id){
        var_dump($note);
    } else {
        echo "Запись с таким айди вам не принадлежит";
    }
    }
    else {
        echo "Такой записи с таким айди нет";
    }

// ОТВЕТ: Разные сообщения для "нет записи" и "чужая запись" позволяют злоумышленнику перебором id выяснить, какие записи существуют. Нужно отвечать одинаково - запись не найдена
?>