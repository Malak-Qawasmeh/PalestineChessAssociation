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
<div class="container-fluid page-header py-5">
    <h1 class="text-center text-white display-6">المنشورات</h1>
</div>
<!-- Single Page Header End -->

<br><br>

<script>
function do_fun(element,action,row_id)
{
    if(!confirm("هل تريد بالتاكيد حذف السجل؟")){
        return;
    }
    var pass_data = new FormData();
    pass_data.append('action',action);
    pass_data.append('row_id',row_id);

    $.ajax({
        type:"POST",
        url:"post_save.php",
        data:pass_data,
        contentType: false,
        processData: false,
        success: function(response) {
            response=JSON.parse(response.trim());
            if(response.head=="ok")
            {
                loadPostsData();
            }
            else if(response.head=="error")
            {
                alert(response.body);
            }
        }
    });
}



function updateFilterInfo(data) {
    if(data.total_count > 0) {
        var infoHtml = '<div class="alert alert-info text-center">';
        infoHtml += '<strong>📊 إجمالي المنشورات: ' + data.total_count + '</strong>';
        if(data.search && data.search != '') {
            infoHtml += '<br>🔍 نتائج البحث عن: "<strong>' + escapeHtml(data.search) + '</strong>"';
        }
        if(data.category_name && data.category_name != '') {
            infoHtml += '<br>📁 الفئة: <strong>' + escapeHtml(data.category_name) + '</strong>';
        }
        infoHtml += '</div>';
        $('#filterInfo').html(infoHtml);
        
        if(data.has_filters) {
            $('#clearFiltersBtn').show();
        } else {
            $('#clearFiltersBtn').hide();
        }
    } else {
        $('#filterInfo').html('<div class="alert alert-warning text-center">🚫 لا توجد منشورات تطابق معايير البحث</div>');
        $('#clearFiltersBtn').hide();
    }
}

function escapeHtml(text) {
    if(!text) return '';
    return $('<div>').text(text).html();
}

function applyFilter() {
    loadPostsData();
}

function handleSearchEnter(event) {
    if (event.key === 'Enter') {
        event.preventDefault();
        loadPostsData();
    }
}

function clearAllFilters() {
    $('#searchInput').val('');
    $('#categoryFilter').val('');
    $('#sortBy').val('');
    loadPostsData();
}

// FIX: تأكد من تحميل البيانات بعد أن يصبح DOM جاهزاً
$(document).ready(function() {
    // تأخير بسيط للتأكد من تحميل كل العناصر
    setTimeout(function() {
        loadPostsData();
    }, 100);
});

// FIX: أيضاً عند تحميل الصفحة بالكامل (كحل إضافي)
window.addEventListener('load', function() {
    // إذا لم يتم تحميل البيانات بعد، قم بتحميلها
    if($('#postsTable tbody tr td').length === 1 && $('#postsTable tbody tr td').text().indexOf('جاري تحميل البيانات') !== -1) {
        loadPostsData();
    }
});
</script>


<script>
// FIX: دالة لتحميل البيانات مع التحقق من وجود jQuery
function loadPostsData() {
    if(typeof jQuery === 'undefined') {
        console.log('jQuery not loaded yet, waiting...');
        setTimeout(loadPostsData, 100);
        return;
    }
    
    var search = $('#searchInput').val();
    var category = $('#categoryFilter').val();
    var sort = $('#sortBy').val();
    
    $.ajax({
        type: "GET",
        url: "get_posts_ajax.php",
        data: {
            search: search,
            category: category,
            sort: sort
        },
        dataType: "json",
        beforeSend: function() {
            $('#postsTable tbody').html('<tr><td colspan="6" class="text-center py-5"><div class="spinner-border text-primary" role="status"></div><br>جاري تحميل البيانات...</td></tr>');
        },
        success: function(data) {
            if(data.head == "ok") {
                $('#postsTable tbody').html(data.html);
                updateFilterInfo(data);
            } else {
                $('#postsTable tbody').html('<tr><td colspan="6" class="text-center py-5"><div class="alert alert-danger mb-0">' + data.body + '</div></td></tr>');
            }
        },
        error: function(xhr, status, error) {
            $('#postsTable tbody').html('<tr><td colspan="6" class="text-center py-5"><div class="alert alert-danger mb-0">خطأ: ' + error + '</div></td></tr>');
        }
    });
}

// تأكد من تحميل الصفحة بشكل كامل
if(document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', function() {
        loadPostsData();
    });
} else {
    loadPostsData();
}
</script>
<!-- Cart Page Start -->
<div class="container-fluid py-1">
    <div class="container py-1" dir="rtl">
        
        <!-- أزرار الإضافة والفئات -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <a href="post_edit.php" class="btn btn-primary border-2 border-secondary py-2 px-3 rounded-pill">
                        <span>➕ اضافة منشور</span>
                    </a>
                    <a href="category.php" class="btn btn-warning border-2 border-secondary py-2 px-3 rounded-pill">
                        <span>📁 الفئات</span>
                    </a>
                </div>
            </div>
        </div>
        
        <!-- فلتر البحث والفرز - AJAX Method -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="bg-light p-4 rounded shadow-sm">
                    <h5 class="mb-3 text-center">🔍 بحث وتصفية المنشورات</h5>
                    <div class="row g-3">
                        <div class="col-md-5">
                            <label class="form-label fw-bold">بحث بالاسم أو العنوان:</label>
                            <input type="text" name="search" id="searchInput" class="form-control" 
                                   placeholder="اكتب عنوان المنشور ثم اضغط Enter..." 
                                   onkeypress="handleSearchEnter(event)">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold">فلتر حسب الفئة:</label>
                            <select name="category" id="categoryFilter" class="form-select" onchange="applyFilter()">
                                <option value="">📋 جميع الفئات</option>
                                <?php
                                $cat_sql = "SELECT * FROM category WHERE del=0 ORDER BY name";
                                $cat_query = mysqli_query($connect, $cat_sql);
                                while($cat_row = mysqli_fetch_array($cat_query)) {
                                    echo '<option value="' . htmlspecialchars($cat_row['id']) . '">' . htmlspecialchars($cat_row['name']) . '</option>';
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">ترتيب حسب:</label>
                            <select name="sort" id="sortBy" class="form-select" onchange="applyFilter()">
                                <option value="">🔄 بدون ترتيب</option>
                                <option value="date_desc">📅 الأحدث أولاً</option>
                                <option value="date_asc">📅 الأقدم أولاً</option>
                                <option value="title_asc">🔤 الاسم (أ-ي)</option>
                                <option value="title_desc">🔤 الاسم (ي-أ)</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="table-responsive" dir="rtl">
            <table class="table table-hover table-bordered" dir="rtl" id="postsTable">
                <thead class="table-dark">
                    <tr>
                        <th class="text-center" scope="col" width="5%">#</th>
                        <th class="text-center" scope="col" width="15%">وقت النشر</th>
                        <th scope="col" width="50%">المنشور</th>
                        <th class="text-center" scope="col" width="10%">مرفقات/روابط</th>
                        <th class="text-center" scope="col" width="5%">تعديل</th>
                        <th class="text-center" scope="col" width="5%">حذف</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- FIX: عرض مؤشر تحميل في البداية -->
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">جاري التحميل...</span>
                            </div>
                            <br>جاري تحميل البيانات...
                        </td>
                    </tr>
                </tbody>
             </table>
        </div>
        
        <div class="row mt-3" id="filterInfo">
        </div>
        
        <div class="row mt-2" id="clearFiltersBtn" style="display: none;">
            <div class="col-12 text-center">
                <button onclick="clearAllFilters()" class="btn btn-secondary btn-sm">
                    🗑️ مسح جميع الفلاتر
                </button>
            </div>
        </div>
        
    </div>
</div>

<?php
include "footer.php";
?>
