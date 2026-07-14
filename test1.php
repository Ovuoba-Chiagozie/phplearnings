<?php
$servername = 'localhost';
$username = 'root';
$password = '';
$dbname = 'mystore';

try {
    $connect = new PDO("mysql:host={$servername};dbname={$dbname}", $username, $password);
    $connect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $connect->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    echo "connected to {$dbname}";
} catch (\PDOException $th) {
    echo "Connection failed {$th->getMessage()}";
    die();
}

/* try {
    $sql = "create database pdoExecerise";
    $connect->exec($sql);
    echo 'db created successfully';
} catch (\Throwable $th) {
    var_dump("database error: {$th->getMessage()}");
} */

try {
/*     $sql = "INSERT INTO users (full_name,email,phone)
VALUES(?,?,?)";

$stmt = $connect->prepare($sql);
$stmt->execute(['john','okmate1','09066529685']);
$stmt->execute(['john','okmate2','09066529685']);
$stmt->execute(['john','okmate3','09066529685']);
$stmt->execute(['john','okmate4','09066529685']); */

  /*   $result = $connect->exec($sql);
    if ($result === 1) echo "inserted successfully. last id {$connect->lastInsertId()}, {$result} ";
    var_dump($result); */
   /*  echo 'db created successfully'; */

   $sql = 'select * from users limit 10';
   $result = $connect->query($sql);
  /*   echo "<pre>";
    var_dump($result->fetchAll());
    echo "</pre>"; */
   if($result->rowCount() > 0) {
     echo "<table border='1' cellpadding='12' cellspacing='0' width='80%''><tr>";
          $rows = $result->fetchAll();
          foreach($rows[0] as $key => $value ) {
            echo "<th>{$key}</th>";
          }
     echo "</tr>";
     foreach ($rows as $row) {
        echo "<tr>";
       foreach ($row as $columns) {
        echo "<td>{$columns}</td>";
       }
       echo "</tr>";
     }
     echo "</table>";
   /*  while ($rows = $result->fetch()) {
    echo "<pre>";
    var_dump($rows);
    echo "</pre>";
    } */

   }
} catch (\Throwable $th) {
    var_dump("database error: {$th->getMessage()}");
}

$connect = null;
$stmt = null;
