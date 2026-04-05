<?php 
require_once '../KOUREIO/DB/config.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["submit_contact"])) {
    $firstname = trim(htmlspecialchars($_POST['firstname'] ?? ''));
    $lastname  = trim(htmlspecialchars($_POST['lastname'] ?? ''));
    $email     = trim(htmlspecialchars($_POST['email'] ?? ''));
    $phone     = trim(htmlspecialchars($_POST['phone'] ?? ''));
    $text      = trim(htmlspecialchars($_POST['text'] ?? ''));
    
    if (empty($firstname)) {
        $_SESSION['errorMessage'] = "Firstname is needed";
    } elseif (empty($lastname)) {
        $_SESSION['errorMessage'] = "Lastname is needed";
    } elseif (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['errorMessage'] = "Valid email is needed";
    } elseif (empty($phone) || !preg_match('/^[0-9+\-\s()]{10,15}$/', $phone)) {
        $_SESSION['errorMessage'] = "Valid phone number is needed";
    } else {
        $sql = "INSERT INTO contact (firstname, lastname, phone, email, text) 
                VALUES (:firstname, :lastname, :phone, :email, :text)";
        $stmt = $conn->prepare($sql); 

        $stmt->bindParam(':firstname', $firstname);
        $stmt->bindParam(':lastname',  $lastname);
        $stmt->bindParam(':phone',     $phone);
        $stmt->bindParam(':email',     $email);
        $stmt->bindParam(':text',      $text);

        if ($stmt->execute()) {
            $_SESSION['successMessage'] = 'Thank you!';
        } else {
            $_SESSION['errorMessage'] = 'Error: ';
        }
        header("Location: contact.php");
        exit;
    } 
}

$page_title = "Contact Page";
include_once "../KOUREIO/Includes/header.php";

$stmt = $conn->query("SELECT * FROM calendar ORDER BY calendar_id");
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<main class="img1 w-100 h-auto abs flex t-0 index-0 i-center">
    <picture class="contact-pic w-100 rel scroll-c index-0">
    <source srcset="/KOUREIO/Assets/Images/contact2.jpg" media="(max-width: 1300px)">
    <img src="/KOUREIO/Assets/Images/contact.jpg" class="h-100 w-100 index-1">
    
    <div class="contact-container w-80 h-60 abs radius-20px sa r-0 l-0 m-0-auto flex b-30">
        <div class="contact w-80 h-100 rel index-1 bg-black-05 radius-20px m-30px f-dir-col sa white i-center font-family-GT p-20px">
            <?php if (isset($_SESSION['errorMessage'])): ?>
                <div class="abs b-10 r-10">
                    <b><?= $_SESSION['errorMessage']; ?></b>
                </div>
                <?php unset($_SESSION['errorMessage']); ?>
            <?php endif; ?>

            <?php if (isset($_SESSION['successMessage'])): ?>
                <div class="abs b-10 r-10">
                    <b><?= $_SESSION['successMessage']; ?></b>
                </div>
                <?php unset($_SESSION['successMessage']); ?>
            <?php endif; ?>
            <table class="scroll-s">
                <tr><i><b class="f-s-clamp2 pointer-none">Open:</b></i>
                <?php foreach($results as $row): ?>
                <tr>
                    <td class="rel p-5px f-s-clamp2"><i><b><?=$row['dates']?></b></i></td>
                    <td class="opacity0 παντέντα">παντέντα παντέντα παντέντα</td>
                    <td class="rel p-5px f-s-clamp2"><i><b><?=$row['hours']?></b></i></td>
                </tr>
                <?php endforeach; ?>
            </table>
            <form method="post" action="" class="w-60 h-70 f-dir-col r-90px sa rel scroll-s">
                <p class="flex sa f-s-clamp2"><i><b>Book an apointment:</b></i></p>
                <input type="text" name="firstname" required placeholder="Firstname" class="bg-black-05 text-none radius-20px m-10px p-5px white opacity03-hover b-none f-s-clamp2">
                <input type="text" name="lastname" required placeholder="Lastname" class="bg-black-05 text-none radius-20px m-10px p-5px white opacity03-hover b-none f-s-clamp2">
                <input type="email" name="email" required placeholder="Email" class="bg-black-05 text-none radius-20px m-10px p-5px white opacity03-hover b-none f-s-clamp2">
                <input type="tel" name="phone" required placeholder="Phone" class="bg-black-05 text-none radius-20px m-10px p-5px white opacity03-hover b-none f-s-clamp2">
                <input type="text" name="text" placeholder="Comment" class="bg-black-05 text-none radius-20px w-60 h-60 white opacity03-hover l-100 t-20 abs t-c b-none f-s-clamp2">

                <button type="submit" name="submit_contact" class="pointer bg-w-hover b-hover radius-20px w-50 h-20 rel a-center dotted">
                    <p>Send</p>
                </button>
            </form>
        </div>
        <div class="contact map w-80 h-100 rel index-1 bg-black-05 radius-20px m-30px p-20px flex sa">
            <p class="flex sa abs white font-family-GT t-15px"><i><b>Find us on:</b></i></p>
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1775.0181612816375!2d7.68829649043632!3d45.072291449847064!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47886d7070c35a33%3A0x311f355692770c9c!2sGiardini%20Reali%20di%20Torino!5e0!3m2!1sel!2sgr!4v1775297743145!5m2!1sel!2sgr" width="450" height="450" style="border:0;" class="a-center radius-20px" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </div>
</main>



<div class="footer3 w-100 b--40 abs">
    <?php include_once "../KOUREIO/Includes/footer.php"; ?>
</div>