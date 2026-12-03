<?php
class ControleurHome {
public function __construct() {
}
public function read() {
    include 'include/head.php';
    include 'include/header.php';
    include 'Vue/VueHome.php';
    include 'include/footer.php';
}
}
?>