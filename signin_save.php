
<?php
require "config.php";
$return_data=array();

$phone = mysqli_real_escape_string($connect, $_POST['phone']);
$password = hash("sha256", $_POST['password']);


if ($phone && $password ) 
{

	  $sql="SELECT * FROM users WHERE phone='$phone' AND password='$password' AND deleted_status=0";
    $finder = mysqli_query($connect, $sql) or die("mysql error");

    if (mysqli_num_rows($finder) != 0) 
    {
      while ($row = mysqli_fetch_object($finder)) 
      {
          $user_id = $row->id;
          $phone = $row->phone;
          $password = $row->password;
          $account_type = $row->account_type;
      }
      
        


      unset($_SESSION['user_id']);
      unset($_SESSION['phone']);
      unset($_SESSION['password']);
      unset($_SESSION['account_type']);

	    $_SESSION['user_id'] = $user_id;
	    $_SESSION['phone'] = $phone;
	    $_SESSION['password'] = $password;
	    $_SESSION['account_type'] = $account_type;

	    $return_data["body"]="";
	    $return_data["head"]="ok";
	        
	  }
	  else
	  {
		  $return_data["head"]="error";
		  $return_data["body"]="اسم المستخدم او كلمة المرور غير صحيحة";
	  }
		
  
} 
else 
{
	$return_data["head"]="error";
  $return_data["body"]="الرجاء ادخال اسم المستخدم وكلمة المرور ";
}



echo json_encode($return_data);

//ob_end_flush();









