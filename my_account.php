<?php
include "header.php";
?>

<style>
/* ===== خلفية فاتحة وأنيقة ===== */
body {
    direction: rtl;
}

/* ===== البطاقة الزجاجية الرئيسية - فاتحة ===== */
.glass-form-card {
    
    background: rgba(255, 255, 255, 1);
    backdrop-filter: blur(15px);
    -webkit-backdrop-filter: blur(15px);
    border-radius: 48px;
    border: 1px solid rgba(255, 255, 255, 0.4);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2), 0 0 15px rgba(255, 255, 255, 0.3);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    padding: 2rem;
    margin: 2rem 0;
    margin-top:150px;
}

.glass-form-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 30px 50px rgba(0, 0, 0, 0.25), 0 0 20px rgba(255, 255, 255, 0.4);
}

/* ===== تنسيق الصورة الدائرية ===== */
.profile-image-container {
    position: relative;
    width: 250px;
    height: 250px;
    margin: 0 auto;
}

.profile-image {
    width: 100%;
    height: 100%;
    border-radius: 50%;
    background-size: cover;
    background-position: center;
    border: 3px solid rgba(255, 255, 255, 0.8);
    box-shadow: 0 0 30px rgba(0, 0, 0, 0.2), 0 0 15px rgba(255, 255, 255, 0.5);
    transition: all 0.3s;
}

.profile-image:hover {
    transform: scale(1.02);
    border-color: rgba(255, 255, 255, 1);
    box-shadow: 0 0 40px rgba(255, 255, 255, 0.6);
}

/* ===== تنسيق الحقول ===== */
.form-item {
    margin-bottom: 1.2rem;
}

.form-label {
    color: #2d3748;
    font-weight: 600;
    margin-bottom: 0.5rem;
    display: block;
    font-size: 0.9rem;
}

.form-control, select.form-control {
    background: rgba(255, 255, 255, 0.85);
    border: 1px solid rgba(222, 222, 222, 0.5);
    border-radius: 30px;
    padding: 12px 20px;
    color: #2d3748;
    font-size: 0.95rem;
    transition: all 0.3s;
}

.form-control:focus, select.form-control:focus {
    background: rgba(255, 255, 255, 1);
    border-color: #667eea;
    box-shadow: 0 0 15px rgba(102, 126, 234, 0.3);
    color: #1a202c;
    outline: none;
}

.form-control::placeholder {
    color: rgba(0, 0, 0, 0.4);
}

select.form-control option {
    background: #fff;
    color: #2d3748;
}

/* ===== زر الحفظ ===== */
.btn-glass-save {
    background: linear-gradient(135deg, #222, #555);
    border: none;
    border-radius: 50px;
    padding: 12px 30px;
    font-weight: bold;
    text-transform: uppercase;
    color: #fff;
    transition: all 0.3s;
    width: 100%;
    font-size: 1rem;
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
}

.btn-glass-save:hover {
    background: linear-gradient(135deg, #444, #000);
    color: #fff;
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.6);
    transform: translateY(-2px);
}

/* ===== رسالة الرد ===== */
#response-msg {
    text-align: center;
    padding: 12px;
    border-radius: 30px;
    font-weight: bold;
    background: rgba(255, 255, 255, 0.9);
    margin-top: 1rem;
}

/* ===== العنوان ===== */
.section-title {
    text-align: center;
    color: #222;
    font-size: 2rem;
    font-weight: bold;
    text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
    margin-bottom: 1rem;
}

.custom-hr {
    border: 0;
    height: 2px;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.8), transparent);
    margin: 1rem 0 2rem 0;
}

/* ===== تنسيق للشاشات الصغيرة ===== */
@media (max-width: 768px) {
    .glass-form-card {
        padding: 1.5rem;
    }
    .profile-image-container {
        width: 180px;
        height: 180px;
        margin-bottom: 1rem;
    }
    .section-title {
        font-size: 1.5rem;
    }
}

/* ===== تأثيرات إضافية ===== */
.badge-custom {
    background: rgba(255, 255, 255, 0.3);
    color: #fff;
    padding: 8px 15px;
    border-radius: 30px;
    backdrop-filter: blur(5px);
}

small {
    color: rgba(255, 255, 255, 0.9) !important;
}
</style>

<script>
function save_info(element)
{
    var fname=$("[name='fname']").val();
    var lname=$("[name='lname']").val();
    var address=$("[name='address']").val();


    var phone=$("[name='phone']").val();
    
    if(phone==0 || phone=='' || phone===undefined || phone.length<9)
    {
        alert('يجب ادخال رقم الهاتف ');
        return;
    }
    
    var city_id=$("[name='city_id'] option:selected ").val();

    if(fname=='' || lname=='' || fname.length<3 || lname.length<3)
    {
        alert('يجب ادخال الاول والاخير بالشكل الصحيح');
        return;
    }

    if(city_id==0 || city_id=='' || city_id===undefined)
    {
        alert('يجب اختيار المدينة ');
        return;
    }

    var password=$("[name='password']").val();
    
    var pass_data = new FormData();
    pass_data.append('fname',fname);
    pass_data.append('lname',lname);
    pass_data.append('address',address);


    pass_data.append('phone',phone);
    pass_data.append('img',$("[name='img']")[0].files[0]);
    pass_data.append('city_id',city_id);
    pass_data.append('password',password);

    $.ajax({
        type:"POST",
        url:"my_account_save.php",
        data:pass_data,
        contentType: false,
        processData: false,
        success: function(response) {
            response=JSON.parse(response.trim());
        
            if(response.head=="ok")
            {
                $("#response-msg").css({color:"#38a169", background:"rgba(255,255,255,0.9)"});
                $("#response-msg").text(response.body);    
                setTimeout(function(){ 
                    location.reload();
                }, 2000);
            }
            else if(response.head=="error")
            {
                $("#response-msg").css({color:"#e53e3e", background:"rgba(255,255,255,0.9)"});
                $("#response-msg").text(response.body);    
            }
        }
    });
}
</script>

<?php
$sql="SELECT * FROM users WHERE 1 AND id=$_SESSION[user_id]";
$query = mysqli_query($connect, $sql);
$row = mysqli_fetch_array($query);
?>

<!-- المحتوى الرئيسي -->
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            
            <div class="glass-form-card">
                <h4 class="section-title">✨ حسابي ✨</h4>
                <hr class="custom-hr">
                
                <div class="row g-4">
                    <!-- الجهة اليمنى: الصورة -->
                    <div class="col-lg-5 d-flex flex-column align-items-center justify-content-start">
                        <div class="profile-image-container">
                            <?php if(!empty($row['img'])) { ?>
                                <div class="profile-image" style="background: url('DRIVE/<?php echo $row['img'];?>'); background-size: cover; background-position: center;"></div>
                            <?php } else { ?>
                                <div class="profile-image" style="background: linear-gradient(135deg, #667eea, #764ba2); display: flex; align-items: center; justify-content: center;">
                                    <span style="color: #fff; font-size: 3rem;">👤</span>
                                </div>
                            <?php } ?>
                        </div>
                        <div class="text-center mt-3">
                            <span class="badge-custom">
                                📸 صورة البروفايل
                            </span>
                        </div>
                    </div>
                    
                    <!-- الجهة اليسرى: نموذج البيانات -->
                    <div class="col-lg-7">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-item">
                                    <label class="form-label">👤 الاسم الاول <sup class="text-danger">*</sup></label>
                                    <input name="fname" type="text" class="form-control" value="<?php echo htmlspecialchars($row['fname']); ?>" />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-item">
                                    <label class="form-label">👨‍👩‍👧 العائلة <sup class="text-danger">*</sup></label>
                                    <input name="lname" type="text" class="form-control" value="<?php echo htmlspecialchars($row['lname']); ?>" />
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-item">
                            <label class="form-label">🖼️ الصورة الشخصية</label>
                            <input name="img" type="file" class="form-control" accept="image/*">
                            <small>يسمح بصيغ JPG, PNG, GIF</small>
                        </div>
                        
                        <div class="form-item">
                            <label class="form-label">🏙️ المدينة <sup class="text-danger">*</sup></label>
                            <select class="form-control" name="city_id" id="city_id">
                                <option value="">-- اختر المدينة --</option>
                                <?php
                                $query_city = mysqli_query($connect, "SELECT * FROM city ORDER BY id DESC");
                                while ($row_city = mysqli_fetch_array($query_city)) {
                                ?>
                                <option value="<?php echo $row_city['id']; ?>" <?php if($row['city_id']==$row_city['id']) echo "selected"; ?>>
                                    <?php echo htmlspecialchars($row_city['name']); ?>
                                </option>
                                <?php } ?>
                            </select>   
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label>الصفة المميزة</label>
                                <select class="form-control" id="special_role" name="special_role" onchange="toggleTitleField()" readonly disabled>
                                    <option value="">-- اختر --</option>
                                    <option value="player" <?php if($row['special_role']=="player") echo "selected"; ?>>لاعب</option>
                                    <option value="referee" <?php if($row['special_role']=="referee") echo "selected"; ?>>حكم</option>
                                    <option value="admin_association" <?php if($row_city['row']=="admin_association") echo "selected"; ?>>إدارة جمعية</option>
                                </select>
                            </div>

                            <div class="col-md-6" id="title_row" >
                                <label>اللقب العالمي</label>
                                <input type="text" id="global_title" name="global_title" class="form-control"
                                       value="<?php echo $row['global_title']; ?>" placeholder="مثال: بطل العالم" disabled readonly>
                            </div>
                        </div>
                                            
                        <div class="form-item">
                            <label class="form-label">📍 العنوان </label>
                            <input name="address" type="text" class="form-control" placeholder="القرية / الشارع / المبنى" value="<?php echo htmlspecialchars($row['address']); ?>" />
                        </div>
                        
                        
                        <div class="form-item">
                            <label class="form-label">📞 رقم الهاتف <sup class="text-danger">*</sup></label>
                            <input name="phone" type="tel" class="form-control" placeholder="05xxxxxxxx" value="<?php echo htmlspecialchars($row['phone']); ?>" />
                        </div>
                        
                        <div class="form-item">
                            <label class="form-label">🔒 كلمة المرور الجديدة</label>
                            <input name="password" type="password" class="form-control" autocomplete="new-password" placeholder="اتركه فارغاً إذا لم تريد التغيير">
                            <small>أدخل كلمة مرور جديدة فقط إذا أردت تغييرها</small>
                        </div>
                        
                        <div class="row g-4 text-center pt-3">
                            <button onclick="save_info(this);" type="button" class="btn-glass-save">
                                💾 حفظ البيانات
                            </button>
                        </div>
                        <div id="response-msg"></div>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</div>

<?php
include "footer.php";
?>
