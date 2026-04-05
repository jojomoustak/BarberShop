<?php 

require_once '../KOUREIO/DB/config.php';

$page_title = "About Page";
include_once "../KOUREIO/Includes/header.php";

$stmt = $conn->query("SELECT * FROM about");
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="img1 w-100vw h-auto abs flex t-0 index-0">
    <img src="/KOUREIO/Assets/Images/about.jpg" class="w-100 h-100 index-0 tran-05s">
</div>
    <div class="w-100 h-40 abs flex b-10 index-0 table2 tran-05s">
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


<div class="footer2 w-100 b--40 abs">
    <?php include_once "../KOUREIO/Includes/footer.php"; ?>
</div>