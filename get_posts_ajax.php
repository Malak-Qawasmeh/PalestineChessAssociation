<?php
require "config.php";

// التحقق من صلاحيات المستخدم
if($_SESSION['account_type'] != 1) {
    echo json_encode(['head' => 'error', 'body' => 'خطا في الجلسة']);
    exit();
}

// استقبال المعاملات
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$category = isset($_GET['category']) ? trim($_GET['category']) : '';
$sort = isset($_GET['sort']) ? trim($_GET['sort']) : '';

// بناء استعلام SQL مع الفلترة والبحث والفرز
$where_conditions = array();
$where_conditions[] = "posts.deleted_status = 0";

// فلتر البحث
if(!empty($search)) {
    $search_escaped = mysqli_real_escape_string($connect, $search);
    $where_conditions[] = "(posts.title LIKE '%$search_escaped%' 
                          OR posts.description LIKE '%$search_escaped%' 
                          OR CONCAT(users.fname, ' ', users.lname) LIKE '%$search_escaped%')";
}

// فلتر الفئة
$category_name = '';
if(!empty($category)) {
    $category_escaped = mysqli_real_escape_string($connect, $category);
    $where_conditions[] = "category_id = '$category_escaped'";
    
    // جلب اسم الفئة للعرض
    $cat_query = mysqli_query($connect, "SELECT name FROM category WHERE id = '$category_escaped'");
    if($cat_row = mysqli_fetch_assoc($cat_query)) {
        $category_name = $cat_row['name'];
    }
}

// بناء جملة WHERE
$where_sql = "";
if(count($where_conditions) > 0) {
    $where_sql = "WHERE " . implode(" AND ", $where_conditions);
}

// ترتيب النتائج
$order_sql = "ORDER BY posts.publish_datetime DESC";
switch($sort) {
    case 'date_asc':
        $order_sql = "ORDER BY posts.publish_datetime ASC";
        break;
    case 'date_desc':
        $order_sql = "ORDER BY posts.publish_datetime DESC";
        break;
    case 'title_asc':
        $order_sql = "ORDER BY posts.title ASC";
        break;
    case 'title_desc':
        $order_sql = "ORDER BY posts.title DESC";
        break;
}

// استعلام SQL الكامل
$sql = "SELECT posts.*, category.name as category_name, 
               CONCAT(users.fname, ' ', users.lname) AS user_name,
               users.fname, users.lname
        FROM posts 
        LEFT JOIN category ON category.id = posts.category_id 
        LEFT JOIN users ON users.id = posts.by_user_id 
        $where_sql 
        $order_sql";

$query = mysqli_query($connect, $sql);
$html = '';
$total_count = 0;

if(!$query) {
    echo json_encode(['head' => 'error', 'body' => 'خطأ في الاستعلام: ' . mysqli_error($connect)]);
    exit();
}

$total_count = mysqli_num_rows($query);
$row_No = 0;

if($total_count > 0) {
    while($row = mysqli_fetch_array($query)) {
        $row_No++;
        $html .= '<tr>';
        $html .= '<td class="text-center align-middle"><span class="fw-bold">' . $row_No . '</span></td>';
        $html .= '<td class="text-center align-middle">';
        $html .= '<span class="post-date" data-date="' . $row['publish_datetime'] . '">';
        $html .= date("Y-m-d",strtotime($row['publish_datetime'])) . '<br><small>' . date("H:i",strtotime($row['publish_datetime'])) . '</small>';
        $html .= '</span>';
        if($_SESSION['account_type'] == 1) {
            $html .= '<br><small class="text-primary"><a href="show_profile.php?user_id=' . $row['by_user_id'] . '">👤 ' . htmlspecialchars($row['user_name']) . '</a></small>';
        }
        $html .= '</td>';
        $html .= '<td class="align-middle"><div class="d-flex align-items-center gap-3">';
        if(!empty($row['img'])) {
            $html .= '<img src="DRIVE/' . htmlspecialchars($row['img']) . '" class="img-fluid rounded" style="width: 60px; height: 60px; object-fit: cover;" alt="">';
        } else {
            $html .= '<div class="bg-secondary rounded d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;"><span>📷</span></div>';
        }
        $html .= '<div><span class="badge bg-info post-category">📂 ' . htmlspecialchars($row['category_name']) . '</span><br>';
        $html .= '<span class="fw-bold post-title">' . htmlspecialchars($row['title']) . '</span>';
        if(!empty($row['content'])) {
            $html .= '<br><small class="text-muted">' . mb_substr(htmlspecialchars($row['content']), 0, 100) . '...</small>';
        }
        $html .= '</div></div></td>';
        $html .= '<td class="text-center align-middle">';
        if(!empty($row['docs']) || !empty($row['iframe_url'])) {
            if(!empty($row['docs']))$html .= '<a href="DRIVE/' . htmlspecialchars($row['docs']) . '" class="btn btn-sm btn-success p-1" target="_blank">📥 تنزيل</a>';
            if(!empty($row['iframe_url']))$html .= '<a href="' . htmlspecialchars($row['iframe_url']) . '" class="btn border p-1" target="_blank">🌐 فتح الرابط</a>';
        } else {
            $html .= '<span class="text-muted">لا يوجد</span>';
        }
        $html .= '</td>';
        $html .= '<td class="text-center align-middle"><a href="post_edit.php?post_id=' . $row['id'] . '"><button class="btn btn-sm btn-outline-primary rounded-circle" style="width:35px;height:35px;">✏️</button></a></td>';
        $html .= '<td class="text-center align-middle"><button onclick="do_fun(this,\'delete\',' . $row['id'] . ');" class="btn btn-sm btn-outline-danger rounded-circle" style="width:35px;height:35px;">🗑️</button></td>';
        $html .= '</tr>';
    }
} else {
    $html .= '<tr><td colspan="6" class="text-center py-5"><div class="alert alert-warning mb-0">🚫 لا توجد منشورات تطابق معايير البحث</div></td></tr>';
}

// إرجاع البيانات بصيغة JSON
echo json_encode([
    'head' => 'ok',
    'html' => $html,
    'total_count' => $total_count,
    'search' => $search,
    'category_name' => $category_name,
    'has_filters' => (!empty($search) || !empty($category) || !empty($sort))
]);
?>
