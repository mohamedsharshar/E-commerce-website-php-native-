<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('location:login.php');
    exit();
}
require_once '../config.php';

$page_title = 'لوحة التحكم';
$breadcrumb = [
    ['title' => 'الرئيسية', 'url' => 'dashboard.php'],
];

include '../config.php';
include 'includes/header.php';
include 'includes/sidebar.php';

$res = mysqli_query($conn, "SELECT COUNT(*) as c FROM orders");
$total_orders = ($row = mysqli_fetch_assoc($res)) ? $row['c'] : 0;
$statuses = ['جديد','قيد المعالجة','تم الشحن','تم التسليم','ملغي'];
$status_counts = [];
foreach ($statuses as $status) {
    $res = mysqli_query($conn, "SELECT COUNT(*) as c FROM orders WHERE status='$status'");
    $status_counts[$status] = ($row = mysqli_fetch_assoc($res)) ? $row['c'] : 0;
}
$res = mysqli_query($conn, "SELECT SUM(total) as s FROM orders WHERE status IN ('مكتمل','تم الشحن')");
$total_sales = ($row = mysqli_fetch_assoc($res)) ? ($row['s'] ?? 0) : 0;
$res = mysqli_query($conn, "SELECT COUNT(*) as c FROM products");
$total_products = ($row = mysqli_fetch_assoc($res)) ? $row['c'] : 0;
$res = mysqli_query($conn, "SELECT COUNT(*) as c FROM users");
$total_users = ($row = mysqli_fetch_assoc($res)) ? $row['c'] : 0;
$res = mysqli_query($conn, "SELECT COUNT(*) as c FROM coupons WHERE status=1");
$total_coupons = ($row = mysqli_fetch_assoc($res)) ? $row['c'] : 0;
$res = mysqli_query($conn, "SELECT COUNT(*) as c FROM reviews");
$total_reviews = ($row = mysqli_fetch_assoc($res)) ? $row['c'] : 0;
$res = mysqli_query($conn, "SELECT COUNT(*) as c FROM brands");
$total_brands = ($row = mysqli_fetch_assoc($res)) ? $row['c'] : 0;
$res = mysqli_query($conn, "SELECT COUNT(*) as c FROM categories");
$total_categories = ($row = mysqli_fetch_assoc($res)) ? $row['c'] : 0;
$recent_orders = mysqli_query($conn, "SELECT o.*, u.name AS customer_name FROM orders o LEFT JOIN users u ON o.user_id = u.id ORDER BY o.id DESC LIMIT 7");
$sales_months = [];
$sales_values = [];
for($i=5;$i>=0;$i--){
    $month = date('Y-m', strtotime("-$i month"));
    $label = date('Y-m', strtotime("-$i month"));
    $res = mysqli_query($conn, "SELECT SUM(total) as s FROM orders WHERE DATE_FORMAT(order_date,'%Y-%m')='$month' AND status IN ('مكتمل','تم الشحن')");
    $sales = ($row = mysqli_fetch_assoc($res)) ? ($row['s'] ?? 0) : 0;
    $sales_months[] = $label;
    $sales_values[] = $sales;
}
?>
<div class="content">
    <div class="container-fluid">
        <h2 class="mb-4"><i class="fa fa-tachometer-alt"></i> لوحة التحكم</h2>
        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="card text-center shadow-sm">
                    <div class="card-body">
                        <h6 class="text-secondary">إجمالي الطلبات</h6>
                        <div class="display-6 text-primary"><?= $total_orders ?></div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center shadow-sm">
                    <div class="card-body">
                        <h6 class="text-secondary">إجمالي المبيعات</h6>
                        <div class="display-6 text-success"><?= number_format($total_sales,2) ?> ج.م</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center shadow-sm">
                    <div class="card-body">
                        <h6 class="text-secondary">عدد المنتجات</h6>
                        <div class="display-6 text-warning"><?= $total_products ?></div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center shadow-sm">
                    <div class="card-body">
                        <h6 class="text-secondary">عدد المستخدمين</h6>
                        <div class="display-6 text-info"><?= $total_users ?></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row g-3 mb-4">
            <div class="col-md-2">
                <div class="card text-center">
                    <div class="card-body">
                        <h6 class="text-secondary">الكوبونات الفعالة</h6>
                        <div class="h4 text-success"><?= $total_coupons ?></div>
                    </div>
                </div>
            </div>
            <div class="col-md-2">
                <div class="card text-center">
                    <div class="card-body">
                        <h6 class="text-secondary">عدد التقييمات</h6>
                        <div class="h4 text-warning"><?= $total_reviews ?></div>
                    </div>
                </div>
            </div>
            <div class="col-md-2">
                <div class="card text-center">
                    <div class="card-body">
                        <h6 class="text-secondary">عدد الماركات</h6>
                        <div class="h4 text-primary"><?= $total_brands ?></div>
                    </div>
                </div>
            </div>
            <div class="col-md-2">
                <div class="card text-center">
                    <div class="card-body">
                        <h6 class="text-secondary">عدد التصنيفات</h6>
                        <div class="h4 text-info"><?= $total_categories ?></div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-center">
                    <div class="card-body">
                        <h6 class="text-secondary">الطلبات حسب الحالة</h6>
                        <?php foreach($statuses as $s): ?>
                            <span class="badge bg-secondary mb-1"> <?= $s ?>: <?= $status_counts[$s] ?> </span>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h6 class="mb-3">حالات الطلبات</h6>
                        <div style="max-width:320px;margin:auto;">
                            <canvas id="ordersStatusChart" height="100"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h6 class="mb-3">المبيعات آخر 6 شهور</h6>
                        <canvas id="salesChart" height="120"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="card mb-4">
            <div class="card-body">
                <h6 class="mb-3">أحدث الطلبات</h6>
                <div class="table-responsive">
                <table class="table table-bordered table-hover text-center custom-table">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>اسم العميل</th>
                            <th>الإجمالي</th>
                            <th>الحالة</th>
                            <th>تاريخ الطلب</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i=1; while($row = mysqli_fetch_assoc($recent_orders)): ?>
                        <tr>
                            <td><?= $i++ ?></td>
                            <td><?= htmlspecialchars($row['customer_name'] ?? '-') ?></td>
                            <td><?= number_format($row['total'],2) ?> ج.م</td>
                            <td><?= htmlspecialchars($row['status']) ?></td>
                            <td><?= $row['order_date'] ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- jQuery & Chart.js -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
$(function(){
    var ctx1 = document.getElementById('ordersStatusChart').getContext('2d');
    new Chart(ctx1, {
        type: 'doughnut',
        data: {
            labels: <?= json_encode(array_values($statuses)) ?>,
            datasets: [{
                data: <?= json_encode(array_values($status_counts)) ?>,
                backgroundColor: ['#1DD1A1','#3B82F6','#F59E42','#38A169','#E53E3E'],
            }]
        },
        options: {responsive:true, plugins:{legend:{position:'bottom'}}}
    });
    var ctx2 = document.getElementById('salesChart').getContext('2d');
    new Chart(ctx2, {
        type: 'line',
        data: {
            labels: <?= json_encode($sales_months) ?>,
            datasets: [{
                label: 'المبيعات (ج.م)',
                data: <?= json_encode($sales_values) ?>,
                borderColor: '#3B82F6',
                backgroundColor: 'rgba(59,130,246,0.1)',
                tension: 0.3,
                fill: true
            }]
        },
        options: {responsive:true, plugins:{legend:{display:false}}}
    });
});
</script>
<script>
$(document).ready(function(){
    function applyCustomTableDark(){
        $('.custom-table').css({
            'background':'#23272f',
            'color':'#e2e8f0',
            'border-color':'#444'
        });
        $('.custom-table th').css({
            'background':'#1DD1A1',
            'color':'#fff',
            'border-color':'#444'
        });
        $('.custom-table td').css({
            'color':'#e2e8f0',
            'border-color':'#444'
        });
        $('.custom-table tbody tr:nth-child(even)').css('background','#23272f');
        $('.custom-table tbody tr:hover').css('background','#333');
    }
    function removeCustomTableDark(){
        $('.custom-table').css({
            'background':'',
            'color':'',
            'border-color':''
        });
        $('.custom-table th').css({
            'background':'',
            'color':'',
            'border-color':''
        });
        $('.custom-table td').css({
            'color':'',
            'border-color':''
        });
        $('.custom-table tbody tr:nth-child(even)').css('background','');
        $('.custom-table tbody tr:hover').css('background','');
    }
    if(localStorage.getItem('darkmode')==='on') applyCustomTableDark();
    window.enableDark = (function(orig){
        return function(){ orig && orig(); applyCustomTableDark(); };
    })(window.enableDark);
    window.disableDark = (function(orig){
        return function(){ orig && orig(); removeCustomTableDark(); };
    })(window.disableDark);
});
</script>
<?php include 'includes/footer.php'; ?> 