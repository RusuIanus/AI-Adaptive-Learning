<?php
require "bootstrap.php";

$email = $_POST['email'] ?? '';
$pass = $_POST['password'] ?? '';

$stmt = $conn->prepare("SELECT id, name, email, role, password FROM users WHERE email=?");
$stmt->bind_param("s", $email);
$stmt->execute();

$res = $stmt->get_result();
$user = $res->fetch_assoc();

if($user && password_verify($pass, $user['password'])){
 session_regenerate_id(true);

 $_SESSION['user'] = $user['id'];
 $_SESSION['role'] = $user['role'];

 echo json_encode([
  "id"=>$user['id'],
  "name"=>$user['name'],
  "email"=>$user['email'],
  "role"=>$user['role']
 ]);
}else{
 http_response_code(401);
 echo json_encode(["error"=>"login"]);
}
?>