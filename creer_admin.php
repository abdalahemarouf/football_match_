
<?php
require "config.php";

$username = "admin";
$password = password_hash("Admin12345", PASSWORD_DEFAULT);

$stmt = $pdo->prepare(
    "INSERT INTO admins (username, password) VALUES (?, ?)"
);

try {
    $stmt->execute([$username, $password]);
    echo "Admin créé avec succès !";
} catch (PDOException $e) {
    echo "Admin existe déjà.";
}
?>
