<?php

	include 'config.php';
	$return_data=array();
	
	if($_SESSION['account_type']!=1 )
	{
		$return_data['head']="error";
		$return_data['body']="خطا في الجلسة";
		echo json_encode($return_data);
		exit();
	}
	
	$by_user_id=$_SESSION['user_id'];
	
	
  function image_upload($datafile)
  {

	  #----------------------------------------------------------
	  $element_name = $datafile['element_name'];
	  $upload_folder_location = $datafile['upload_folder_location'];
	  #----------------------------------------------------------

	  $targetFile = $upload_folder_location .basename($_FILES[$element_name]["name"]);
    
    $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
    
    $new_name=strval(rand())."_image_upload_".strval(time()).".".strval($imageFileType);
    
    $targetFile = $upload_folder_location.$new_name;
    

    if(move_uploaded_file($_FILES[$element_name]["tmp_name"], $targetFile)){
      return $new_name;
    } else {
      return -1;
    }

  }


	
	

	
	if ($_REQUEST['action'] == 'delete') 
	{
		$row_id = intval($_REQUEST['row_id']);

		
		$delete = mysqli_query($connect, "UPDATE `posts` SET deleted_status=1 WHERE id='$row_id'");
		if (!$delete) 
		{	
			$return_data["head"]="error";
			$return_data["body"]="حدث خطا في حذف";
			echo json_encode($return_data);
			exit();
		}
		$ok_msg="تم حذف السجل بنجاح";
		$return_data["head"]="ok";
		$return_data["body"]=$ok_msg;
		echo json_encode($return_data);
		exit();
		
		
	}
	
	
	if ($_REQUEST['action'] == 'send_order') 
	{
		$post_id = intval($_REQUEST['post_id']);

    //-----------------------------------------

    $sql = mysqli_query($connect, "SELECT * FROM orders_list WHERE 1 AND by_user_id=$by_user_id AND post_id=$post_id AND deleted_status=0 AND client_response=0");
    $num = mysqli_num_rows($sql);
    if ($num > 0) 
    {
      $return_data["head"]="error";
      $return_data["body"]="لا يمكنك ارسال طلب لهذا المنشور قبل الرد من الناشر او قبل الغاء الارسال";
      echo json_encode($return_data);
      exit();
    } 
    //-----------------------------------------
    
		$sent_datetime=date("Y-m-d H:i");
		
		$sql="INSERT INTO `orders_list`(`sent_datetime`, `post_id`, `by_user_id`) VALUES ('$sent_datetime',$post_id,$by_user_id) ";
		$query = mysqli_query($connect, $sql);
		if (!$query) 
		{	
			$return_data["head"]="error";
			$return_data["body"]="حدث خطا في الارسال";
			echo json_encode($return_data);
			exit();
		}
		$ok_msg="تم ارسال الطلب بنجاح";
		$return_data["head"]="ok";
		$return_data["body"]=$ok_msg;
		echo json_encode($return_data);
		exit();
		
		
	}
	
	

			
	//---------------------------------------------------------------------

	if ($_POST['action'] == 'insert_post' || $_POST['action'] == 'update_post') 
	{
	
		$title = mysqli_real_escape_string($connect, $_POST['title']);
		if(!empty($title))$title="'$title'";
		else
		{
			$return_data["head"]="error";
			$return_data["body"]="يجب كتابة العنوان";
			echo json_encode($return_data);
			exit();
		}
		
		
		$description = mysqli_real_escape_string($connect, $_POST['description']);
		if(!empty($description))$description="'$description'";
    else $description="NULL";
    
    $iframe_url = mysqli_real_escape_string($connect, $_POST['iframe_url']);
		if(!empty($iframe_url))$iframe_url="'$iframe_url'";
    else $iframe_url="NULL";
    
		

    $img_dst="NULL";
		if (!empty($_FILES['img']['name'])) 
		{
			#---------------------------------------------------------------------------
			$datafile=array();
			$datafile['element_name']='img';
			$datafile['upload_folder_location']="DRIVE/";
			$img_dst=image_upload($datafile);
			#---------------------------------------------------------------------------
			$img_dst_temp=$img_dst;
			$img_dst="'$img_dst'";
			
		}
    
    if($img_dst!="NULL")$img_update="img=$img_dst,";
    

    $docs_dst="NULL";
		if (!empty($_FILES['docs']['name'])) 
		{
			#---------------------------------------------------------------------------
			$datafile=array();
			$datafile['element_name']='docs';
			$datafile['upload_folder_location']="DRIVE/";
			$docs_dst=image_upload($datafile);
			#---------------------------------------------------------------------------
			$docs_dst_temp=$docs_dst;
			$docs_dst="'$docs_dst'";
			
		}
    
    if($docs_dst!="NULL")$docs_update="docs=$docs_dst,";
    





		
		$category_id = intval($_POST['category_id']);



	}

	if ($_POST['action'] == 'insert_post') 
	{

		 $sql="
		 INSERT INTO posts
		        (title,description,iframe_url,img,category_id,docs,by_user_id)
		 VALUES
		        ($title,$description,$iframe_url,$img_dst,$category_id,$docs_dst,$by_user_id)";

		//echo  $insert_sql;

		$insert1 = mysqli_query($connect, $sql);

		

		if ( !$insert1) 
		{
			$return_data["head"]="error";
			$return_data["body"]="حدث خطا في الاضافة";
			echo json_encode($return_data);
			exit();

		}
	
		$ok_msg="تم حفظ السجل بنجاح";
	}



	if ($_POST['action'] == 'update_post') 
	{
		$row_id = intval($_POST['row_id']);

		$sql="UPDATE posts SET 
				title=$title,
				description=$description,
        iframe_url=$iframe_url,
				$img_update
				$docs_update
				category_id=$category_id
				WHERE id=$row_id ";
		//echo $sql;
		//exit;
		
		$update = mysqli_query($connect, $sql);
		
		if (!$update)
		{
			$return_data["head"]="error";
			$return_data["body"]="حدث خطا في حفظ التعديلات";
			echo json_encode($return_data);
			exit();
		   
		}

		$ok_msg="تم تحديث البيانات بنجاح";
	}
	//-----------------------------------------------------------
	
	
	
	$return_data["head"]="ok";
	$return_data["body"]=$ok_msg;
	echo json_encode($return_data);
	exit();











?>

