<?php
require "bootstrap.php";
session_destroy();
echo json_encode(["ok" => true]);
?>