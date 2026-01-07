<?php
class Database {
    public static function connect() {
        $host = 'localhost';
        $db = "vaccination";
        $user = 'root';
        $pass = '';

        try {
            $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $pdo;  
        } catch (PDOException $e) {
            die("lỗi kết nối $db :" . $e->getMessage());
        }
    }
}