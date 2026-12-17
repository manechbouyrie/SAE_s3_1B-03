<?php

$user = 'root';
    $pass = '252283';

    try {
        $conn = new PDO(
            'mysql:host=localhost;dbname=BD_Spinova;charset=utf8mb4',
            $user,
            $pass,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_TIMEOUT => 1
            ]
        );
    } catch (PDOException $e) {
        
        $conn = null;
    }

?>