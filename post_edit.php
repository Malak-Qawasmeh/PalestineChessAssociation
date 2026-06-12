<?php
include "header.php";
	if($_SESSION['account_type']!=1 )
	{
		$return_data['head']="error";
		$return_data['body']="خطا في الجلسة";
		echo json_encode($return_data);
		exit();
	}
?>



<!-- Single Page Header start -->
<div class="container-fluid py-5">

</div>
<!-- Single Page Header End -->


<?php
if(is_numeric($_GET['post_id']))
{
  if($_SESSION['account_type']==1)
    $sql="SELECT * FROM posts WHERE 1 AND posts.deleted_status=0 AND posts.id=$_GET[post_id] ";
  if($_SESSION['account_type']==2)
    $sql="SELECT * FROM posts WHERE 1 AND posts.deleted_status=0 AND posts.id=$_GET[post_id] AND by_user_id=$_SESSION[user_id]";
    
  $query = mysqli_query($connect, $sql);
  if($row = mysqli_fetch_array($query))
  {
    $post_id=$row['id'];
    $title=$row['title'];
    $description=$row['description'];
    $iframe_url=$row['iframe_url'];
    $img=$row['img'];

    $category_id=$row['category_id'];

    $docs=$row['docs'];

  }
  else
  {
    echo "المنشور غير موجود او لا تملك صلاحيات";
  }
}
?>





<script>


function publish_post(element,action,row_id)
{
	var title=$("[name='title']").val();
	if(title.length<3)
	{
		alert('يجب ادخال العنوان ');
		return;
	}

  var description=$("textarea[name='description']").val();
  var iframe_url=$("textarea[name='iframe_url']").val();

  


	
	var category_id=$("[name='category_id'] option:selected ").val();
	if(category_id==0||category_id==''||category_id===undefined)
	{
		alert('يجب تحديد الفئة ');
		return;
	}



  //var pass_data={};
	var pass_data = new FormData();

	pass_data.append('action',action);
	
	pass_data.append('row_id',row_id);
	
	pass_data.append('title',title);
	
  pass_data.append('description',description);
  pass_data.append('iframe_url',iframe_url);


  pass_data.append('img',$("[name='img']")[0].files[0]);/////
  pass_data.append('docs',$("[name='docs']")[0].files[0]);/////


	pass_data.append('category_id',category_id);


  //alert(row_id);


	$.ajax({
		type:"POST",
		url:"post_save.php",
		data:pass_data,
		contentType: false, // NEEDED, DON'T OMIT THIS (requires jQuery 1.6+)
    	processData: false, // NEEDED, DON'T OMIT THIS
		success: function(response) {

			//alert(response);
			response=JSON.parse(response.trim());
		
			if(response.head=="ok")
			{
				//alert(response.body);
				$("#response-msg").css({color:"green",});
				$("#response-msg").text(response.body);	
				setTimeout(function(){ 
					location.reload();
					//alert(response.body);
				}, 2000);
			}
			else if(response.head=="error")
			{
				//alert(response.body);
				$("#response-msg").css({color:"red",});
				$("#response-msg").text(response.body);	
			}

	 	}
	});
		
					


}

</script>







<!-- Contact Start -->
<div class="container-fluid contact py-5">
    <div class="container py-5">
        <div class="p-5 rounded">
            <div class="row g-4" dir="rtl">
                <h6>بيانات المنشور</h6>
                <hr>
                
                
                <div class="col-lg-6">
                        الفئة
                        <select class="form-control py-3 mb-4" name="category_id"  id="category_id" style="" >
                          <?php
                          $query_category = mysqli_query($connect, "SELECT * FROM category WHERE 1 AND del=0 ORDER BY id DESC ");
                          while ($row_category = mysqli_fetch_array($query_category)) {
                          ?>
                          
                          <option value="<?php echo $row_category['id'];?>" <?php if($category_id==$row_category['id'])echo "selected";?>><?php echo $row_category['name'];?></option>
                          <?php
                          }
                        
                        ?>
                        </select>   
                        
عنوان
                        <input type="text" name="title" class="w-100 form-control border-1 py-3 mb-4" placeholder="العنوان" value="<?php echo $title;?>">

                        صورة
                        <input type="file" name="img" class="w-100 form-control border-1 bg-white py-3 mb-4" placeholder="صورة">
                        ملف
                        <input type="file" name="docs" class="w-100 form-control border-1 bg-white py-3 mb-1" placeholder="ملف">
                        <?php
                        if(!empty($docs))
                        {   
                        ?>
                        <div class="mb-4">
                          <a href="DRIVE/<?php echo $docs;?>" >تنزيل الملف</a>
                        </div>
                        
                        <?php
                        }
                        ?>

وصف / تفاصيل
                        <textarea name="description" class="w-100 form-control border-1 mb-4" rows="5" cols="10" placeholder="الوصف"><?php echo $description;?></textarea>
                        نافذة خارجية (اطار)    
                        <textarea direction="ltr" style="text-align:left;" name="iframe_url" class="w-100 form-control border-1 mb-4" rows="5" cols="10" placeholder="url"><?php echo $iframe_url;?></textarea>
                                                


                       
                      <?php
                      if(empty($_GET['post_id']))
                      {   
                      ?>
                        <button onclick="publish_post(this,'insert_post',null)" class="w-100 btn form-control border-secondary py-3 bg-white text-primary " type="submit">نشر</button>
                      <?php
                      }
                      else
                      {
                      ?>  
                        <button onclick="publish_post(this,'update_post',<?php echo $post_id;?>)" class="w-100 btn form-control border-secondary py-3 bg-white text-primary " type="submit">حفظ التعديلات</button>
                       <?php
                       }
                       ?> 
                        <br>
                        <div id="response-msg"></div>

                </div>
                
                <?php
                if(!empty($img))
                {   
                ?>
                <div class="col-lg-6 ">
                    <img src="DRIVE/<?php echo $img;?>" class="img-fluid  rounded"  alt="" alt="">
                </div>
                <?php
                }
                ?>

            </div>
        </div>
    </div>
</div>
<!-- Contact End -->






<?php
include "footer.php";
?>
