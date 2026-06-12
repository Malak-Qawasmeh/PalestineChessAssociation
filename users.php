<?php

include "header.php";

if($_SESSION['account_type']!=1)
{
	if(file_exists('../index.php'))echo"<script> window.top.location.href = '../index.php';</script>";
	else if(file_exists('../../index.php')) echo"<script> window.top.location.href = '../../index.php';</script>";
	exit;
}
?>

<div class="container-fluid  py-4"></div>

<div class="container-fluid py-5">
<div class="container py-5" dir="rtl">
        
<?php
$where_account_type="";
if(is_numeric($_GET['account_type']))
{
  $where_account_type=" AND account_type=".intval($_GET['account_type']);  
}
$where_special_role="";
if(!empty($_GET['special_role']))
{
  $where_special_role=" AND special_role='".($_GET['special_role'])."' ";  
}
?>

<script>

function delete_row_fun(element,action,row_id)
{
	var ok=confirm("هل تريد بالتاكيد حذف السجل؟");
	if(!ok)return;
	
	var pass_data={
		'action':action,
		'row_id':row_id,
	}

	$.ajax({
		type:"POST",
		url:"users_fun.php",
		data:pass_data,
		success: function(response) {

			response=JSON.parse(response.trim());
		
			if(response.head=="ok")
			{
				$(element).parent().parent().fadeOut('slow');
			}
			else
			{
				alert(response.body);
			}
	 	}
	});
}

</script>

<br>

<center>
<a class="btn btn-primary" style="background:#fdfdfd;border:1px solid #aaa;" 
href="users_edit.php?action=add_row">
	<span style="float:right;margin-right:10px;">اضافة مستخدم جديد</span>
</a>
</center>
<br>
<a class="btn btn-light" href="?account_type=all">الجميع</a>
<a class="btn btn-light" href="?account_type=1">ادارة الموقع</a>
<a class="btn btn-light" href="?account_type=2">المشتركون</a>


<a class="btn btn-danger" style="margin-right:20px;" href="?special_role=player">لاعبين</a>
<a class="btn btn-danger" style="" href="?special_role=referee">محكمين</a>
<a class="btn btn-danger" style="" href="?special_role=admin_association">أعضاء الهيئة التأسيسية</a>
<br><br>

<table class="table" dir="rtl" style="font-size:0.9em;">
<tr>
    <th>#</th>
    <th>الصورة</th>
    <th>الإسم</th>
    <th>الصفة</th>
    <th>اللقب العالمي</th>
    <th>الهاتف</th>
    <th>نوع الحساب</th>
    <th>المدينة</th>
    <th>العنوان</th>
    <th>تعديل</th>
    <th>حذف</th>
</tr>

<?php

$sql = "SELECT 
users.id,
users.fname,
users.lname,
users.img,
users.phone,
users.address,
users.account_type,
users.special_role,
users.global_title,
city.name as city_name 
FROM users 
LEFT JOIN city ON users.city_id=city.id   
WHERE 1  
$where_account_type
$where_special_role
AND users.deleted_status=0 
ORDER BY users.id DESC";

$query = mysqli_query($connect, $sql);
$row_number=0;

while ($row = mysqli_fetch_array($query)) {
    $id = $row['id'];
    $row_number++;

    // تحويل الصفة
    $role_text="";
    if($row['special_role']){
        $roles = [
            "player"=>"🟢 لاعب",
            "referee"=>"🔵 حكم",
            "admin_association"=>"🟣 إدارة جمعية"
        ];
        $role_text = $roles[$row['special_role']];
    }
?>

<tr>
    <td><?php echo $row_number; ?></td>

    <td>
    <?php if($row['img']){ ?>
        <img src="DRIVE/<?php echo $row['img']; ?>" style="width:70px;border-radius:6px;" />
    <?php } ?>
    </td>

    <td><?php echo $row['fname']." ".$row['lname']; ?></td>

    <td><?php echo $role_text; ?></td>

    <td>
    <?php 
    if($row['special_role'] && $row['global_title']){
        echo "🏆 ".$row['global_title'];
    }
    ?>
    </td>

    <td><?php echo $row['phone']; ?></td>

    <td><?php echo array(1=>"مدير",2=>"مشترك")[$row['account_type']]; ?></td>

    <td><b><?php echo $row['city_name']; ?></b></td>

    <td><?php echo $row['address']; ?></td>

    <td>
        <a href="users_edit.php?action=edit_row&row_id=<?php echo $id; ?>">
            <img width=28 src="assets/icons/update.png" />
        </a>
    </td>

    <td>
        <a onclick="delete_row_fun(this,'cancel_row',<?php echo $id; ?>)">
            <img width=28 src="assets/icons/delete.png" />
        </a>
    </td>

</tr>

<?php } ?>

</table>

</div>
</div>

<?php include "footer.php"; ?>
