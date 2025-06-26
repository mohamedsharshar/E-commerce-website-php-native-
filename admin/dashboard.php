<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('location:login.php');
    exit();
}
// إعداد متغيرات العنوان والمسار
$page_title = 'لوحة التحكم';
$breadcrumb = [
    ['title' => 'الرئيسية', 'url' => 'dashboard.php'],
];
?>
<?php include './includes/header.php'; ?>
<?php include './includes/sidebar.php'; ?>
<!-- باقي الكود -->
<!-- باقي الكود -->
<style>
    @media (max-width: 768px) {
        #recent-users{
            display: block !important;
        }
    }
</style>
<div class="content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5><?php echo $page_title; ?></h5>
            <small>
                <?php
                foreach ($breadcrumb as $i => $item) {
                    if ($i > 0) echo ' &gt; ';
                    if (!empty($item['url']) && $i < count($breadcrumb) - 1) {
                        echo '<a href="' . $item['url'] . '" style="color: var(--primary-color); text-decoration: none;">' . $item['title'] . '</a>';
                    } else {
                        echo $item['title'];
                    }
                }
                ?>
            </small>
        </div>
    </div>
    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <div class="card p-3">
                <div>Daily Sales</div>
                <h4 class="mt-2 text-success"><i class="fa fa-arrow-up"></i> $249.95</h4>
                <div class="progress mt-2" style="height: 6px;">
                    <div class="progress-bar bg-success" style="width: 67%"></div>
                </div>
                <small class="text-muted">67%</small>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-3">
                <div>Monthly Sales</div>
                <h4 class="mt-2 text-danger"><i class="fa fa-arrow-down"></i> $2,942.32</h4>
                <div class="progress mt-2" style="height: 6px;">
                    <div class="progress-bar bg-danger" style="width: 36%"></div>
                </div>
                <small class="text-muted">36%</small>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-3">
                <div>Yearly Sales</div>
                <h4 class="mt-2 text-success"><i class="fa fa-arrow-up"></i> $8,638.32</h4>
                <div class="progress mt-2" style="height: 6px;">
                    <div class="progress-bar bg-success" style="width: 80%"></div>
                </div>
                <small class="text-muted">80%</small>
            </div>
        </div>
    </div>
    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <div class="card p-3">
                <div><i class="fab fa-facebook fa-2x text-primary"></i></div>
                <h4 class="mt-2">12,281</h4>
                <span class="text-success">+7.2% Total Likes</span>
                <div class="d-flex justify-content-between mt-2">
                    <small>Target: 35,098</small>
                    <small>Duration: 350</small>
                </div>
                <div class="progress mt-2" style="height: 6px;">
                    <div class="progress-bar bg-info" style="width: 60%"></div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-3">
                <div><i class="fab fa-twitter fa-2x text-info"></i></div>
                <h4 class="mt-2">11,200</h4>
                <span class="text-primary">+6.2% Total Likes</span>
                <div class="d-flex justify-content-between mt-2">
                    <small>Target: 34,185</small>
                    <small>Duration: 800</small>
                </div>
                <div class="progress mt-2" style="height: 6px;">
                    <div class="progress-bar bg-info" style="width: 50%"></div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-3">
                <div><i class="fab fa-google-plus fa-2x text-danger"></i></div>
                <h4 class="mt-2">10,500</h4>
                <span class="text-danger">+5.9% Total Likes</span>
                <div class="d-flex justify-content-between mt-2">
                    <small>Target: 25,998</small>
                    <small>Duration: 900</small>
                </div>
                <div class="progress mt-2" style="height: 6px;">
                    <div class="progress-bar bg-danger" style="width: 40%"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="row g-3">
        <div class="col-12 col-lg-6 mb-3 mb-lg-0">
            <div class="card p-3">
                <div>Rating</div>
                <div class="d-flex align-items-center">
                    <h2 class="mb-0">4.7</h2>
                    <div class="rating-stars ms-2">
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star-half-alt"></i>
                    </div>
                    <span class="ms-auto">0.4</span>
                </div>
                <div class="mt-3">
                    <div class="d-flex align-items-center">
                        <span class="me-2">5</span>
                        <div class="progress flex-grow-1" style="height: 6px;">
                            <div class="progress-bar bg-success" style="width: 80%"></div>
                        </div>
                        <span class="ms-2">384</span>
                    </div>
                    <div class="d-flex align-items-center">
                        <span class="me-2">4</span>
                        <div class="progress flex-grow-1" style="height: 6px;">
                            <div class="progress-bar bg-info" style="width: 60%"></div>
                        </div>
                        <span class="ms-2">145</span>
                    </div>
                    <div class="d-flex align-items-center">
                        <span class="me-2">3</span>
                        <div class="progress flex-grow-1" style="height: 6px;">
                            <div class="progress-bar bg-warning" style="width: 20%"></div>
                        </div>
                        <span class="ms-2">24</span>
                    </div>
                    <div class="d-flex align-items-center">
                        <span class="me-2">2</span>
                        <div class="progress flex-grow-1" style="height: 6px;">
                            <div class="progress-bar bg-danger" style="width: 5%"></div>
                        </div>
                        <span class="ms-2">1</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-lg-6">
            <div class="card p-3 h-100">
                <div>Recent Users</div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex align-items-center flex-wrap flex-md-nowrap">
                        <img src="https://randomuser.me/api/portraits/women/1.jpg" class="user-avatar me-2 mb-2 mb-md-0">
                        <div class="flex-grow-1">
                            <div>Isabella Christensen</div>
                            <small>Lorem Ipsum is simply dummy text of...</small>
                        </div>
                        <span class="badge bg-success me-2">11 MAY 12:56</span>
                        <button class="btn btn-sm approve-btn me-1">Approve</button>
                        <button class="btn btn-sm reject-btn">Reject</button>
                    </li>
                    <li class="list-group-item d-flex align-items-center flex-wrap flex-md-nowrap">
                        <img src="https://randomuser.me/api/portraits/women/2.jpg" class="user-avatar me-2 mb-2 mb-md-0">
                        <div class="flex-grow-1">
                            <div>Mathilde Andersen</div>
                            <small>Lorem Ipsum is simply dummy text of...</small>
                        </div>
                        <span class="badge bg-danger me-2">11 MAY 10:35</span>
                        <button class="btn btn-sm approve-btn me-1">Approve</button>
                        <button class="btn btn-sm reject-btn">Reject</button>
                    </li>
                    <li class="list-group-item d-flex align-items-center flex-wrap flex-md-nowrap">
                        <img src="https://randomuser.me/api/portraits/women/3.jpg" class="user-avatar me-2 mb-2 mb-md-0">
                        <div class="flex-grow-1">
                            <div>Karla Sorensen</div>
                            <small>Lorem Ipsum is simply dummy text of...</small>
                        </div>
                        <span class="badge bg-success me-2">9 MAY 17:38</span>
                        <button class="btn btn-sm approve-btn me-1">Approve</button>
                        <button class="btn btn-sm reject-btn">Reject</button>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
<?php include './includes/footer.php'; ?> 