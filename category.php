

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
    

<br>
<a href="category_edit.php" >
	<div align="right" class="btn btn-primary" >

		<span style="float:right;margin-right:10px;" >اضافة فئة</span>

	</div>
</a>
<br><br>


<table class="table" dir="rtl" style="font-size:0.9em;">
    <tr >
        <th width="9%"></th>


        <th width="60%">اسم الفئة</th>

        <th width="9%">الترتيب</th>
        <th width="9%">تعديل</th>
        <th width="9%">حذف</th>
 
    </tr>
    <?php
    

    	
    
		$sql = "SELECT * FROM category WHERE 1 AND del=0 ORDER BY category.id DESC";

 
    $query = mysqli_query($connect, $sql);
    $row_number=1;
    while ($row = mysqli_fetch_array($query)) {
        $id = $row['id'];


        $row_number=$row_number+1;


		    $category_name=htmlspecialchars($row['name']);
		    $sort=intval($row['sort']);

        ?>
        <tr>
            <td><?php echo $row_number; ?></td>

            

            <td><span style="color:blue"><?php echo $category_name; ?></span></td>
            <td><span style="color:red"><?php echo $sort; ?></span></td>
            

              
            <td><a href="category_edit.php?action=update_form&category_id=<?php echo $id; ?>"><img width=28 src="assets/icons/update.png" title="تعديل البيانات "/></a></td>
            
            
            <td><a href="category_save.php?action=_DELETE_DATA_&category_id=<?php echo $id; ?>" onclick="return confirm('هل تريد بالتأكيد حذف السجل ')"><img width=28 src="assets/icons/delete.png" title="حذف " /></a></td>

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
