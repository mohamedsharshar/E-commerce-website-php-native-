<?php
include '../config.php';
include 'includes/header.php';
include 'includes/sidebar.php';

// إجمالي المبيعات
$total_sales = 0;
$res = mysqli_query($conn, "SELECT SUM(total) as total_sales FROM orders WHERE status='تم التسليم'");
if ($row = mysqli_fetch_assoc($res)) {
    $total_sales = $row['total_sales'] ?? 0;
}
// عدد الطلبات
$res = mysqli_query($conn, "SELECT COUNT(*) as order_count FROM orders");
$order_count = ($row = mysqli_fetch_assoc($res)) ? $row['order_count'] : 0;
// عدد المنتجات المباعة
$res = mysqli_query($conn, "SELECT SUM(quantity) as total_products FROM order_items");
$total_products = ($row = mysqli_fetch_assoc($res)) ? $row['total_products'] : 0;
// أحدث 10 طلبات
$recent_orders = mysqli_query($conn, "SELECT o.*, u.name AS customer_name FROM orders o LEFT JOIN users u ON o.user_id = u.id ORDER BY o.id DESC LIMIT 10");
?>
<div class="content">
    <div class="container-fluid">
        <h2 class="mb-4"><i class="fa fa-chart-bar"></i> تقارير المبيعات</h2>
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card text-center">
                    <div class="card-body">
                        <h5 class="card-title">إجمالي المبيعات</h5>
                        <p class="display-6 text-success">
                            <?= number_format($total_sales, 2) ?> ج.م
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-center">
                    <div class="card-body">
                        <h5 class="card-title">عدد الطلبات</h5>
                        <p class="display-6 text-primary">
                            <?= $order_count ?>
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-center">
                    <div class="card-body">
                        <h5 class="card-title">عدد المنتجات المباعة</h5>
                        <p class="display-6 text-warning">
                            <?= $total_products ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <h5 class="mb-3">أحدث الطلبات</h5>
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
                        <?php while($row = mysqli_fetch_assoc($recent_orders)): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= htmlspecialchars($row['customer_name'] ?? '-') ?></td>
                            <td><?= number_format($row['total'], 2) ?> ج.م</td>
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
<?php include 'includes/footer.php'; ?>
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