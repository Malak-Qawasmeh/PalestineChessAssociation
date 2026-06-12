<?php
include "config.php";

$return_data=array();

if($_SESSION['account_type']!=1)
{
	$return_data["head"]="error";
	$return_data["body"]="لا تملك صلاحيات ";
	echo json_encode($return_data);
	exit();
}

function image_upload($datafile)
{
	$element_name = $datafile['element_name'];
	$upload_folder_location = $datafile['upload_folder_location'];

	$targetFile = $upload_folder_location .basename($_FILES[$element_name]["name"]);
	$imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

	$new_name=rand()."_image_".time().".".$imageFileType;
	$targetFile = $upload_folder_location.$new_name;

	if(move_uploaded_file($_FILES[$element_name]["tmp_name"], $targetFile)){
		return $new_name;
	} else {
		return -1;
	}
}

/* ================= حذف ================= */
if ($_REQUEST['action'] == 'cancel_row') 
{
	$row_id = intval($_REQUEST['row_id']);

	$delete = mysqli_query($connect, "UPDATE users SET deleted_status=1 WHERE id='$row_id'");
	if (!$delete) 
	{	
		$return_data["head"]="error";
		$return_data["body"]="حدث خطا في حذف السجل";
		echo json_encode($return_data);
		exit();
	}

	$return_data["head"]="ok";
	$return_data["body"]="تم حذف السجل بنجاح";
	echo json_encode($return_data);
	exit();
}

/* ================= اضافة + تعديل ================= */
if ($_POST['action'] == 'add_row' || $_POST['action'] == 'edit_row') 
{
	$fname = mysqli_real_escape_string($connect, $_POST['fname']);
	if(!empty($fname)) $fname="'$fname'";
	else{
		$return_data["head"]="error";
		$return_data["body"]="يجب كتابة الاسم الاول";
		echo json_encode($return_data);
		exit();
	}

	$lname = mysqli_real_escape_string($connect, $_POST['lname']);
	if(!empty($lname)) $lname="'$lname'";
	else{
		$return_data["head"]="error";
		$return_data["body"]="يجب كتابة الاسم الاخير";
		echo json_encode($return_data);
		exit();
	}

	$address = mysqli_real_escape_string($connect, $_POST['address']);
	$address = !empty($address) ? "'$address'" : "NULL";

	$phone = mysqli_real_escape_string($connect, $_POST['phone']);
	if(!empty($phone)) $phone="'$phone'";
	else{
		$return_data["head"]="error";
		$return_data["body"]="يجب ادخال رقم الهاتف";
		echo json_encode($return_data);
		exit();
	}

	$city_id = intval($_POST['city_id']);
	$account_type = intval($_POST['account_type']);

	/* ===== الصفة + اللقب ===== */
	$special_role = mysqli_real_escape_string($connect, $_POST['special_role']);
	$special_role = !empty($special_role) ? "'$special_role'" : "NULL";

	$global_title = mysqli_real_escape_string($connect, $_POST['global_title']);
	$global_title = !empty($global_title) ? "'$global_title'" : "NULL";

	// إذا ما في صفة → امسح اللقب
	if($special_role=="NULL"){
		$global_title="NULL";
	}

	/* ===== الصورة ===== */
	$img_dst="NULL";
	$img_update="";

	if (!empty($_FILES['img']['name'])) 
	{
		$datafile=array();
		$datafile['element_name']='img';
		$datafile['upload_folder_location']="DRIVE/";
		$img_dst=image_upload($datafile);

		$img_dst="'$img_dst'";
		$img_update="img=$img_dst,";
	}

	/* ===== كلمة المرور ===== */
	$password = $_POST['password'];
	$password_update="";

	if(!empty($password))
	{
		$password=hash("sha256",$password);
		$password_update="password='$password',";
	}
	else if($_POST['action']=='add_row')
	{
		$return_data["head"]="error";
		$return_data["body"]="يجب ادخال كلمة مرور";
		echo json_encode($return_data);
		exit();
	}
}

/* ================= اضافة ================= */
if ($_POST['action'] == 'add_row') 
{
	$sql = mysqli_query($connect, "SELECT * FROM users WHERE phone=$phone");
	if (mysqli_num_rows($sql) > 0) 
	{
		$return_data["head"]="error";
		$return_data["body"]="رقم الهاتف مستخدم مسبقاً";
		echo json_encode($return_data);
		exit();
	}

	$sql="
	INSERT INTO users 
	(fname,lname,address,phone,img,city_id,account_type,password,special_role,global_title)
	VALUES
	($fname,$lname,$address,$phone,$img_dst,$city_id,$account_type,'$password',$special_role,$global_title)
	";

	$insert = mysqli_query($connect, $sql);

	if (!$insert) 
	{
		$return_data["head"]="error";
		$return_data["body"]="حدث خطأ في الإضافة";
		echo json_encode($return_data);
		exit();
	}

	$ok_msg="تمت الإضافة بنجاح";
}

/* ================= تعديل ================= */
if ($_POST['action'] == 'edit_row') 
{
	$row_id = intval($_POST['row_id']);

	$sql = mysqli_query($connect, "SELECT * FROM users WHERE phone=$phone AND id!=$row_id");
	if (mysqli_num_rows($sql) > 0) 
	{
		$return_data["head"]="error";
		$return_data["body"]="رقم الهاتف مستخدم مسبقاً";
		echo json_encode($return_data);
		exit();
	}

	$sql="UPDATE users SET 
		fname=$fname,
		lname=$lname,
		address=$address,
		phone=$phone,
		$img_update
		$password_update
		city_id=$city_id,
		account_type=$account_type,
		special_role=$special_role,
		global_title=$global_title
		WHERE id=$row_id";

	$update = mysqli_query($connect, $sql);

	if (!$update)
	{
		$return_data["head"]="error";
		$return_data["body"]="حدث خطأ في التعديل";
		echo json_encode($return_data);
		exit();
	}

	$ok_msg="تم التعديل بنجاح";
}

/* ================= النهاية ================= */
$return_data["head"]="ok";
$return_data["body"]=$ok_msg;
echo json_encode($return_data);
exit();
?>
