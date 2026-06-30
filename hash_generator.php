<?php
$password = 'password123';
$hash = password_hash($password, PASSWORD_DEFAULT);
echo "<h1>🔑 አዲስ Hash</h1>";
echo "<p><strong>የይለፍ ቃል:</strong> " . $password . "</p>";
echo "<p><strong>Hash:</strong> " . $hash . "</p>";
echo "<hr>";
echo "<p>ይህን በ users.json ውስጥ ይቅዱ:</p>";
echo "<code style='display:block; background:#f0f0f0; padding:10px; border-radius:5px;'>" . $hash . "</code>";
?>