<?php
session_start();

if($_SESSION['role'] != 'teacher'){
 die("Access denied");
}
?>