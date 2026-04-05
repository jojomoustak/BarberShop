<?php 
require_once '../KOUREIO/DB/config.php';

$page_title = "Home Page";
include_once "../KOUREIO/Includes/header.php";

$stmt = $conn->query("SELECT * FROM about");
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<div class="abs scroll-s"></div>
<div class="img1 w-100vw h-auto abs flex t-0 index-0">
    <img src="/KOUREIO/Assets/Images/hero.jpg" class="w-100 h-100 index-0 tran-05s">
</div>
<div class="clean-cut index-1 white rel sa flex b--20 font-family-GL tran-05s">
    <h1 class="white">Clean cut, Fresh style</h1>
</div>
<div class="old-fashioned index-1 white rel sa flex b--15 font-family-GT tran-05s">
    <p>Old fashioned barbershop, for the modern man</p>
    <a href="/KOUREIO/contact.php" class="book-now abs text-none white bg-w-hover b-hover font-family-GL f-s-20px index-1 b--50px solid-white radius-20px p-10px">Book Now</a>
</div>

<div class="img2 w-100vw h-auto abs flex b--140 index-0 trans-05">
    <img src="/KOUREIO/Assets/Images/about.jpg" class="w-100 h-100 tran-05s rel scroll-c index-0">

    <div class="w-100 h-40 abs flex b-10 index-0 table">
        <div class="w-100 h-80 abs radius-20px sa flex b-20">
            <div class="w-90 h-100 rel index-1 bg-black-07 radius-20px m-30px f-dir-col sa white i-center font-family-GT p-20px">
                <table>
                    <?php foreach($results as $row): ?>
                    <tr><td class="rel p-5px f-s-clamp1"><i><b><?=$row['title']?></b></i></td>
                        <tr>
                            <td class="rel p-5px f-s-clamp1"><i><b><?=$row['text']?></b></i></td>
                        </tr>
                    </tr>
                    <?php endforeach; ?>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="footer1 w-100 b--127 abs">
    <?php include_once "../KOUREIO/Includes/footer.php"; ?>
</div>


  