<?php
include "header.php";
?>

<?php
$publish_datetime='';
if(is_numeric($_GET['post_id']))
{
  $sql="SELECT posts.*,category.name as category_name,concat(fname,' ',lname) AS user_name FROM posts LEFT JOIN category ON category.id=posts.category_id LEFT JOIN users ON users.id=posts.by_user_id  WHERE 1 AND posts.deleted_status=0 AND posts.id=$_GET[post_id]";
  $query = mysqli_query($connect, $sql);
  if($row = mysqli_fetch_array($query))
  {
    $post_id=$row['id'];
    $publish_datetime=$row['publish_datetime'];
    $title=$row['title'];
    $description=$row['description'];
    $img=$row['img'];

    $category_name=$row['category_name'];
    $post_type=$row['post_type'];
    $docs=$row['docs'];
    $by_user_name=$row['user_name'];
    $by_user_id=$row['by_user_id'];
    $iframe_url = isset($row['iframe_url']) ? $row['iframe_url'] : ''; // رابط iframe من قاعدة البيانات
  }
}
?>

<script>
function send_order(element,post_id)
{
  
  //var pass_data={};
  var pass_data = new FormData();
  pass_data.append('action','send_order');
  pass_data.append('post_id',post_id);
  

  //alert(row_id);


  $.ajax({
    type:"POST",
    url:"order_save.php",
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
        incrementTagValueFirebase('notifications/<?php echo $by_user_id;?>');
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

<!-- Single Page Header start -->
<div class="container-fluid  py-5">
    <h1 class="text-center text-white display-6"></h1>
    
</div>
<!-- Single Page Header End -->

<!-- Single Product Start -->
<div class="container-fluid py-5 mt-5">
    <div class="container py-5">
        <div class="row g-4 mb-5">
            <div class="col-lg-12 col-xl-12" >
                <div class="row g-4" dir="rtl">
                    <div class="col-lg-6" >
                        <div class="border rounded">
                            <a href="#">
                              <?php 
                              if(!empty($row['img']))
                              {
                              ?>
                                <img src="DRIVE/<?php echo $img;?>" class="img-fluid rounded" style="min-height:400px;" alt="Image">
                              <?php
                              }
                              else
                              {
                              ?>
                                <img src="assets/img/empty.png" class="img-fluid rounded" style="min-height:400px;" alt="Image">
                              <?php
                              }
                              ?>
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <h4 class="fw-bold mb-3"><?php echo $title;?></h4>
                        <p class="mb-3">الفئة: <?php echo $category_name;?></p>
                        <h5 class="fw-bold mb-3"><?php if(!empty($row['docs'])) { ?><a href="../DRIVE/<?php echo $row['docs'];?>">تنزيل</a><?php } ?> </h5>
                        <hr>
                        الناشر: 
                        <a href="show_profile.php?user_id=<?php echo $by_user_id;?>"> <?php echo $by_user_name;?> </a>
                        
                        <span style="float:left;dir:ltr;">
                        <?php echo date('Y M d D',strtotime($publish_datetime));?>
                        </span>
                        
                        <hr>
                        <br>
                        
                        <p class="mb-4" style="white-space: pre-line;">
                            <?php echo $description; ?>
                        </p>

                        

                        <hr>
                        <?php
                        if($_SESSION['account_type']==1 )
                        {

                          ?>
                            <a class="btn btn-primary" href="post_edit.php?post_id=<?php echo $post_id;?>">تعديل </a>
                          <?php
                        }
                        ?>
                        
                        

                        
                    </div>
                    
                    
                </div>
            </div>

        </div>
        
        <!-- قسم iframe لعرض الرابط كصفحة -->
        <?php
        //echo "$iframe_url-000000";
        if(!empty($iframe_url))
        {
        ?>
        <div class="row g-4 mt-5">
            <div class="col-12">
                <div class="border rounded p-3 bg-light">
                    <div class="ratio ratio-16x9">
                        <?php if(!empty($iframe_url)): ?>
                            <iframe 
                                src="<?php echo $iframe_url; ?>" 
                                style="width: 100%; height: 500px; border: none; border-radius: 8px;"
                                allowfullscreen
                                loading="lazy"
                                title="محتوى مدمج">
                            </iframe>
                        <?php else: ?>
                            <!-- إذا لم يكن هناك رابط في قاعدة البيانات، يمكنك وضع رابط افتراضي هنا -->
                            <iframe 
                                src="https://livetactics.chessbase.com" 
                                style="width: 100%; height: 500px; border: none; border-radius: 8px;"
                                allowfullscreen
                                loading="lazy"
                                title="محتوى مدمج">
                            </iframe>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php
        }
        ?>
     </div>   
  </div>
</div>

<?php
include "footer.php";
?>
