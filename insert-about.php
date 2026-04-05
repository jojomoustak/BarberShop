<?php 

require_once '../KOUREIO/DB/config.php';

$page_title = "Insert Page";
include_once "../KOUREIO/Includes/header.php";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["submit_about"])) {
    try {
        $conn = new PDO("mysql:host=$host;dbname=$db;", $user, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $sql = "INSERT INTO about (title, text) 
                VALUES (?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            $_POST["title"],
            $_POST["text"]
        ]);

        //echo "<p>Το μήνυμα καταχωρήθηκε επιτυχώς.</p>";
        header("Location: insert-about.php"); 
        exit;

    } catch (PDOException $e) {
        echo "Σφάλμα καταχώρησης: " . $e->getMessage();
    }
}

?>

    <div class="w-50 h-50 rel flex b-0px index-0 bg-black-05">
        <h2 class="rel">Insert into About Page</h2>
        <form method="post" action="" class="w-60 h-60 b--30 sa rel">
            <input type="text" name="title" placeholder="Title">
            <input type="text" name="text" placeholder="Text">
            <button type="submit" name="submit_about" class=""><p>Send</p></button>
        </form>
    </div>
