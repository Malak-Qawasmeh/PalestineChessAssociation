<?php
// جلب جميع معلومات الموقع باستعلام واحد
$info = [];
$result = mysqli_query($connect, "SELECT info_key, info_value FROM site_info");

while ($row = mysqli_fetch_assoc($result)) {
    $info[$row['info_key']] = $row['info_value'];
}

$facebook = $info['facebook'] ?? '';
$whatsapp = $info['whatsapp'] ?? '';
$telegram = $info['telegram'] ?? '';

$about    = $info['about'] ?? '';
$goal     = $info['goal'] ?? '';
$team     = $info['team'] ?? '';
$audience = $info['audience'] ?? '';
?>

<style>
.footer{
    background: linear-gradient(135deg,#111827,#1f2937);
    border-top: 4px solid #ffc107;
}

.footer p{
    line-height:1.9;
    color:#d1d5db;
}

.footer h3,
.footer h5{
    font-weight:700;
}

.footer .social-btn{
    width:48px;
    height:48px;
    display:flex;
    align-items:center;
    justify-content:center;
    border:1px solid #ffc107;
    border-radius:50%;
    color:#ffc107;
    text-decoration:none;
    transition:all .3s ease;
}

.footer .social-btn:hover{
    background:#ffc107;
    color:#000;
    transform:translateY(-5px);
    box-shadow:0 8px 20px rgba(255,193,7,.3);
}

.footer-box{
    background:rgba(255,255,255,.03);
    padding:20px;
    border-radius:15px;
    height:100%;
}

.footer-box strong{
    color:#ffc107;
}

.copyright-section{
    background:#0f172a;
    border-top:1px solid rgba(255,255,255,.1);
}
.fab{
color:#fff !important;
}
</style>

<!-- Footer Start -->
<footer class="container-fluid footer text-light pt-5 mt-5">
    <div class="container pb-4">

        <div class="row g-4" dir="rtl">

            <!-- نبذة -->
            <div class="col-lg-5">
                <div class="footer-box">
                    <h3 class="text-warning mb-4">
                        <i class="fas fa-chess-king me-2"></i>
                        تعليم وتدريب الشطرنج
                    </h3>

                    <p class="mb-0">
                        <?php echo nl2br(htmlspecialchars($about)); ?>
                    </p>
                </div>
            </div>

            <!-- معلومات المنصة -->
            <div class="col-lg-4">
                <div class="footer-box">
                    <h5 class="mb-4 text-warning">
                        <i class="fas fa-info-circle me-2"></i>
                        معلومات المنصة
                    </h5>

                    <p>
                        <strong>الأهداف:</strong><br>
                        <?php echo nl2br(htmlspecialchars($goal)); ?>
                    </p>

                    <p>
                        <strong>الفريق:</strong><br>
                        <?php echo nl2br(htmlspecialchars($team)); ?>
                    </p>

                    <p class="mb-0">
                        <strong>الجمهور المستهدف:</strong><br>
                        <?php echo nl2br(htmlspecialchars($audience)); ?>
                    </p>
                </div>
            </div>

            <!-- التواصل -->
            <div class="col-lg-3">
                <div class="footer-box">
                    <h5 class="mb-4 text-warning">
                        <i class="fas fa-share-alt me-2"></i>
                        تواصل معنا
                    </h5>

                    <div class="d-flex gap-3">

                        <?php if(!empty($facebook)) { ?>
                            <a class="social-btn"
                               href="<?php echo $facebook; ?>"
                               target="_blank">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                        <?php } ?>

                        <?php if(!empty($whatsapp)) { ?>
                            <a class="social-btn"
                               href="<?php echo $whatsapp; ?>"
                               target="_blank">
                                <i class="fab fa-whatsapp"></i>
                            </a>
                        <?php } ?>

                        <?php if(!empty($telegram)) { ?>
                            <a class="social-btn"
                               href="<?php echo $telegram; ?>"
                               target="_blank">
                                <i class="fab fa-telegram"></i>
                            </a>
                        <?php } ?>

                    </div>

                    <hr class="my-4">

                    <p class="small text-light mb-0">
                        منصة متخصصة في تعليم الشطرنج وتطوير مهارات اللاعبين
                        ومتابعة البطولات والمباريات.
                    </p>
                </div>
            </div>

        </div>

    </div>
</footer>

<!-- Copyright -->
<div class="container-fluid copyright-section py-3">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center text-light" dir="rtl">
                <i class="fas fa-copyright me-2"></i>
                جميع الحقوق محفوظة © <?php echo date('Y'); ?>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript Libraries -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/lib/easing/easing.min.js"></script>
<script src="assets/lib/waypoints/waypoints.min.js"></script>
<script src="assets/lib/lightbox/js/lightbox.min.js"></script>
<script src="assets/lib/owlcarousel/owl.carousel.min.js"></script>

<!-- Template Javascript -->
<script src="assets/js/main.js"></script>

</body>
</html>
