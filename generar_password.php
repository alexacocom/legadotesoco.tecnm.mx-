<?php
$password = "admin123";
$hash = password_hash($password, PASSWORD_DEFAULT);
echo "El hash para 'admin123' es: <br><br><b>" . $hash . "</b>";
?>