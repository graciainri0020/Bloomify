<?php
require_once 'config/database.php';
$users=[
 ['Bloomify Admin','admin@bloomify.local','Bloomify123!','081234567890','admin'],
 ['Demo Customer','customer@bloomify.local','Customer123!','081234567891','customer']
];
foreach($users as $u){$q=$pdo->prepare("INSERT INTO users(name,email,password,phone,role) VALUES(?,?,?,?,?) ON DUPLICATE KEY UPDATE name=VALUES(name)");$q->execute([$u[0],$u[1],password_hash($u[2],PASSWORD_DEFAULT),$u[3],$u[4]]);}
echo "Setup akun demo selesai. Hapus install.php setelah instalasi untuk keamanan.";
