<?php

include "header.php";

if($_SESSION['account_type']!=1)
{
	if(file_exists('../index.php'))echo"<script> window.top.location.href = '../index.php';</script>";
	else if(file_exists('../../index.php')) echo"<script> window.top.location.href = '../../index.php';</script>";
	exit;
}
?>

<div class="container-fluid py-5">
<div class="container py-5" dir="rtl">

<script>

function toggleTitleField() {
    var role = $("#special_role").val();
    if(role !== "") {
        $("#title_row").fadeIn();
    } else {
        $("#title_row").fadeOut();
        $("#global_title").val('');
    }
}

$(document).ready(function(){
    toggleTitleField();
});

function run_controller(element,action)
{
	var fname=$("[name='fname']").val();
    var lname=$("[name='lname']").val();
    var address=$("[name='address']").val();
    var phone=$("[name='phone']").val();
	var account_type=$("[name='account_type']").val();
	var city_id=$("[name='city_id']").val();

    var special_role = $("#special_role").val();
    var global_title = $("#global_title").val();

	if(fname=='' || lname=='' || fname.length<3 || lname.length<3)
	{
		alert('يجب ادخال الاسم الاول والاخير بشكل صحيح');
		return;
	}
	
	if(!city_id)
	{
		alert('يجب تحديد مكان الاقامة');
		return;
	}

    if(special_role !== "" && global_title.trim() == "") {
        alert("يجب إدخال اللقب العالمي");
        return;
    }

	var password=$("#password").val();

	var pass_data = new FormData();
	pass_data.append('action',action);
	pass_data.append('fname',fname);
    pass_data.append('lname',lname);
    pass_data.append('address',address);
    pass_data.append('phone',phone);
    pass_data.append('img',$("[name='img']")[0].files[0]);
	pass_data.append('account_type',account_type);
	pass_data.append('city_id',city_id);
	pass_data.append('password',password);
    pass_data.append('special_role', special_role);
    pass_data.append('global_title', global_title);

	if(action=='edit_row')
	{
		var row_id=$("#row_id").val();
		pass_data.append('row_id',row_id);
	}

	$.ajax({
		type:"POST",
		url:"users_fun.php",
		data:pass_data,
		contentType: false,
    	processData: false,
		success: function(response) {

			response=JSON.parse(response.trim());
		
			if(response.head=="ok")
			{
				$("#response-msg").html("<span style='color:green'>"+response.body+"</span>");
				setTimeout(function(){ 
					if(action=='add_row')window.history.back();
					else location.reload(); 
				}, 1500);
			}
			else
			{
				$("#response-msg").html("<span style='color:red'>"+response.body+"</span>");
			}
	 	}
	});
}

</script>

<?php

$action_function="add_row";

$special_role = "";
$global_title = "";

if ($_GET['action'] == 'edit_row' || $_GET['action'] == 'view_data') {

	if (isset($_SERVER['HTTP_REFERER'])) 
	{
		$row_id = intval($_GET['row_id']);
		$sql="SELECT * FROM users WHERE id='$row_id'";
		$query = mysqli_query($connect, $sql);
		$row = mysqli_fetch_array($query);

		$fname = htmlspecialchars($row['fname']);
		$lname = $row['lname'];
		$address = $row['address'];
		$phone = $row['phone'];
		$city_id = $row['city_id'];
        $account_type=$row['account_type'];

        $special_role = $row['special_role'];
        $global_title = $row['global_title'];

		$img=htmlspecialchars($row['img']);
		$src="DRIVE/$img";

		if(!file_exists($src) || is_dir($src))
		{
			$src='assets/img/empty.png';
		}
	} 
	else {
		die("error request");
	}
}

if ($_GET['action'] == 'edit_row') 
{
	$action_function="edit_row";
}
?>
<br><br><br><br>
<!-- ====== CARD ====== -->
<div class="card shadow-lg p-4" style="max-width:750px;margin:auto;border-radius:20px;">

    <h4 class="text-center mb-4">
        <?php echo ($action_function=="edit_row") ? "✏️ تعديل مستخدم" : "➕ اضافة مستخدم"; ?>
    </h4>

    <!-- صورة + نوع الحساب -->
    <div class="row mb-4 align-items-center">
        <div class="col-md-6">
            <label>نوع الحساب</label>
            <select class="form-control" name="account_type">
                <option value="1" <?php if($account_type == 1)echo "selected";?>>مدير</option>
                <option value="2" <?php if($account_type == 2)echo "selected";?>>مشترك</option>
            </select>
        </div>

        <div class="col-md-6 text-center">
            <label>الصورة</label><br>
            <input type="file" name="img" class="form-control mb-2" />
            <img src="<?php echo $src; ?>" 
                 style="width:100px;height:100px;border-radius:50%;object-fit:cover;border:3px solid #ddd;">
        </div>
    </div>

    <!-- الاسم -->
    <div class="row mb-3">
        <div class="col-md-6">
            <label>الاسم الاول</label>
            <input type="text" name="fname" class="form-control" value="<?php echo $fname; ?>">
        </div>

        <div class="col-md-6">
            <label>الاسم الاخير</label>
            <input type="text" name="lname" class="form-control" value="<?php echo $lname; ?>">
        </div>
    </div>

    <!-- الهاتف + المدينة -->
    <div class="row mb-3">
        <div class="col-md-6">
            <label>رقم الهاتف</label>
            <input type="text" name="phone" class="form-control" value="<?php echo $phone; ?>">
        </div>

        <div class="col-md-6">
            <label>المدينة</label>
            <select class="form-control" name="city_id">
                <option></option>
                <?php
                $query_city = mysqli_query($connect, "SELECT * FROM city ORDER BY id DESC ");
                while ($row_city = mysqli_fetch_array($query_city)) {
                ?>
                <option value="<?php echo $row_city['id'];?>" <?php if($city_id==$row_city['id'])echo "selected";?>>
                    <?php echo $row_city['name'];?>
                </option>
                <?php } ?>
            </select>
        </div>
    </div>

    <!-- العنوان -->
    <div class="mb-3">
        <label>العنوان</label>
        <input type="text" name="address" class="form-control" value="<?php echo $address; ?>">
    </div>

    <!-- الصفة + اللقب -->
    <div class="row mb-3">
        <div class="col-md-6">
            <label>الصفة المميزة</label>
            <select class="form-control" id="special_role" name="special_role" onchange="toggleTitleField()">
                <option value="">-- اختر --</option>
                <option value="player" <?php if($special_role=="player") echo "selected"; ?>>لاعب</option>
                <option value="referee" <?php if($special_role=="referee") echo "selected"; ?>>حكم</option>
                <option value="admin_association" <?php if($special_role=="admin_association") echo "selected"; ?>>إدارة جمعية</option>
            </select>
        </div>

        <div class="col-md-6" id="title_row" style="<?php if($action_function=="edit_row" && !empty($special_role)) echo ''; else echo 'display:none;'; ?>">
            <label>اللقب العالمي</label>
            <input type="text" id="global_title" name="global_title" class="form-control"
                   value="<?php echo $global_title; ?>" placeholder="مثال: بطل العالم">
        </div>
    </div>

    <!-- كلمة المرور -->
    <div class="mb-3">
        <label>كلمة المرور</label>
        <input type="password" id="password" class="form-control">
    </div>

    <!-- زر -->
    <div class="text-center mt-4">
        <?php if($action_function=="edit_row"){ ?>
            <input type="hidden" id="row_id" value="<?php echo $row_id;?>">
            <button class="btn btn-success px-5" onclick="run_controller(this,'edit_row');">
                💾 حفظ
            </button>
        <?php } else { ?>
            <button class="btn btn-primary px-5" onclick="run_controller(this,'add_row');">
                ➕ اضافة
            </button>
        <?php } ?>
    </div>

    <div class="text-center mt-3">
        <div id="response-msg"></div>
    </div>

</div>

</div>
</div>

<?php include "footer.php"; ?>
