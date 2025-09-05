<?php
require 'config.php';

// Vérification des champs
if (!empty($_POST['name']) && !empty($_POST['email']) && !empty($_POST['message'])) {
    $name = htmlspecialchars($_POST['name']);
    $email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
    $message = htmlspecialchars($_POST['message']);

    if (!$email) {
        die("Adresse email invalide.");
    }

    try {
        // Connexion DB
        $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Insertion en base
        $stmt = $pdo->prepare("INSERT INTO messages (name, email, message) VALUES (?, ?, ?)");
        $stmt->execute([$name, $email, $message]);

        // Send emaim
        $subject = "New message from $name";
        $body = "Name: $name\nEmail: $email\nMessage:\n$message";
        $headers = "From: noreply@mysite.com";

        mail($admin_email, $subject, $body, $headers);

        echo "✅ Message sent successfully!";
    } catch (PDOException $e) {
        echo "Erreur : " . $e->getMessage();
    }
} else {
    echo "❌ All fields are mandatory.";
}
?>
