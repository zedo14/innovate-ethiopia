<?php
require_once 'includes/functions.php';

$email = 'admin@innovate.et';
$newPassword = 'password123';
$hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

$users = getUsers();
foreach ($users as &$user) {
    if ($user['email'] === $email) {
        $user['password'] = $hashedPassword;
        break;
    }
}

if (saveData(USERS_FILE, $users)) {
    echo "<h2 style='color:green;'>✅ የይለፍ ቃል ተቀይሯል!</h2>";
    echo "<p><strong>📧 ኢሜል:</strong> " . $email . "</p>";
    echo "<p><strong>🔒 አዲስ የይለፍ ቃል:</strong> " . $newPassword . "</p>";
    echo "<p><strong>🔑 አዲስ Hash:</strong> " . $hashedPassword . "</p>";
    echo "<br>";
    echo "<a href='login.php' style='display:inline-block; padding:10px 20px; background:#1a3a7a; color:white; text-decoration:none; border-radius:8px;'>🔐 ወደ መግቢያ ገጽ ሂድ</a>";
} else {
    echo "<h2 style='color:red;'>❌ የይለፍ ቃል መቀየር አልተሳካም</h2>";
}
?>