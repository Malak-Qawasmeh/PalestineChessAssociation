

<?php

include "header.php";


if($_SESSION['account_type']!=1)
{
	if(file_exists('../index.php'))echo"<script> window.top.location.href = '../index.php';</script>";
	else if(file_exists('../../index.php')) echo"<script> window.top.location.href = '../../index.php';</script>";
	exit;
}
?>
<!-- Single Page Header start -->
<div class="container-fluid  py-5">
</div>
<!-- Single Page Header End -->


<!-- Checkout Page Start -->
<div class="container-fluid py-5">
    <div class="container py-5" dir="rtl">
    
        
        
<?php



$name="";


$action_function="new";

if (isset($_REQUEST['action']) && $_REQUEST['action'] == 'update_form') {

   if (isset($_SERVER['HTTP_REFERER'])) 
   {
		$action_function="update";

		$category_id=$_GET['category_id'];

		$sql="SELECT * FROM category WHERE 1 AND category.id=$category_id";  
		   
		//echo $sql;

		$query=mysqli_query($connect,$sql);
		$row = mysqli_fetch_array($query);



		$name=htmlspecialchars($row['name']);
		
		$sort=intval($row['sort']);



			

   
	} 
	else 
	{
	    die("error request");
	}
}


?>

<form method="POST" action="category_save.php" enctype="multipart/form-data">

   <table class="custom-table" dir="rtl" >

        
        <tr>
            <td width=25%>اسم الفئة</td>
            <td><input class="form-control" style="width:260px;" type="text" name="name" required="required" value='<?php echo $name; ?>' required/></td>
        </tr>
        <tr>
            <td width=25%>ترتيب العرض</td>
            <td><input class="form-control" style="width:260px;" type="number" name="sort" required="required" value='<?php echo $sort; ?>' required/></td>
        </tr>
        

        <tr>
            <td></td>
            
			<?php 
		    if($action_function=="update")
		    {
		    ?>
		    
		    	<input type='hidden' name='category_id' value='<?php echo $category_id;?>' />
		    	<td><input type='submit' class="btn btn-success" name='_SAVE_UPDATE_BTN_' value='تعديل'/></td>				    
		    <?php
		    }
		    else if($action_function=="new")
		    {
		    ?>							    
					    
            	<td><input type='submit' class="btn btn-primary" name='_SAVE_UPDATE_BTN_' value='حفظ' /></td>
            	
		    <?php
		    }
		    ?>                    	
        </tr>
        
        
        
    </table>
</form>

        


    </div>
</div>
<?php
include "footer.php";
?>
