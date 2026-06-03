<?php
// This file generates a bcrypt hash for your password
// Delete this file after you are done using it

$password = 'test123';
$hash = password_hash($password, PASSWORD_BCRYPT);
echo "Copy this hash: <br><br>";
echo "<strong>" . $hash . "</strong>";
?>
