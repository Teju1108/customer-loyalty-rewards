<?php
require_once __DIR__.'/config.php';
$host='localhost';$dbname='loyalty_rewards';$dbuser='root';$dbpass='';
try{$pdo=new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4",$dbuser,$dbpass,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);}catch(PDOException $e){die('Database connection failed. Import database.sql and check config/database.php.');}
