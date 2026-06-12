<?php
include "header.php";
?>

<style>

.signup-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

.signup-card {
    background: #111111;
    border-radius: 20px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5), 0 0 0 1px rgba(255, 215, 0, 0.1);
    overflow: hidden;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.signup-card:hover {
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5), 0 0 0 2px rgba(255, 215, 0, 0.3);
}

.signup-header {
    background: linear-gradient(135deg, #000000 0%, #1a0f00 100%);
    padding: 40px;
    text-align: center;
    border-bottom: 3px solid #FF8C00;
    position: relative;
    overflow: hidden;
}

.signup-header::before {
    content: '';
    position: absolute;
    top: 0;
    right: 0;
    left: 0;
    bottom: 0;
    
    background-repeat: no-repeat;
    background-position: bottom;
    background-size: cover;
}

.signup-header h2 {
    margin: 0;
    font-size: 32px;
    font-weight: 800;
    color: #FF8C00;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
}

.signup-header h2 i {
    margin-left: 10px;
    color: #FFD700;
}

.signup-header p {
    margin: 10px 0 0;
    color: #cccccc;
    font-size: 16px;
}

.signup-body {
    padding: 40px;
}

.form-group-modern {
    margin-bottom: 25px;
    text-align: right;
}

.form-group-modern label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: #FFD700;
    font-size: 14px;
    text-align: right;
}

.form-group-modern label sup {
    color: #FF8C00;
}

.form-group-modern input,
.form-group-modern select,
.form-group-modern textarea {
    width: 100%;
    padding: 12px 15px;
    border: 2px solid #333333;
    border-radius: 12px;
    font-size: 14px;
    transition: all 0.3s ease;
    background: #1a1a1a;
    color: #ffffff;
    text-align: right;
    direction: rtl;
}

.form-group-modern input::placeholder,
.form-group-modern select::placeholder {
    color: #666666;
    text-align: right;
}

.form-group-modern input:focus,
.form-group-modern select:focus,
.form-group-modern textarea:focus {
    border-color: #FF8C00;
    outline: none;
    background: #222222;
    box-shadow: 0 0 0 3px rgba(255, 140, 0, 0.2);
}

.form-group-modern input:hover,
.form-group-modern select:hover {
    border-color: #FFD700;
}

.file-upload-modern {
    position: relative;
    display: inline-block;
    width: 100%;
}

.file-upload-modern input[type="file"] {
    position: absolute;
    opacity: 0;
    width: 100%;
    height: 100%;
    cursor: pointer;
    right: 0;
}

.file-upload-label {
    display: block;
    padding: 12px 15px;
    background: #1a1a1a;
    border: 2px dashed #FF8C00;
    border-radius: 12px;
    text-align: center;
    cursor: pointer;
    transition: all 0.3s ease;
    color: #FFD700;
}

.file-upload-label:hover {
    border-color: #FFD700;
    background: #222222;
    color: #FF8C00;
}

.file-upload-label i {
    margin-left: 8px;
    color: #FF8C00;
}

.btn-modern {
    background: linear-gradient(135deg, #FF8C00 0%, #FFD700 100%);
    color: #000000;
    border: none;
    padding: 14px 30px;
    border-radius: 12px;
    font-size: 16px;
    font-weight: 800;
    width: 100%;
    cursor: pointer;
    transition: all 0.3s ease;
    text-transform: uppercase;
    letter-spacing: 1px;
    text-align: center;
}

.btn-modern:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(255, 140, 0, 0.4);
    background: linear-gradient(135deg, #FFA500 0%, #FFE44D 100%);
}

.btn-modern:active {
    transform: translateY(0);
}

.response-alert {
    padding: 15px;
    border-radius: 12px;
    margin-top: 20px;
    text-align: center;
    font-weight: 500;
    animation: fadeInUp 0.5s ease;
}

.response-alert.success {
    background: #1a3a1a;
    color: #FFD700;
    border: 1px solid #FF8C00;
}

.response-alert.error {
    background: #3a1a1a;
    color: #FF8C00;
    border: 1px solid #FF4500;
}

.row-modern {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

@media (max-width: 768px) {
    .row-modern {
        grid-template-columns: 1fr;
        gap: 15px;
    }
    
    .signup-body {
        padding: 25px;
    }
    
    .signup-header {
        padding: 30px;
    }
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.step-indicator {
    display: flex;
    justify-content: space-between;
    margin-bottom: 40px;
    position: relative;
}

.step {
    text-align: center;
    flex: 1;
    position: relative;
    z-index: 1;
}

.step .step-number {
    width: 40px;
    height: 40px;
    background: #222222;
    border: 2px solid #FF8C00;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    color: #FFD700;
    transition: all 0.3s ease;
}

.step.active .step-number {
    background: linear-gradient(135deg, #FF8C00 0%, #FFD700 100%);
    color: #000000;
    transform: scale(1.1);
    border-color: #FFD700;
}

.step.completed .step-number {
    background: #FF8C00;
    color: #000000;
}

.step .step-label {
    margin-top: 8px;
    font-size: 12px;
    color: #999999;
}

.step.active .step-label {
    color: #FFD700;
    font-weight: bold;
}

.requirements-list {
    background: #1a1a1a;
    padding: 15px;
    border-radius: 12px;
    margin-top: 15px;
    border-right: 3px solid #FF8C00;
    text-align: right;
}

.requirements-list small {
    display: block;
    color: #cccccc;
    margin-bottom: 5px;
}

.requirements-list small i {
    margin-left: 8px;
    color: #FFD700;
}

.text-link {
    color: #FFD700;
    text-decoration: none;
    transition: color 0.3s ease;
}

.text-link:hover {
    color: #FF8C00;
    text-decoration: underline;
}

.form-check {
    display: flex;
    align-items: center;
    gap: 30px;
    text-align: right;
    padding-top:20px;

}

.form-check-input {
    width: 18px !important;
    height: 18px !important;
    cursor: pointer;
    accent-color: #FF8C00;
}

.form-check-label {
    color: #cccccc;
    cursor: pointer;
}

.form-check-label a {
    color: #FFD700;
    text-decoration: none;
}

.form-check-label a:hover {
    color: #FF8C00;
    text-decoration: underline;
}

small.text-muted {
    color: #888888 !important;
    display: block;
    margin-top: 5px;
    text-align: right;
}

.breadcrumb {
    background: transparent;
    padding: 0;
}

.breadcrumb-item {
    color: #FFD700;
}

.breadcrumb-item a {
    color: #cccccc;
    text-decoration: none;
}

.breadcrumb-item a:hover {
    color: #FFD700;
}

.breadcrumb-item.active {
    color: #FF8C00;
}

.breadcrumb-item + .breadcrumb-item::before {
    color: #FFD700;
    content: "›";
    padding: 0 8px;
}
</style>

<script>
function signup(element) {
    var fname = $("[name='fname']").val();
    var lname = $("[name='lname']").val();
    var address = $("[name='address']").val();
    var phone = $("[name='phone']").val();
    
    if (phone == 0 || phone == '' || phone === undefined || phone.length < 9) {
        showResponseMessage('يجب إدخال رقم هاتف صحيح (9 أرقام على الأقل)', 'error');
        return;
    }
    
    var city_id = $("[name='city_id'] option:selected").val();
    
    if (fname == '' || lname == '' || fname.length < 3 || lname.length < 3) {
        showResponseMessage('يجب إدخال الاسم الأول والعائلة بشكل صحيح (على الأقل 3 أحرف)', 'error');
        return;
    }
    
    if (city_id == 0 || city_id == '' || city_id === undefined) {
        showResponseMessage('الرجاء تحديد المدينة', 'error');
        return;
    }
    
    var password = $("[name='password']").val();
    var confirm_password = $("[name='confirm_password']").val();
    
    if (password.length < 6) {
        showResponseMessage('كلمة المرور يجب أن تكون 6 أحرف على الأقل', 'error');
        return;
    }
    
    if (password != confirm_password) {
        showResponseMessage('كلمات المرور غير متطابقة', 'error');
        return;
    }
    
    // التحقق من الموافقة على الشروط
    if (!$("#termsCheck").is(":checked")) {
        showResponseMessage('الرجاء الموافقة على الشروط والأحكام', 'error');
        return;
    }
    
    var pass_data = new FormData();
    pass_data.append('fname', fname);
    pass_data.append('lname', lname);
    pass_data.append('address', address);
    pass_data.append('phone', phone);
    pass_data.append('img', $("[name='img']")[0].files[0]);
    pass_data.append('city_id', city_id);
    pass_data.append('password', password);
    
    var $btn = $(element);
    var originalText = $btn.html();
    $btn.html('<i class="fas fa-spinner fa-spin"></i> جاري الإنشاء...').prop('disabled', true);
    
    $.ajax({
        type: "POST",
        url: "signup_save.php",
        data: pass_data,
        contentType: false,
        processData: false,
        success: function(response) {
            response = JSON.parse(response.trim());
            
            if (response.head == "ok") {
                showResponseMessage(response.body, 'success');
                setTimeout(function() {
                    window.location.href = 'signin.php';
                }, 2000);
            } else if (response.head == "error") {
                showResponseMessage(response.body, 'error');
                $btn.html(originalText).prop('disabled', false);
            }
        },
        error: function() {
            showResponseMessage('حدث خطأ في الاتصال بالخادم', 'error');
            $btn.html(originalText).prop('disabled', false);
        }
    });
}

function showResponseMessage(message, type) {
    var $responseDiv = $("#response-msg");
    $responseDiv.removeClass('success error').addClass('response-alert ' + type);
    $responseDiv.html('<i class="' + (type == 'success' ? 'fas fa-check-circle' : 'fas fa-exclamation-circle') + '"></i> ' + message);
    $responseDiv.show();
    
    setTimeout(function() {
        $responseDiv.fadeOut();
    }, 5000);
}

$(document).ready(function() {
    $("[name='phone']").on('input', function() {
        this.value = this.value.replace(/[^0-9]/g, '');
        if (this.value.length > 12) this.value = this.value.slice(0, 12);
    });
    
    $("[name='password']").on('input', function() {
        var password = $(this).val();
        if (password.length > 0 && password.length < 6) {
            $(this).css('border-color', '#FF8C00');
        } else if (password.length >= 6) {
            $(this).css('border-color', '#FFD700');
        } else {
            $(this).css('border-color', '#333333');
        }
    });
    
    $("[name='img']").on('change', function(e) {
        var file = e.target.files[0];
        if (file) {
            var reader = new FileReader();
            reader.onload = function(e) {
                $('.file-upload-label').html('<i class="fas fa-check-circle"></i> تم اختيار الصورة: ' + file.name);
                $('.file-upload-label').css('border-color', '#FFD700');
            }
            reader.readAsDataURL(file);
        }
    });
});
</script>

<!-- Single Page Header start -->
<div class=" py-5">
</div>
<!-- Signup Form Section -->
<div class="container-fluid py-5">
    <div class="container signup-container">
        <div class="signup-card animate__animated animate__fadeInUp">
            <div class="signup-header">
                <h2><i class="fas fa-crown"></i> انضم إلينا</h2>
                <p>سجل الآن في الموقع</p>
            </div>
            
            <div class="signup-body">
                <div class="step-indicator">
                    <div class="step active">
                        <div class="step-number">1</div>
                        <div class="step-label">المعلومات الشخصية</div>
                    </div>
                    <div class="step">
                        <div class="step-number">2</div>
                        <div class="step-label">معلومات التواصل</div>
                    </div>
                    <div class="step">
                        <div class="step-number">3</div>
                        <div class="step-label">كلمة المرور</div>
                    </div>
                </div>
                
                <form action="#" method="post">
                    <div class="row-modern">
                        <div class="form-group-modern">
                            <label><i class="fas fa-user"></i> الاسم الأول <sup>*</sup></label>
                            <input type="text" name="fname" class="form-control" placeholder="أدخل اسمك الأول" required>
                        </div>
                        
                        <div class="form-group-modern">
                            <label><i class="fas fa-user-friends"></i> اسم العائلة <sup>*</sup></label>
                            <input type="text" name="lname" class="form-control" placeholder="أدخل اسم العائلة" required>
                        </div>
                    </div>
                    
                    <div class="form-group-modern">
                        <label><i class="fas fa-image"></i> الصورة الشخصية</label>
                        <div class="file-upload-modern">
                            <input type="file" name="img" accept="image/*">
                            <div class="file-upload-label">
                                <i class="fas fa-cloud-upload-alt"></i> اختر صورة من جهازك
                            </div>
                        </div>
                        <small class="text-muted">الصور المدعومة: JPG, PNG, GIF (حتى 5 ميجابايت)</small>
                    </div>
                    
                    <div class="form-group-modern">
                        <label><i class="fas fa-city"></i> المدينة <sup>*</sup></label>
                        <select class="form-control" name="city_id" required>
                            <option value="">اختر المدينة</option>
                            <?php
                            $query_city = mysqli_query($connect, "SELECT * FROM city ORDER BY name ASC ");
                            while ($row_city = mysqli_fetch_array($query_city)) {
                            ?>
                            <option value="<?php echo $row_city['id']; ?>"><?php echo htmlspecialchars($row_city['name']); ?></option>
                            <?php
                            }
                            ?>
                        </select>
                    </div>
                    
                    <div class="form-group-modern">
                        <label><i class="fas fa-map-marker-alt"></i> العنوان التفصيلي</label>
                        <input type="text" class="form-control" name="address" placeholder="القرية / الشارع / رقم المبنى">
                        <small class="text-muted">يمكنك إضافة عنوان تفصيلي لوصول أسرع</small>
                    </div>
                    
                    <div class="form-group-modern">
                        <label><i class="fas fa-phone"></i> رقم الهاتف <sup>*</sup></label>
                        <input type="tel" name="phone" class="form-control" placeholder="05xxxxxxxx" required>
                        <small class="text-muted">أدخل رقم الهاتف بدون رموز أو مسافات</small>
                    </div>
                    
                    <div class="form-group-modern">
                        <label><i class="fas fa-lock"></i> كلمة المرور <sup>*</sup></label>
                        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                        <div class="requirements-list">
                            <small><i class="fas fa-info-circle"></i> متطلبات كلمة المرور:</small>
                            <small><i class="fas fa-check"></i> 6 أحرف على الأقل</small>
                            <small><i class="fas fa-check"></i> يمكن استخدام أحرف وأرقام</small>
                        </div>
                    </div>
                    
                    <div class="form-group-modern">
                        <label><i class="fas fa-check-circle"></i> تأكيد كلمة المرور <sup>*</sup></label>
                        <input type="password" name="confirm_password" class="form-control" placeholder="••••••••" required>
                    </div>
                    
                    <div class="form-group-modern">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="termsCheck" required>
                            <label class="form-check-label" for="termsCheck">
                                أوافق على الشروط والأحكام وسياسة الخصوصية
                            </label>
                        </div>
                    </div>
                    
                    <button type="button" onclick="signup(this)" class="btn-modern">
                        <i class="fas fa-user-plus"></i> إنشاء حساب جديد
                    </button>
                    
                    <div class="text-center mt-4">
                        <p class="mb-0" style="color: #cccccc;">لديك حساب بالفعل؟ <a href="signin.php" class="text-link fw-bold">تسجيل الدخول</a></p>
                    </div>
                    
                    <div id="response-msg" style="display: none;"></div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- إضافة Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">

<!-- تنسيقات إضافية -->
<style>
.page-header {
    background: linear-gradient(135deg, #000000 0%, #1a0f00 100%);
    position: relative;
    overflow: hidden;
    border-bottom: 2px solid #FF8C00;
}

body {
    direction: rtl;
}

* {
    direction: rtl;
    text-align: right;
}

.form-control, select, input, textarea {
    text-align: right;
}

/* تخصيص التمرير */
::-webkit-scrollbar {
    width: 8px;
}

::-webkit-scrollbar-track {
    background: #1a1a1a;
}

::-webkit-scrollbar-thumb {
    background: #FF8C00;
    border-radius: 10px;
}

::-webkit-scrollbar-thumb:hover {
    background: #FFD700;
}

/* تأثيرات إضافية */
.form-group-modern input:focus,
.form-group-modern select:focus {
    border-color: #FFD700;
    box-shadow: 0 0 15px rgba(255, 215, 0, 0.2);
}

.btn-modern i {
    margin-left: 8px;
}
</style>

<?php
include "footer.php";
?>
