<?php
$host = 'localhost';
$db = 'koureiodb';
$user = 'root';
$password = '';

try {
    $conn = new PDO("mysql:host=$host;dbname=$db;", $user, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $conn->exec("
        CREATE TABLE IF NOT EXISTS calendar (
            calendar_id INT AUTO_INCREMENT PRIMARY KEY,
            dates VARCHAR(50) UNIQUE,
            hours VARCHAR(50)
        );

            CREATE TABLE IF NOT EXISTS contact (
            contact_id INT AUTO_INCREMENT PRIMARY KEY,
            firstname VARCHAR(50) NOT NULL,
            lastname VARCHAR(50) NOT NULL,
            phone VARCHAR(50) NOT NULL,
            email VARCHAR(100) NOT NULL,
            text TEXT NOT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

        CREATE TABLE IF NOT EXISTS about (
            title VARCHAR(50),
            text TEXT
        );
    ");

    $conn->exec("
        INSERT IGNORE INTO calendar (dates, hours) VALUES
            ('Monday', '8:00-12:00 & 5:00-7:00'),
            ('Tuesday', '8:00-12:00 & 5:00-7:00'),
            ('Wednesday', '8:00-12:00 & 5:00-7:00'),
            ('Thursday', '8:00-12:00 & 5:00-7:00'),
            ('Friday', '8:00-12:00 & 5:00-7:00'),
            ('Saturday', '8:00-12:00 & 5:00-7:00');
    ");

    //echo "Πίνακας calendar δημιουργήθηκε/ενημερώθηκε επιτυχώς!";

} catch(PDOException $e) {
    die("Σφάλμα: " . $e->getMessage());
}
?>