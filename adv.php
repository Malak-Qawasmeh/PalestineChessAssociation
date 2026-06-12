

<?php

include "header.php";

if($_SESSION['account_type']!=1)
{
	if(file_exists('../index.php'))echo"<script> window.top.location.href = '../index.php';</script>";
	else if(file_exists('../../index.php')) echo"<script> window.top.location.href = '../../index.php';</script>";
	exit;
}
?>

<div class="container-fluid  py-5">
</div>




<div class="container-fluid py-5">
    <div class="container py-5" dir="rtl">
    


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
		url:"adv_fun.php",
		data:pass_data,
		success: function(response) {

			response=JSON.parse(response.trim());
		
			if(response.head=="ok")
			{
				$(element).parent().parent().fadeOut('slow');
	
			}
			else if(response.head=="error")
			{
				alert(response.body);
			}
			

	 	}
	});
		
					


}

</script>




<?php 
		$sql = "SELECT 
		adv.id,
		adv.img,
		adv.topic
		FROM adv 
		WHERE 1  
		ORDER BY adv.id DESC";
    //echo $sql;
    
    $query = mysqli_query($connect, $sql);
    $rows_num=mysqli_num_rows($query);
    
    if($rows_num<4)
    {
?>
    <br>
    <center>
    <a class="btn btn-primary" style="" href="adv_edit.php?action=add_row" >
		    <span style="float:right;margin-right:10px;" >اضافة اعلان</span>
    </a>
    </center>
  <?php
  }
  ?>

<br>
<table class="table" dir="rtl" style="font-size:0.9em;">
    <tr class="">
    
        <th width="3%"></th>
        <th width="7%">الصورة</th>
        <th width="16%">العنوان</th>

        <th width="1%">تعديل</th>
        <th width="1%">حذف</th>
 
    </tr>
    <?php


    $row_number=0;
    while ($row = mysqli_fetch_array($query)) {
        $id = $row['id'];
        $row_number=$row_number+1;



		    $adv_id=$row['adv_id'];

        

        ?>
        <tr>
            <td><?php echo $row_number; ?></td>
            <td><?php if($row['img']){?><img src="DRIVE/<?php echo $row['img']; ?>" style="width:77px;border-radius:5px;" /><?php }?></td>
            <td><?php echo $row['topic']; ?></td>

            
            <td><a title="تعديل  " href="adv_edit.php?action=edit_row&row_id=<?php echo $id; ?>"><img width=28 src="assets/icons/update.png" title="تعديل البيانات "/> </a></td>
            <td><a onclick="delete_row_fun(this,'cancel_row',<?php echo $id; ?>)" title="حذف " ><img width=28 src="assets/icons/delete.png" title="حذف " /></a></td>

        </tr>
    <?php 
    }
     ?>
</table>




    </div>
</div>
<?php
include "footer.php";
?>
