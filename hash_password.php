<?php

// Hash the password "12345678" using bcrypt with 12 rounds (matching Laravel config)
$password = "12345678";
$rounds = 12;

// Use PHP's password_hash function with bcrypt algorithm
$hashedPassword = password_hash($password, PASSWORD_BCRYPT, ['cost' => $rounds]);

echo "Original password: " . $password . "\n";
echo "Hashed password: " . $hashedPassword . "\n";
echo "Hash length: " . strlen($hashedPassword) . " characters\n";

// Verify the hash works
$isValid = password_verify($password, $hashedPassword);
echo "Verification test: " . ($isValid ? "PASSED" : "FAILED") . "\n";

?> 