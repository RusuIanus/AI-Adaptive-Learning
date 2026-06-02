<?php
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_samesite', 'Strict');
header("Content-Type: application/json; charset=utf-8");
session_start();

require_once __DIR__ . "/db.php";
?>