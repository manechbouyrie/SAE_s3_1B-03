<?php
class ControleurInitiation {
public function __construct() {
}
public function read() {
    include 'include/head.php';
    include 'include/header.php';
    include 'Vue/VueInitiation.php';
    include 'include/footer.php';
}
}
?>