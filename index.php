<?php
include "header.php";
?>

<?php
if($_GET['search']!="yes")
{
?>
<!-- Hero Start -->
<div class="container-fluid py-2 mb-1 hero-header">
    <div class="container py-5">
        <div class="row g-5 align-items-center">
            <div class="col-md-12 col-lg-7" dir="rtl">
                <h4 class="mb-3 text-primary">اهلا بكم في الجمعية الفلسطينية للشطرنج</h4>
                <h2 class="mb-5 text-primary">تعلم الشطرنج ومتابعة اخبار المباريات</h2>

            </div>
            <div class="col-md-12 col-lg-5">
<div id="carouselId" class="carousel slide position-relative" data-bs-ride="carousel">
    <div class="carousel-inner" role="listbox">
        <?php
        $sql="SELECT * FROM adv";
        $query = mysqli_query($connect, $sql);
        $first='active';

        while ($row = mysqli_fetch_array($query)) {
        ?>
        <div class="carousel-item <?php echo $first;?>">
            
            <!-- الصورة -->
            <img src="DRIVE/<?php echo $row['img'];?>" 
                 class="d-block w-100 rounded"
                 style="height:300px; object-fit:cover;"
                 alt="slide">

            <!-- النص تحت الصورة -->
            <div class="bg-dark text-center py-2" style="opacity:0.85;">
                <span class="text-white" style="font-size:14px;">
                    <?php echo $row['topic'];?>
                </span>
            </div>

        </div>
        <?php
        $first='';
        }
        ?>
    </div>

    <button class="carousel-control-prev" type="button" data-bs-target="#carouselId" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" style="color:#000 !important;"></span>
    </button>
    <script>
        setTimeout(function() {
        document.querySelector('.carousel-control-prev-icon').style.filter = 'brightness(0)';
    }, 1000);
        setTimeout(function() {
                document.querySelector('.carousel-control-next-icon').style.filter = 'brightness(0)';
            }, 1000);
    </script>

    <button class="carousel-control-next" type="button" data-bs-target="#carouselId" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>
</div>
            </div>
        </div>
    </div>
</div>
<!-- Hero End -->
<?php
}
else
{
?>
<div class="container-fluid py-2 mb-1 ">
    <div class="container py-5">

    </div>
</div>
<?php
}
?>


<?php
include "main_page.php";
?>



<?php
include "footer.php";
?>
