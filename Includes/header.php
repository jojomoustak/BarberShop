<?php 

$page_title = isset($page_title) ? $page_title : "Default Title";

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../KOUREIO/CSS/style.css">
    <link rel="icon" type="image/png" href="/KOUREIO/Assets/Icons/AceofFades.png">
    <title><?php echo $page_title ?></title>
</head>
<body>
    <header class="flex rel p-20px sa index-1 scroll-s">
        <div class="rel flex w-30 h-10 t--10px r-10 f-s-clamp1">
            <h1 class="white font-family-SG"><i>Ace of Fades</i></h1>
        </div>
        <nav class="flex sa rel w-20 r--10 t-20px">
            <button id="btn">
                <span></span>
                <span></span>
                <span></span>
            </button>
            <div class="menu-overlay" id="overlay"></div>
            <div id="mobile-menu">
                <a href="/KOUREIO/index.php" >Home</a>
                <a href="/KOUREIO/about.php">About</a>
                <a href="/KOUREIO/contact.php">Contact</a>
            </div>
            <a href="/KOUREIO/index.php" class="text-none white opacity03-hover font-family-GL f-s-20px">Home</a>
            <a href="/KOUREIO/about.php" class="text-none white opacity03-hover font-family-GL f-s-20px">About</a>
            <a href="/KOUREIO/contact.php" class="text-none white opacity03-hover font-family-GL f-s-20px">Contact</a>
        </nav>
    </header>