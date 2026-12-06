<?php

$host = 'localhost';
$db = 'mydb';
$user = 'root';
$pass = '';

$dsn = "mysql:host=$host; dbname=$db; charset=utf8";
$opt = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

$pdo = new PDO($dsn, $user, $pass, $opt);

try {
    $pdo = new PDO($dsn, $user, $pass, $opt);
    echo 'DB is connected'; 
} catch(PDOException $exp) {
    echo "Connect failed: ".$exp->getMessage();
}

$res = $pdo->query('SELECT * FROM users');

// $row = $res->fetch();
// var_dump($row);

// $row = $res->fetch();
// var_dump($row);

// $row = $res->fetch();
// var_dump($row);

while ($row = $res->fetch()){
    // var_dump($row);
    echo '<p>' . $row['name'] . ': '. $row['age']. ', ЗПШКА: '. $row['salary'] . '</p>';
}

// $id = 1;
// $sql = "SELECT * FROM users WHERE id=$id";
// $res = $pdo->query($sql);

$min = 1;
$max = 5;

$sql = "SELECT * FROM users WHERE id>? and id<?";
$res = $pdo->prepare($sql);

$res->execute([$min, $max]);

// while ($row = $res->fetch()){
//     var_dump($row);
// }


// 6 zadanie
$age = 30;
$salary = 1000;

$sql = "SELECT * FROM users WHERE age=? and salary=?";
$res = $pdo->prepare($sql);

$res->execute([$age, $salary]);

// while ($row = $res->fetch()){
//     var_dump($row);
// }


$name = 'Dima';
$age = 22;

$sql = "SELECT * FROM users WHERE name=? or age=?";
$res = $pdo->prepare($sql);
$res->bindValue(1, $name, PDO::PARAM_STR);
$res->bindValue(2, $age, PDO::PARAM_INT);
$res->execute();

while ($row = $res->fetch()){
    var_dump($row);
}

// 8 zadanie 
$name1 = "Polina";
$name2 = "Ivan";

$sql = "SELECT * FROM users WHERE name=? or name=?";
$res = $pdo->prepare($sql);
$res->bindValue(1, $name1, PDO::PARAM_STR);
$res->bindValue(2, $name2, PDO::PARAM_STR);
$res->execute();

// while ($row = $res->fetch()){
//     var_dump($row);
// }


// 9 zadanie 
$age1 = 21;
$age2 = 22;

$sql = "SELECT * FROM users WHERE age=? or age=?";
$res = $pdo->prepare($sql);
$res->bindValue(1, $age1, PDO::PARAM_INT);
$res->bindValue(2, $age2, PDO::PARAM_INT);
$res->execute();

// while ($row = $res->fetch()){
//     var_dump($row);
// }



$name = "Dima";
$age = 25;
$sql = "SELECT * FROM users WHERE name=:name or age=:age";
$res = $pdo->prepare($sql);
$res->bindValue('name', $name, PDO::PARAM_STR);
$res->bindValue('age', $age, PDO::PARAM_INT);
$res->execute();


// 10 zadanie
$name1 = "Polina";
$name2 = "Ivan";
$sql = "SELECT * FROM users WHERE name=:name1 or name=:name2";
$res = $pdo->prepare($sql);
$res->bindValue('name1', $name1, PDO::PARAM_STR);
$res->bindValue('name2', $name2, PDO::PARAM_STR);
$res->execute();


// while ($row = $res->fetch()){
//     var_dump($row);
// }


// 11 zadeanie
$age1 = 21;
$age2 = 22;
$sql = "SELECT * FROM users WHERE age=:age1 or age=:age2";
$res = $pdo->prepare($sql);
$res->bindValue('age1', $age1, PDO::PARAM_STR);
$res->bindValue('age2', $age2, PDO::PARAM_STR);
$res->execute();
// while ($row = $res->fetch()){
//     var_dump($row);
// }



$res = $pdo->prepare('SELECT name FROM users');
$res->execute();

// while ($col = $res->fetch()){
//     var_dump($col);
// }


$res = $pdo->prepare('SELECT name FROM users');
$res->execute();

// while ($col = $res->fetchColumn()){
//     var_dump($col);
// }


// 12 zadanie

$res = $pdo->prepare('SELECT age FROM users');
$res->execute();

// while ($col = $res->fetchColumn()){
//     var_dump($col);
// }



$res = $pdo->query("SELECT * FROM users");

$row = $res->fetchAll();
// var_dump($row);


$res = $pdo->query("SELECT * FROM users");

$row = $res->fetchAll(PDO::FETCH_COLUMN);
// var_dump($row);

$res = $pdo->query("SELECT id, name FROM users");
$row = $res->fetchAll(PDO::FETCH_KEY_PAIR);
// var_dump($row);


$res = $pdo->query("SELECT * FROM users");
$row = $res->fetchAll(PDO::FETCH_UNIQUE);
// var_dump($row);


// 13 zadanie
$res = $pdo->query("SELECT * FROM users");
$row = $res->fetchAll();
// var_dump($row);


// 14 zadanie
$res = $pdo->query("SELECT * FROM users");
$row = $res->fetchAll(PDO::FETCH_COLUMN);
// var_dump($row);


// 15 zadanie
$res = $pdo->query("SELECT id, name FROM users");
$row = $res->fetchAll(PDO::FETCH_KEY_PAIR);
// var_dump($row);




$salaries = [
    1 => 200,
    2 => 500,
    3 => 700,
];

$res = $pdo->prepare("UPDATE users SET salary=? WHERE id=?");
foreach ($salaries as $id => $salary){
    $res->execute([$salary, $id]);
}


$ages = [
    1 => 20,
    2 => 30,
    3 => 40,
];

$var = '%value%';
$name = "%Ivan%";

$res = $pdo->prepare("SELECT * FROM users WHERE name LIKE ?");
$res->execute([$name]);
$row = $res->fetchAll();
// var_dump($row);


// 17 zadanie
$salary = "%500%";
$res = $pdo->prepare("SELECT * FROM users WHERE salary LIKE ?");
$res->execute([$salary]);
$row = $res->fetchAll();
// var_dump($row);


// 18 zadanie
$salary = 900;
$age = 35;

$res = $pdo->prepare("SELECT * FROM users WHERE salary > ? AND age < ?");
$res->execute([$salary, $age]);
$rows = $res->fetchAll();
// var_dump($rows);



$start = 2;
$count = 4;

$res = $pdo->prepare("SELECT * FROM users LIMIT ?, ?");
$res->bindValue(1, $start, PDO::PARAM_INT);
$res->bindValue(2, $count, PDO::PARAM_INT);
$res -> execute();
$row = $res->fetchAll();
// var_dump($row);


// 19 zadanie
$res = $pdo->prepare("SELECT * FROM users WHERE id IN (?, ?)");
$res->execute([3, 4]);
$rows = $res->fetchAll();
var_dump($rows);







?>

