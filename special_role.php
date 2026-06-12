<?php
include "header.php";

/* ================== البحث ================== */
$search = '';
$where_search = '';
$where_role = '';

if(!empty($_GET['search_txt']))
{
    $search = mysqli_real_escape_string($connect, $_GET['search_txt']);
    $where_search = " AND (fname LIKE '%$search%' OR lname LIKE '%$search%') ";
}

/* ================== فلترة النوع ================== */
if(!empty($_GET['role']) && $_GET['role'] != 'all')
{
    $role = mysqli_real_escape_string($connect, $_GET['role']);
    $where_role = " AND special_role = '$role' ";
}
?>

<script>
var role = '<?php echo isset($_GET['role']) ? $_GET['role'] : "all"; ?>';

function call_page(set_role)
{
    var url = "special_role.php?search=yes";

    if(set_role != null) role = set_role;

    if(role != "" && role != null)
        url += "&role=" + role;

    var txt = document.getElementById("search_txt").value;
    if(txt != "")
        url += "&search_txt=" + txt;

    location.href = url;
}

function handleKeyPress(e)
{
    if(e.keyCode == 13)
        call_page(null);
}
</script>

<style>
/* ========== الخطوط والأساسيات ========== */
@import url('https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800&display=swap');

* {
    font-family: 'Cairo', sans-serif;
}

body {
    background: #f8f9fa;
}

/* ========== تصميم البطاقات الأنيقة ========== */
.elegant-card {
    background: #FFFFFF;
    border-radius: 24px;
    overflow: hidden;
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    box-shadow: 0 10px 30px rgba(0,0,0,0.05);
    border: 1px solid rgba(0,0,0,0.05);
    position: relative;
}

.elegant-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #000000, #FF8C00, #D4AF37, #FF8C00, #000000);
    transform: scaleX(0);
    transition: transform 0.5s ease;
    z-index: 10;
}

.elegant-card:hover::before {
    transform: scaleX(1);
}

.elegant-card:hover {
    box-shadow: 0 20px 40px rgba(0,0,0,0.12);
    transform: translateY(-5px);
    border-color: rgba(212, 175, 55, 0.2);
}

/* ========== حاوية الصورة ========== */
.image-wrapper {
    position: relative;
    height: 220px;
    overflow: hidden;
    background: linear-gradient(135deg, #f5f5f5 0%, #e8e8e8 100%);
}

.product-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.6s ease;
}

.elegant-card:hover .product-image {
    transform: scale(1.05);
}

/* ========== شارة النوع ========== */
.role-badge {
    position: absolute;
    top: 15px;
    right: 15px;
    padding: 8px 18px;
    border-radius: 40px;
    font-size: 0.8rem;
    font-weight: 700;
    letter-spacing: 0.5px;
    backdrop-filter: blur(10px);
    z-index: 5;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.role-badge.player {
    background: linear-gradient(135deg, #000000, #1a1a1a);
    color: #D4AF37;
    border-right: 3px solid #D4AF37;
}

.role-badge.referee {
    background: linear-gradient(135deg, #1a1a1a, #2d2d2d);
    color: #FF8C00;
    border-right: 3px solid #FF8C00;
}

.role-badge.admin_association {
    background: linear-gradient(135deg, #000000, #2a2a2a);
    color: #D4AF37;
    border-right: 3px solid #FF8C00;
}

/* ========== منطقة المحتوى ========== */
.content-area {
    padding: 1.75rem;
}

.user-name {
    font-size: 1.35rem;
    font-weight: 800;
    color: #1a1a1a;
    margin-bottom: 0.75rem;
    letter-spacing: -0.3px;
}

.user-name::after {
    content: '';
    display: block;
    width: 50px;
    height: 3px;
    background: linear-gradient(90deg, #D4AF37, #FF8C00);
    margin-top: 8px;
    border-radius: 3px;
}

.contact-info {
    display: flex;
    align-items: center;
    gap: 10px;
    color: #555;
    font-size: 0.95rem;
    margin-bottom: 1rem;
    padding: 8px 12px;
    background: #f8f8f8;
    border-radius: 12px;
    width: fit-content;
}

.contact-info i {
    color: #D4AF37;
    font-size: 1.1rem;
}

.global-title {
    display: inline-block;
    background: linear-gradient(135deg, #FFF8E7, #FFF3DC);
    padding: 8px 16px;
    border-radius: 40px;
    font-size: 0.85rem;
    font-weight: 600;
    color: #B8860B;
    border: 1px solid rgba(212, 175, 55, 0.3);
}

/* ========== زر البروفايل ========== */
.btn-profile {
    background: transparent;
    border: 2px solid #000000;
    color: #000000;
    padding: 10px 28px;
    border-radius: 40px;
    font-weight: 700;
    font-size: 0.9rem;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
    z-index: 1;
}

.btn-profile::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, #000000, #FF8C00, #D4AF37);
    transition: left 0.4s ease;
    z-index: -1;
}

.btn-profile:hover::before {
    left: 0;
}

.btn-profile:hover {
    color: white;
    border-color: transparent;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(212, 175, 55, 0.3);
}

/* ========== شريط البحث ========== */
.search-wrapper {
    position: relative;
    margin-bottom: 2rem;
}

.search-input {
    width: 100%;
    padding: 16px 25px;
    border: 2px solid #e8e8e8;
    border-radius: 60px;
    font-size: 1rem;
    transition: all 0.3s ease;
    background: white;
    padding-right: 60px;
}

.search-input:focus {
    outline: none;
    border-color: #D4AF37;
    box-shadow: 0 0 0 4px rgba(212, 175, 55, 0.1);
}

.search-btn {
    position: absolute;
    left: 8px;
    top: 50%;
    transform: translateY(-50%);
    background: linear-gradient(135deg, #000000, #2a2a2a);
    border: none;
    padding: 10px 28px;
    border-radius: 50px;
    color: #D4AF37;
    font-weight: 600;
    transition: all 0.3s ease;
}

.search-btn:hover {
    background: linear-gradient(135deg, #FF8C00, #D4AF37);
    color: #000000;
    transform: translateY(-50%) scale(1.02);
}

/* ========== أزرار الفلترة ========== */
.filter-buttons {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 2.5rem;
}

.filter-btn {
    padding: 10px 28px;
    border-radius: 40px;
    font-weight: 600;
    font-size: 0.9rem;
    transition: all 0.3s ease;
    border: 2px solid #e0e0e0;
    background: white;
    color: #333;
}

.filter-btn:hover {
    border-color: #D4AF37;
    transform: translateY(-2px);
}

.filter-btn.all { border-color: #000; color: #000; }
.filter-btn.all:hover { background: #000; color: #D4AF37; }

.filter-btn.player:hover { background: #000; color: #D4AF37; border-color: #000; }
.filter-btn.referee:hover { background: #FF8C00; color: white; border-color: #FF8C00; }
.filter-btn.admin:hover { background: #D4AF37; color: #000; border-color: #D4AF37; }

/* ========== أيقونات Font Awesome ========== */
@import url('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css');
</style>

<br><br><br><br><br><br>

<div class="container py-5" dir="rtl">

    <!-- شريط البحث الأنيق -->
    <div class="search-wrapper">
        <input type="search"
               id="search_txt"
               class="search-input"
               placeholder="🔍 ابحث عن لاعبين، محكمين أو إداري..."
               value="<?php echo htmlspecialchars($search); ?>"
               onkeyup="handleKeyPress(event)">
        <button class="search-btn" onclick="call_page(null)">
            <i class="fas fa-search"></i> بحث
        </button>
    </div>

    <!-- أزرار الفلترة -->
    <div class="filter-buttons">
        <button class="filter-btn all" onclick="call_page('all')">
            <i class="fas fa-users"></i> الكل
        </button>
        <button class="filter-btn player" onclick="call_page('player')">
            <i class="fas fa-futbol"></i> لاعبين
        </button>
        <button class="filter-btn referee" onclick="call_page('referee')">
            <i class="fas fa-user-tie"></i> محكمين
        </button>
        <button class="filter-btn admin" onclick="call_page('admin_association')">
            <i class="fas fa-building"></i> أعضاء الهيئة التأسيسية
        </button>
    </div>

    <!-- البطاقات -->
    <div class="row g-4">
    <?php
    $sql = "SELECT * FROM users 
            WHERE deleted_status=0
            AND special_role IN ('player','referee','admin_association')
            $where_search
            $where_role
            ORDER BY id DESC";

    $query = mysqli_query($connect, $sql);
    $count = mysqli_num_rows($query);

    if($count == 0) {
        echo '<div class="col-12 text-center py-5">
                <i class="fas fa-user-slash" style="font-size: 64px; color: #ccc;"></i>
                <h4 class="mt-3 text-muted">لا توجد نتائج مطابقة</h4>
              </div>';
    }

    while($row = mysqli_fetch_array($query))
    {
        $name = $row['fname'] . ' ' . $row['lname'];

        // ترجمة النوع
        $role_text = '';
        $role_class = '';
        $role_icon = '';
        
        if($row['special_role'] == 'player') {
            $role_text = 'لاعبين';
            $role_class = 'player';
            $role_icon = 'fa-futbol';
        } elseif($row['special_role'] == 'referee') {
            $role_text = 'محكمين';
            $role_class = 'referee';
            $role_icon = 'fa-whistle';
        } elseif($row['special_role'] == 'admin_association') {
            $role_text = 'أعضاء الهيئة التأسيسية';
            $role_class = 'admin_association';
            $role_icon = 'fa-building';
        }
    ?>
    
    <div class="col-lg-6 col-md-12">
        <div class="elegant-card">
            <div class="row g-0">
                <!-- الصورة -->
                <div class="col-md-4">
                    <div class="image-wrapper">
                        <?php if(!empty($row['img'])) { ?>
                            <img src="DRIVE/<?php echo $row['img'];?>" class="product-image" alt="<?php echo $name; ?>">
                        <?php } else { ?>
                            <img src="assets/img/user.png" class="product-image" alt="User">
                        <?php } ?>
                        
                        <div class="role-badge <?php echo $role_class; ?>">
                            <i class="fas <?php echo $role_icon; ?>"></i> <?php echo $role_text; ?>
                        </div>
                    </div>
                </div>

                <!-- البيانات -->
                <div class="col-md-8">
                    <div class="content-area">
                        <h3 class="user-name"><?php echo $name; ?></h3>
                        
                        <div class="contact-info">
                            <i class="fas fa-phone-alt"></i>
                            <span><?php echo $row['phone']; ?></span>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                            <span class="global-title">
                                <i class="fas fa-trophy"></i> <?php echo $row['global_title']; ?>
                            </span>
                            
                            <a href="show_profile.php?user_id=<?php echo $row['id']; ?>"
                               class="btn-profile">
                               <i class="fas fa-user-circle"></i> البروفايل
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php } ?>
    </div>
</div>
