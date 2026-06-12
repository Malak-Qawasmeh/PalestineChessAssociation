<?php
include "header.php";
?>

<style>
@import url('https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800&display=swap');
@import url('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css');

body {
    direction: rtl;
    background: linear-gradient(135deg, #f8f9fa 0%, #f0f2f5 100%);
    font-family: 'Cairo', sans-serif;
}

/* ===== البطاقة الرئيسية ===== */
.glass-profile-card {
    background: #FFFFFF;
    border-radius: 48px;
    border: 1px solid rgba(212, 175, 55, 0.2);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    padding: 2rem;
    margin-top: 150px;
    position: relative;
    overflow: hidden;
}

.glass-profile-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 5px;
    background: linear-gradient(90deg, #000000, #FF8C00, #D4AF37, #FF8C00, #000000);
}

.glass-profile-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 30px 50px rgba(0, 0, 0, 0.12);
    border-color: rgba(212, 175, 55, 0.4);
}

/* ===== الرأس ===== */
.profile-header-top {
    text-align: center;
    margin-bottom: 30px;
}

.role-badge {
    display: inline-block;
    background: linear-gradient(135deg, #000000, #2a2a2a);
    color: #D4AF37;
    padding: 8px 28px;
    border-radius: 40px;
    font-weight: 800;
    font-size: 0.9rem;
    margin-bottom: 12px;
    letter-spacing: 0.5px;
    border-right: 3px solid #D4AF37;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.role-badge i {
    margin-left: 8px;
    color: #FF8C00;
}

.global-title {
    display: inline-block;
    background: linear-gradient(135deg, #FFF8E7, #FFF3DC);
    padding: 8px 24px;
    border-radius: 40px;
    font-size: 0.9rem;
    font-weight: 700;
    color: #B8860B;
    border: 1px solid rgba(212, 175, 55, 0.3);
}

.global-title i {
    margin-left: 8px;
    color: #D4AF37;
}

/* ===== الصورة ===== */
.profile-img-wrapper {
    width: 200px;
    height: 200px;
    margin: 0 auto 2rem;
    border-radius: 50%;
    background: linear-gradient(135deg, #000000, #FF8C00, #D4AF37);
    padding: 4px;
    position: relative;
    cursor: pointer;
    transition: all 0.3s ease;
}

.profile-img-wrapper:hover {
    transform: scale(1.02);
    box-shadow: 0 10px 30px rgba(212, 175, 55, 0.3);
}

.profile-img-wrapper img {
    width: 100%;
    height: 100%;
    border-radius: 50%;
    object-fit: cover;
    border: 4px solid #fff;
    transition: all 0.3s ease;
}

.profile-img-wrapper .default-avatar {
    width: 100%;
    height: 100%;
    border-radius: 50%;
    background: linear-gradient(135deg, #1a1a1a, #2d2d2d);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #D4AF37;
    font-size: 70px;
    border: 4px solid #fff;
}

/* ===== المعلومات ===== */
.info-item {
    background: rgba(0, 0, 0, 0.02);
    border-radius: 60px;
    padding: 14px 28px;
    margin-bottom: 15px;
    transition: all 0.3s ease;
    border: 1px solid rgba(212, 175, 55, 0.1);
}

.info-item:hover {
    background: rgba(212, 175, 55, 0.05);
    border-color: rgba(212, 175, 55, 0.3);
    transform: translateX(-5px);
}

.info-label {
    font-weight: 800;
    color: #1a1a1a;
    width: 30%;
    font-size: 1rem;
}

.info-label i {
    margin-left: 10px;
    color: #D4AF37;
    font-size: 1.1rem;
}

.info-value {
    width: 70%;
    text-align: right;
    color: #555;
    font-weight: 500;
}

/* ===== أزرار إضافية ===== */
.action-buttons {
    display: flex;
    justify-content: center;
    gap: 15px;
    margin-top: 30px;
    padding-top: 20px;
    border-top: 1px solid rgba(212, 175, 55, 0.2);
}

.btn-action {
    padding: 12px 28px;
    border-radius: 40px;
    font-weight: 700;
    font-size: 0.9rem;
    transition: all 0.3s ease;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 10px;
}

.btn-back {
    background: transparent;
    border: 2px solid #000000;
    color: #000000;
}

.btn-back:hover {
    background: #000000;
    color: #D4AF37;
    transform: translateY(-2px);
}

.btn-contact {
    background: linear-gradient(135deg, #000000, #2a2a2a);
    border: none;
    color: #D4AF37;
}

.btn-contact:hover {
    background: linear-gradient(135deg, #FF8C00, #D4AF37);
    color: #000000;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(212, 175, 55, 0.3);
}

/* ===== شارة VIP ===== */
.vip-badge {
    position: absolute;
    top: 30px;
    left: 30px;
    background: linear-gradient(135deg, #D4AF37, #FF8C00);
    color: #000;
    padding: 5px 15px;
    border-radius: 30px;
    font-size: 0.7rem;
    font-weight: 800;
    display: flex;
    align-items: center;
    gap: 5px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

/* ===== أيقونة تحرير ===== */
.edit-icon {
    position: absolute;
    bottom: 10px;
    right: 10px;
    background: #D4AF37;
    width: 35px;
    height: 35px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #000;
    cursor: pointer;
    transition: all 0.3s ease;
    opacity: 0;
}

.profile-img-wrapper:hover .edit-icon {
    opacity: 1;
}

.edit-icon:hover {
    transform: scale(1.1);
    background: #FF8C00;
}

/* ===== موبايل ===== */
@media (max-width: 768px) {
    .glass-profile-card {
        padding: 1.5rem;
        margin-top: 100px;
    }
    
    .profile-img-wrapper {
        width: 140px;
        height: 140px;
    }
    
    .info-item {
        flex-direction: column;
        text-align: center;
        padding: 15px;
    }
    
    .info-label, .info-value {
        width: 100%;
        text-align: center;
    }
    
    .info-label {
        margin-bottom: 8px;
    }
    
    .action-buttons {
        flex-direction: column;
    }
    
    .btn-action {
        justify-content: center;
    }
    
    .vip-badge {
        top: 15px;
        left: 15px;
        font-size: 0.6rem;
        padding: 3px 12px;
    }
}
</style>

<?php
$user_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : 0;

$sql = "SELECT users.*, city.name as city_name 
        FROM users 
        LEFT JOIN city ON city.id = users.city_id 
        WHERE users.id = $user_id";

$query = mysqli_query($connect, $sql);
$row = mysqli_fetch_array($query);

if(!$row){
    echo "<div class='container text-center py-5'>
            <i class='fas fa-user-slash' style='font-size: 64px; color: #ccc;'></i>
            <h4 class='mt-3 text-muted'>المستخدم غير موجود</h4>
            <a href='special_role.php' class='btn btn-dark mt-3'>العودة للقائمة</a>
          </div>";
    include "footer.php";
    exit;
}

/* ===== تحويل الدور ===== */
$role_text = '';
$role_icon = '';
if($row['special_role'] == 'player') {
    $role_text = 'لاعب';
    $role_icon = 'fa-futbol';
} elseif($row['special_role'] == 'referee') {
    $role_text = 'حكم';
    $role_icon = 'fa-whistle';
} elseif($row['special_role'] == 'admin_association') {
    $role_text = 'إداري اتحاد';
    $role_icon = 'fa-building';
}
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="glass-profile-card text-right">

                <!-- شارة VIP (اختيارية) -->
                <div class="vip-badge">
                    <i class="fas fa-crown"></i> ملف شخصي
                </div>

                <!-- ===== الرأس ===== -->
                <div class="profile-header-top">
                    <?php if(!empty($role_text)) { ?>
                        <div class="role-badge">
                            <i class="fas <?php echo $role_icon; ?>"></i>
                            <?php echo $role_text; ?>
                        </div>
                    <?php } ?>

                    <?php if(!empty($row['global_title'])) { ?>
                        <div class="global-title">
                            <i class="fas fa-trophy"></i>
                            <?php echo htmlspecialchars($row['global_title']); ?>
                        </div>
                    <?php } ?>
                </div>

                <!-- ===== الصورة ===== -->
                <div class="profile-img-wrapper">
                    <?php if(!empty($row['img'])) { ?>
                        <img src="DRIVE/<?php echo htmlspecialchars($row['img']); ?>" alt="صورة المستخدم">
                    <?php } else { ?>
                        <div class="default-avatar">
                            <i class="fas fa-user-circle"></i>
                        </div>
                    <?php } ?>
                    <div class="edit-icon">
                        <i class="fas fa-camera"></i>
                    </div>
                </div>

                <!-- ===== البيانات ===== -->
                <div class="info-item d-flex align-items-center">
                    <div class="info-label">
                        <i class="fas fa-user"></i> الاسم:
                    </div>
                    <div class="info-value">
                        <?php echo htmlspecialchars($row['fname'].' '.$row['lname']); ?>
                    </div>
                </div>

                <div class="info-item d-flex align-items-center">
                    <div class="info-label">
                        <i class="fas fa-phone-alt"></i> الهاتف:
                    </div>
                    <div class="info-value">
                        <?php echo htmlspecialchars($row['phone']); ?>
                    </div>
                </div>

                <div class="info-item d-flex align-items-center">
                    <div class="info-label">
                        <i class="fas fa-city"></i> المدينة:
                    </div>
                    <div class="info-value">
                        <?php echo htmlspecialchars($row['city_name']); ?>
                    </div>
                </div>

                <div class="info-item d-flex align-items-center">
                    <div class="info-label">
                        <i class="fas fa-map-marker-alt"></i> العنوان:
                    </div>
                    <div class="info-value">
                        <?php echo htmlspecialchars($row['address']); ?>
                    </div>
                </div>

                <?php if(!empty($row['email'])) { ?>
                <div class="info-item d-flex align-items-center">
                    <div class="info-label">
                        <i class="fas fa-envelope"></i> البريد الإلكتروني:
                    </div>
                    <div class="info-value">
                        <?php echo htmlspecialchars($row['email']); ?>
                    </div>
                </div>
                <?php } ?>

                <!-- ===== أزرار الإجراءات ===== -->
                <div class="action-buttons">
                    <a href="special_role.php" class="btn-action btn-back">
                        <i class="fas fa-arrow-right"></i> العودة للقائمة
                    </a>
                    <a href="tel:<?php echo $row['phone']; ?>" class="btn-action btn-contact">
                        <i class="fas fa-phone"></i> اتصل الآن
                    </a>
                </div>

            </div>

        </div>
    </div>
</div>

<?php
include "footer.php";
?>
