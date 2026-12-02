<?php

$user = 'root';
    $pass = 'root';

    try {
        $conn = new PDO(
            'mysql:host=localhost;dbname=dbGarage',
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