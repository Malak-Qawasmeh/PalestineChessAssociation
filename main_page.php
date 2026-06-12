<script>
var set_category_id='<?php echo $_GET['category_id'];?>';

function call_page(set_category)
{
  var new_url="index.php?search=yes";//used it in front of index.php
  
  if(set_category!=null)set_category_id=set_category;
	var category_id=set_category_id	;
	//alert(category_id);
	if(category_id!="" && category_id!=null && category_id!==undefined)new_url+="&category_id="+category_id;
	

  var post_title = $('#post_title').val();
  if(post_title!="" && post_title!=null && post_title!==undefined)new_url+="&post_title="+post_title;

  
  
  //alert(new_url);
  
  location.href=new_url;
  
}
</script>

<script>
function handleKeyPress(event) {
  // Check if the pressed key is Enter (key code 13)
  if (event.keyCode === 13) {
    // Execute your function here, for example:
    call_page(null);
  }
}
</script>

<style>
/* CSS خاص بالعرض على شكل صفوف متتالية */
.fruite-item-horizontal {
    transition: all 0.3s ease;
    background: white;
    overflow: hidden;
}

.fruite-item-horizontal:hover {
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    transform: translateY(-2px);
}

/* للتوافق مع الاتجاه RTL */
[dir="rtl"] .rounded-start {
    border-radius: 0 0.25rem 0.25rem 0 !important;
}

[dir="rtl"] .position-absolute {
    left: auto;
    right: 10px;
}

.product-image {
    height: 180px;
    object-fit: cover;
}
</style>

<?php

$post_title = '';
$category_id = '';


if(!empty($_GET['post_title']))
{ 
  $post_title=mysqli_real_escape_string($connect, $_GET['post_title']);
  $where_post_title=" AND posts.title LIKE '%$post_title%' ";
}
if(!empty($_GET['category_id']) && $_GET['category_id']!="all")
{
  $category_id=intval($_GET['category_id']);
  $where_category_id=" AND posts.category_id =$category_id ";
}



?>

<div class="container-fluid fruite py-0">
    <div class="container py-5" dir="rtl">


        <div class="row g-4">
            <div class="col-lg-12">
                <div class="row g-4">
                    <div class="col-xl-12">
                        <div class="input-group w-100 mx-auto d-flex" dir="rtl">
                            <input type="search" class="form-control p-3" placeholder="بحث في الموقع" aria-describedby="search-icon-1" style="border-radius:0 10px 10px 0 !important;" id="post_title" onkeyup="handleKeyPress(event)" value="<?php echo htmlspecialchars($post_title);?>" >
                            <span id="search-icon-1" class="input-group-text p-3" style="border-radius:10px 0px 0px 10px !important;"><i class="fa fa-search"></i></span>
                        </div>
                    </div>
                </div>
                <br>
                <div class="row g-4">
                    <div class="col-lg-3">

                      <div class="tab-class text-center">
                          <div class="col-lg-12">
                              <ul class="nav flex-column text-center mb-5" dir="rtl" style="gap: 10px; max-width: 300px; width:100%;margin: 0 auto;">

                                  <?php
                                  $sql = "SELECT * FROM category WHERE del=0 ORDER BY sort ASC";
                                  $query = mysqli_query($connect, $sql);
                                  while ($row = mysqli_fetch_array($query)) {
                                  ?>
                                  <li class="nav-item w-100" onclick="call_page(<?php echo $row['id']; ?>);">
                                      <a class="d-block py-3 px-4  <?php if($category_id == $row['id']) echo 'active'; ?>" data-bs-toggle="pill"
                                         style="
                                                border-right:4px solid <?php if($category_id == $row['id']) echo 'orange'; else echo  '#222'; ?>;
                                                background:#222;
                                                color:#fff;
                                                transition: all 0.3s ease;
                                                cursor: pointer;
                                                font-weight: 500;
                                                font-size: 16px;

                                                border-radius:33px 0 0 33px;
                                                width: 100%;
                                                letter-spacing: 0.5px;">
                                          <span><?php echo $row['name']; ?></span>
                                      </a>
                                  </li>
                                  <?php } ?>
                              </ul>
                          </div>
                      </div>


                  <style>
                  .nav-item a {
                      box-shadow: 0 2px 8px rgba(0,0,0,0.05);
                  }
                  .nav-item a:hover {
                      transform: translateX(-3px);
                      background: #2c2c2c !important;
                      color: #fff !important;
                      box-shadow: 0 4px 15px rgba(0,0,0,0.15);
                  }
                  .nav-item a.active {
                      background: #1a1a1a !important;
                      color: #fff !important;
                      box-shadow: 0 4px 12px rgba(0,0,0,0.2);
                  }
                  </style>
                    </div>
                    <div class="col-lg-9">

                        <div class="row g-4 justify-content-center">
                          <?php
                            $sql="SELECT 
                                posts.*,
                                category.name as category_name,
                                concat(fname,' ',lname) AS user_name 
                                FROM posts 
                                LEFT JOIN category ON category.id=posts.category_id 
                                LEFT JOIN users ON users.id=posts.by_user_id  
                                WHERE 1 
                                $where_post_title
                                $where_category_id
                                AND posts.deleted_status=0 
                                ";
                                    
                        
                        
                        //echo $sql;
                        
                        $query = mysqli_query($connect, $sql);
                        while($row = mysqli_fetch_array($query))
                        {
                          $desc=$row['description'];
                          $title=$row['title'];

                        ?>
                        
                        <!-- تم التعديل هنا: عرض المنتج على شكل صف أفقي بدلاً من مربع -->
                        <div class="col-12 mb-4">
                            <div class="rounded position-relative fruite-item-horizontal border border-secondary">
                                <div class="row g-0">
                                    <!-- قسم الصورة -->
                                    <div class="col-md-3">
                                        <?php 
                                        if(!empty($row['img']))
                                        {
                                        ?>
                                        <img src="DRIVE/<?php echo $row['img'];?>" class="img-fluid w-100 rounded-start product-image" alt="">
                                        <?php
                                        }
                                        else
                                        {
                                        ?>
                                        <img src="assets/img/empty.png" class="img-fluid w-100 rounded-start product-image" alt="">
                                        <?php
                                        }
                                        ?>
                                        <div class=" bg-secondary px-3 py-1 rounded position-absolute" style="top: 10px;color:#222;"><?php echo $row['category_name'];?></div>
                                    </div>
                                    
                                    <!-- قسم التفاصيل -->
                                    <div class="col-md-9">
                                        <div style="padding:5px;float:left !important;color:gray;font-size:0.9em;text-align:left !important;"><?php echo date("Y M d",strtotime($row['publish_datetime']));?></div>
                                        
                                        <div class="p-4">
                                        
                                            <h5><?php echo $title;?></h5>
                                            
                                            <p class="text-muted">
                                            <?php 
                                            echo mb_strlen($desc) > 155 
                                                ? mb_substr($desc, 0, 155) . '...' 
                                                : $desc; 
                                            ?>
                                            </p>
                                            <div class="d-flex justify-content-between align-items-center flex-wrap">
                                                <p class="text-dark fs-5 fw-bold mb-0"><?php if(!empty($row['docs'])) { ?><a href="../DRIVE/<?php echo $row['docs'];?>">تنزيل</a><?php } ?> </p>
                                                <a href="post_details.php?post_id=<?php echo $row['id'];?>" class="btn border border-secondary rounded-pill px-3 text-primary">
                                                    <i class="fa fa-laptop"></i> تفاصيل
                                                </a>
                                            </div>
                                        </div>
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
            </div>
        </div>
    </div>
</div>
