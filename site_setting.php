<?php
include "header.php";

// ===== معالجة العمليات =====
$message = '';
$message_type = '';

// تحديث المعلومات
if(isset($_POST['update_info'])) {
    $about = mysqli_real_escape_string($connect, $_POST['about']);
    $goal = mysqli_real_escape_string($connect, $_POST['goal']);
    $team = mysqli_real_escape_string($connect, $_POST['team']);
    $audience = mysqli_real_escape_string($connect, $_POST['audience']);
    $facebook = mysqli_real_escape_string($connect, $_POST['facebook']);
    $telegram = mysqli_real_escape_string($connect, $_POST['telegram']);
    $whatsapp = mysqli_real_escape_string($connect, $_POST['whatsapp']);
    
    $queries = [
        "UPDATE site_info SET info_value = '$about' WHERE info_key = 'about'",
        "UPDATE site_info SET info_value = '$goal' WHERE info_key = 'goal'",
        "UPDATE site_info SET info_value = '$team' WHERE info_key = 'team'",
        "UPDATE site_info SET info_value = '$audience' WHERE info_key = 'audience'",
        "UPDATE site_info SET info_value = '$facebook' WHERE info_key = 'facebook'",
        "UPDATE site_info SET info_value = '$telegram' WHERE info_key = 'telegram'",
        "UPDATE site_info SET info_value = '$whatsapp' WHERE info_key = 'whatsapp'"
    ];
    
    $success = true;
    foreach($queries as $query) {
        if(!mysqli_query($connect, $query)) {
            $success = false;
        }
    }
    
    if($success) {
        $message = "✓ تم تحديث جميع المعلومات بنجاح!";
        $message_type = "success";
    } else {
        $message = "✗ حدث خطأ أثناء تحديث البيانات";
        $message_type = "error";
    }
}

// جلب البيانات الحالية
$sql = "SELECT * FROM site_info";
$query = mysqli_query($connect, $sql);
$info_data = [];
while($row = mysqli_fetch_assoc($query)) {
    $info_data[$row['info_key']] = $row['info_value'];
}
?>

<style>
@import url('https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800&display=swap');
@import url('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css');

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Cairo', sans-serif;
    background: linear-gradient(135deg, #f5f7fa 0%, #e9ecef 100%);
    direction: rtl;
}

/* ===== الحاوية الرئيسية ===== */
.control-panel {
    max-width: 1400px;
    margin: 120px auto 50px;
    padding: 0 20px;
}

/* ===== الهيدر ===== */
.panel-header {
    text-align: center;
    margin-bottom: 40px;
    position: relative;
}

.panel-header h1 {
    font-size: 2.5rem;
    font-weight: 800;
    background: linear-gradient(135deg, #000000, #FF8C00, #D4AF37);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 10px;
}

.panel-header p {
    color: #666;
    font-size: 1.1rem;
}

.panel-header::after {
    content: '';
    display: block;
    width: 100px;
    height: 4px;
    background: linear-gradient(90deg, #000000, #FF8C00, #D4AF37);
    margin: 20px auto 0;
    border-radius: 4px;
}

/* ===== رسائل التنبيه ===== */
.alert-message {
    padding: 15px 25px;
    border-radius: 12px;
    margin-bottom: 30px;
    display: flex;
    align-items: center;
    gap: 12px;
    animation: slideDown 0.5s ease;
}

@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.alert-success {
    background: linear-gradient(135deg, #e8f5e9, #c8e6c9);
    border-right: 4px solid #4caf50;
    color: #2e7d32;
}

.alert-error {
    background: linear-gradient(135deg, #ffebee, #ffcdd2);
    border-right: 4px solid #f44336;
    color: #c62828;
}

/* ===== شبكة البطاقات ===== */
.cards-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(380px, 1fr));
    gap: 25px;
    margin-bottom: 30px;
}

/* ===== البطاقة ===== */
.info-card {
    background: #FFFFFF;
    border-radius: 24px;
    overflow: hidden;
    transition: all 0.3s ease;
    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    border: 1px solid rgba(212, 175, 55, 0.1);
    position: relative;
}

.info-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.12);
    border-color: rgba(212, 175, 55, 0.3);
}

.card-header {
    background: linear-gradient(135deg, #000000, #1a1a1a);
    padding: 18px 25px;
    display: flex;
    align-items: center;
    gap: 12px;
    position: relative;
}

.card-header i {
    font-size: 1.8rem;
    color: #D4AF37;
}

.card-header h3 {
    color: #D4AF37;
    font-size: 1.3rem;
    font-weight: 700;
    margin: 0;
    flex: 1;
}

.card-header .badge {
    background: rgba(212, 175, 55, 0.2);
    color: #D4AF37;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 600;
}

.card-body {
    padding: 25px;
}

/* ===== حقول الإدخال ===== */
.input-group-custom {
    margin-bottom: 20px;
}

.input-group-custom label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: #333;
    font-size: 0.9rem;
}

.input-group-custom label i {
    margin-left: 8px;
    color: #D4AF37;
}

.input-group-custom input,
.input-group-custom textarea {
    width: 100%;
    padding: 12px 16px;
    border: 2px solid #e8e8e8;
    border-radius: 12px;
    font-family: 'Cairo', sans-serif;
    font-size: 0.95rem;
    transition: all 0.3s ease;
    background: #fafafa;
}

.input-group-custom input:focus,
.input-group-custom textarea:focus {
    outline: none;
    border-color: #D4AF37;
    background: white;
    box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.1);
}

.input-group-custom textarea {
    min-height: 100px;
    resize: vertical;
}

/* ===== حقول وسائل التواصل ===== */
.social-input {
    position: relative;
}

.social-input input {
    padding-right: 45px;
}

.social-icon {
    position: absolute;
    right: 15px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 1.2rem;
}

.social-icon.facebook { color: #1877f2; }
.social-icon.telegram { color: #0088cc; }
.social-icon.whatsapp { color: #25d366; }

/* ===== أزرار الإجراءات ===== */
.action-buttons {
    display: flex;
    justify-content: flex-end;
    gap: 15px;
    margin-top: 30px;
    padding-top: 20px;
    border-top: 1px solid #e8e8e8;
}

.btn-submit {
    background: linear-gradient(135deg, #000000, #2a2a2a);
    color: #D4AF37;
    border: none;
    padding: 14px 35px;
    border-radius: 40px;
    font-weight: 700;
    font-size: 1rem;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 10px;
}

.btn-submit:hover {
    background: linear-gradient(135deg, #FF8C00, #D4AF37);
    color: #000000;
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(212, 175, 55, 0.3);
}

.btn-reset {
    background: transparent;
    border: 2px solid #ddd;
    color: #666;
    padding: 12px 30px;
    border-radius: 40px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
}

.btn-reset:hover {
    border-color: #FF8C00;
    color: #FF8C00;
    transform: translateY(-2px);
}

/* ===== بطاقة المعاينة ===== */
.preview-card {
    background: linear-gradient(135deg, #1a1a1a, #0d0d0d);
    border-radius: 24px;
    padding: 30px;
    margin-top: 30px;
    position: relative;
    overflow: hidden;
}

.preview-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, #000000, #FF8C00, #D4AF37);
}

.preview-card h3 {
    color: #D4AF37;
    font-size: 1.3rem;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.preview-content {
    color: #ccc;
    line-height: 1.8;
}

.social-links-preview {
    display: flex;
    gap: 20px;
    margin-top: 20px;
    justify-content: center;
}

.social-link {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 20px;
    background: rgba(255,255,255,0.05);
    border-radius: 40px;
    color: #D4AF37;
    text-decoration: none;
    transition: all 0.3s ease;
}

.social-link:hover {
    background: rgba(212, 175, 55, 0.2);
    transform: translateY(-2px);
}

/* ===== شريط التحميل ===== */
.loading-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0,0,0,0.7);
    display: none;
    justify-content: center;
    align-items: center;
    z-index: 9999;
}

.loading-spinner {
    width: 50px;
    height: 50px;
    border: 4px solid #f3f3f3;
    border-top: 4px solid #D4AF37;
    border-right: 4px solid #FF8C00;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* ===== إحصائيات ===== */
.stats-bar {
    display: flex;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: 30px;
    flex-wrap: wrap;
}

.stat-item {
    background: white;
    padding: 20px;
    border-radius: 20px;
    flex: 1;
    text-align: center;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    border: 1px solid rgba(212, 175, 55, 0.1);
}

.stat-number {
    font-size: 2rem;
    font-weight: 800;
    background: linear-gradient(135deg, #000000, #FF8C00);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.stat-label {
    color: #666;
    margin-top: 5px;
}

/* ===== استجابة للجوال ===== */
@media (max-width: 768px) {
    .cards-grid {
        grid-template-columns: 1fr;
    }
    
    .panel-header h1 {
        font-size: 1.8rem;
    }
    
    .action-buttons {
        flex-direction: column;
    }
    
    .btn-submit, .btn-reset {
        width: 100%;
        justify-content: center;
    }
    
    .stats-bar {
        flex-direction: column;
    }
}

/* ===== تأثيرات إضافية ===== */
@keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.5; }
}

.saving {
    animation: pulse 1s ease-in-out;
}

.tooltip {
    position: relative;
    display: inline-block;
}

.tooltip .tooltip-text {
    visibility: hidden;
    background-color: #000;
    color: #D4AF37;
    text-align: center;
    padding: 5px 10px;
    border-radius: 6px;
    position: absolute;
    z-index: 1;
    bottom: 125%;
    left: 50%;
    transform: translateX(-50%);
    font-size: 0.75rem;
    white-space: nowrap;
}

.tooltip:hover .tooltip-text {
    visibility: visible;
}
</style>

<br><br>

<div class="control-panel">
    
    <!-- الهيدر -->
    <div class="panel-header">
        <h1><i class="fas fa-cog"></i> لوحة تحكم الموقع</h1>
        <p>إدارة معلومات الموقع وإعدادات التواصل الاجتماعي</p>
    </div>
    
    <!-- الإحصائيات -->

    
    <!-- رسالة التنبيه -->
    <?php if($message): ?>
    <div class="alert-message alert-<?php echo $message_type; ?>">
        <i class="fas <?php echo $message_type == 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'; ?>"></i>
        <span><?php echo $message; ?></span>
        <button onclick="this.parentElement.remove()" style="margin-right:auto; background:none; border:none; cursor:pointer;">
            <i class="fas fa-times"></i>
        </button>
    </div>
    <?php endif; ?>
    
    <!-- نموذج التحكم -->
    <form method="POST" action="" id="infoForm" onsubmit="showLoading()">
        
        <div class="cards-grid">
            
            <!-- بطاقة عن الموقع -->
            <div class="info-card">
                <div class="card-header">
                    <i class="fas fa-info-circle"></i>
                    <h3>عن الموقع</h3>
                    <span class="badge">معلومات أساسية</span>
                </div>
                <div class="card-body">
                    <div class="input-group-custom">
                        <label><i class="fas fa-align-right"></i> نبذة عن الموقع</label>
                        <textarea name="about" placeholder="اكتب نبذة تعريفية عن الموقع..."><?php echo htmlspecialchars($info_data['about'] ?? ''); ?></textarea>
                    </div>
                </div>
            </div>
            
            <!-- بطاقة الأهداف -->
            <div class="info-card">
                <div class="card-header">
                    <i class="fas fa-bullseye"></i>
                    <h3>الأهداف</h3>
                    <span class="badge">رؤية الموقع</span>
                </div>
                <div class="card-body">
                    <div class="input-group-custom">
                        <label><i class="fas fa-flag-checkered"></i> أهداف الموقع</label>
                        <textarea name="goal" placeholder="اكتب أهداف الموقع..."><?php echo htmlspecialchars($info_data['goal'] ?? ''); ?></textarea>
                    </div>
                </div>
            </div>
            
            <!-- بطاقة الفريق -->
            <div class="info-card">
                <div class="card-header">
                    <i class="fas fa-users"></i>
                    <h3>فريق العمل</h3>
                    <span class="badge">من نحن</span>
                </div>
                <div class="card-body">
                    <div class="input-group-custom">
                        <label><i class="fas fa-user-friends"></i> أعضاء الفريق</label>
                        <textarea name="team" placeholder="اكتب معلومات عن فريق العمل..."><?php echo htmlspecialchars($info_data['team'] ?? ''); ?></textarea>
                    </div>
                </div>
            </div>
            
            <!-- بطاقة الجمهور -->
            <div class="info-card">
                <div class="card-header">
                    <i class="fas fa-chart-line"></i>
                    <h3>الجمهور المستهدف</h3>
                    <span class="badge">الفئة المستهدفة</span>
                </div>
                <div class="card-body">
                    <div class="input-group-custom">
                        <label><i class="fas fa-target"></i> من يستفيد؟</label>
                        <textarea name="audience" placeholder="اكتب الفئة المستهدفة..."><?php echo htmlspecialchars($info_data['audience'] ?? ''); ?></textarea>
                    </div>
                </div>
            </div>
            
            <!-- بطاقة فيسبوك -->
            <div class="info-card">
                <div class="card-header">
                    <i class="fab fa-facebook"></i>
                    <h3>فيسبوك</h3>
                    <span class="badge">تواصل اجتماعي</span>
                </div>
                <div class="card-body">
                    <div class="input-group-custom">
                        <label><i class="fab fa-facebook"></i> رابط الصفحة</label>
                        <div class="social-input">
                            <input type="url" name="facebook" placeholder="https://facebook.com/yourpage" value="<?php echo htmlspecialchars($info_data['facebook'] ?? ''); ?>">
                            <i class="fab fa-facebook social-icon facebook"></i>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- بطاقة تليغرام -->
            <div class="info-card">
                <div class="card-header">
                    <i class="fab fa-telegram"></i>
                    <h3>تليغرام</h3>
                    <span class="badge">تواصل اجتماعي</span>
                </div>
                <div class="card-body">
                    <div class="input-group-custom">
                        <label><i class="fab fa-telegram"></i> رابط القناة</label>
                        <div class="social-input">
                            <input type="url" name="telegram" placeholder="https://t.me/yourchannel" value="<?php echo htmlspecialchars($info_data['telegram'] ?? ''); ?>">
                            <i class="fab fa-telegram social-icon telegram"></i>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- بطاقة واتساب -->
            <div class="info-card">
                <div class="card-header">
                    <i class="fab fa-whatsapp"></i>
                    <h3>واتساب</h3>
                    <span class="badge">تواصل اجتماعي</span>
                </div>
                <div class="card-body">
                    <div class="input-group-custom">
                        <label><i class="fab fa-whatsapp"></i> رقم الجوال</label>
                        <div class="social-input">
                            <input type="text" name="whatsapp" placeholder="+970xxxxxxxxx" value="<?php echo htmlspecialchars($info_data['whatsapp'] ?? ''); ?>">
                            <i class="fab fa-whatsapp social-icon whatsapp"></i>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
        
        <!-- أزرار التحكم -->
        <div class="action-buttons">
            <button type="button" class="btn-reset" onclick="resetForm()">
                <i class="fas fa-undo-alt"></i> إعادة تعيين
            </button>
            <button type="submit" name="update_info" class="btn-submit">
                <i class="fas fa-save"></i> حفظ جميع التغييرات
            </button>
        </div>
        
    </form>
    

    
</div>

<!-- شريط التحميل -->
<div class="loading-overlay" id="loadingOverlay">
    <div class="loading-spinner"></div>
</div>

<script>
// إظهار شريط التحميل
function showLoading() {
    document.getElementById('loadingOverlay').style.display = 'flex';
}

// إعادة تعيين النموذج
function resetForm() {
    if(confirm('هل أنت متأكد من إعادة تعيين جميع الحقول؟')) {
        document.querySelectorAll('input, textarea').forEach(el => {
            if(el.name && !el.name.includes('csrf')) {
                el.value = '';
            }
        });
    }
}

// حفظ تلقائي (اختياري)
let autoSaveTimeout;
function autoSave() {
    clearTimeout(autoSaveTimeout);
    autoSaveTimeout = setTimeout(() => {
        console.log('جاري الحفظ التلقائي...');
        // يمكن تفعيل الحفظ التلقائي هنا
    }, 3000);
}

// إضافة حدث الحفظ التلقائي للحقول
document.querySelectorAll('input, textarea').forEach(el => {
    el.addEventListener('input', autoSave);
});

// إظهار رسالة نجاح مؤقتة
function showTemporaryMessage(message, type) {
    const msgDiv = document.createElement('div');
    msgDiv.className = `alert-message alert-${type}`;
    msgDiv.innerHTML = `
        <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'}"></i>
        <span>${message}</span>
        <button onclick="this.parentElement.remove()" style="margin-right:auto; background:none; border:none; cursor:pointer;">
            <i class="fas fa-times"></i>
        </button>
    `;
    document.querySelector('.panel-header').after(msgDiv);
    setTimeout(() => msgDiv.remove(), 5000);
}

// منع إرسال النموذج المكرر
let isSubmitting = false;
document.getElementById('infoForm').addEventListener('submit', function(e) {
    if(isSubmitting) {
        e.preventDefault();
        return false;
    }
    isSubmitting = true;
    setTimeout(() => { isSubmitting = false; }, 5000);
});

// إحصائيات في الوقت الفعلي
function updateStats() {
    const fields = document.querySelectorAll('input, textarea');
    let filled = 0;
    fields.forEach(field => {
        if(field.value.trim() !== '') filled++;
    });
    console.log(`الحقول المملوءة: ${filled}/${fields.length}`);
}
setInterval(updateStats, 5000);

// تأثيرات على البطاقات
document.querySelectorAll('.info-card').forEach(card => {
    card.addEventListener('mouseenter', () => {
        card.style.transition = 'all 0.3s ease';
    });
});
</script>

<?php include "footer.php"; ?>
