<?php
$host='localhost';
$db='money_tracker';
$port=3036;
$sharset='utf8mb4';
$user = 'espace_app';
$password = 'MonPass123!';
try {
   $connexion=new PDO("mysql:host=$host;dbname=$dbname;port=$port;charset=$charset",$user,$password,
   [
    PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,
    PDO ::ATTR_DEFAULT_FETCH_MODE =>PDO :: FETCH_ASSOC
   ]
   )
} catch (PDOException $m){
       die('erreure de connexion', $m.getMessage())
}
