<?php require_once 'includes/header.php'; ?>

<?php

$isAdmin = isAdmin();
$userCategory = (int)$_SESSION['userCategory'];

// Total unique items (product types)
$categoryFilter = (!$isAdmin && $userCategory > 0) ? " AND product.categories_id = $userCategory" : "";

$totalItemsSql = "SELECT COUNT(*) as cnt FROM product WHERE status = 1$categoryFilter";
$totalItemsRow = $connect->query($totalItemsSql)->fetch_assoc();
$totalItems = $totalItemsRow['cnt'];

// Total units in stock
$totalUnitsSql = "SELECT SUM(quantity) as total FROM product WHERE status = 1$categoryFilter";
$totalUnitsRow = $connect->query($totalUnitsSql)->fetch_assoc();
$totalUnits = (int)($totalUnitsRow['total'] ?? 0);

// Low stock: quantity < 20% of max_quantity but >= 5%
$lowStockSql = "SELECT COUNT(*) as cnt FROM product WHERE status = 1 AND max_quantity > 0
	AND quantity < (max_quantity * 0.20) AND quantity >= (max_quantity * 0.05)$categoryFilter";
$lowStockRow = $connect->query($lowStockSql)->fetch_assoc();
$lowStock = $lowStockRow['cnt'];

// Critical stock: quantity < 5% of max_quantity
$criticalSql = "SELECT COUNT(*) as cnt FROM product WHERE status = 1 AND max_quantity > 0
	AND quantity < (max_quantity * 0.05)$categoryFilter";
$criticalRow = $connect->query($criticalSql)->fetch_assoc();
$criticalStock = $criticalRow['cnt'];

// Recent activity log (last 10)
$recentSql = "SELECT activity_log.action_type, activity_log.quantity, activity_log.product_name,
	activity_log.log_date, users.username
	FROM activity_log
	INNER JOIN users ON activity_log.user_id = users.user_id
	ORDER BY activity_log.log_id DESC LIMIT 10";
$recentResult = $connect->query($recentSql);

$connect->close();
?>

<style type="text/css">
    .stat-card {
        display: block;
        text-decoration: none !important;
        border-radius: 6px;
        padding: 18px 20px;
        margin-bottom: 20px;
        color: white !important;
        box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        transition: transform 0.15s;
    }
    .stat-card:hover { transform: translateY(-2px); box-shadow: 0 4px 14px rgba(0,0,0,0.2); }
    .stat-card .stat-number { font-size: 2.4em; font-weight: bold; line-height: 1; }
    .stat-card .stat-label  { font-size: 0.95em; margin-top: 4px; opacity: 0.9; }
    .stat-bg-green  { background: #27ae60; }
    .stat-bg-blue   { background: #2980b9; }
    .stat-bg-orange { background: #e67e22; }
    .stat-bg-red    { background: #c0392b; }
    .activity-dot-deduct { color: #c0392b; }
    .activity-dot-add    { color: #27ae60; }
    .date-card {
        background: #34495e;
        color: white;
        border-radius: 6px;
        padding: 16px;
        text-align: center;
        margin-bottom: 20px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.15);
    }
    .date-card .day-num { font-size: 3em; font-weight: bold; line-height: 1; }
    .date-card .day-text { font-size: 1em; opacity: 0.85; }
</style>

<div class="row" style="margin-top:10px;">

    <!-- Stats row -->
    <div class="col-md-3 col-sm-6">
        <a href="product.php" class="stat-card stat-bg-blue">
            <div class="stat-number"><?php echo $totalItems; ?></div>
            <div class="stat-label"><i class="glyphicon glyphicon-list"></i> Total Items</div>
        </a>
    </div>

    <div class="col-md-3 col-sm-6">
        <a href="product.php" class="stat-card stat-bg-green">
            <div class="stat-number"><?php echo number_format($totalUnits); ?></div>
            <div class="stat-label"><i class="glyphicon glyphicon-stats"></i> Total Units in Stock</div>
        </a>
    </div>

    <div class="col-md-3 col-sm-6">
        <a href="lowstock.php" class="stat-card stat-bg-orange">
            <div class="stat-number"><?php echo $lowStock; ?></div>
            <div class="stat-label"><i class="glyphicon glyphicon-warning-sign"></i> Low Stock Items</div>
        </a>
    </div>

    <div class="col-md-3 col-sm-6">
        <a href="lowstock.php?filter=critical" class="stat-card stat-bg-red">
            <div class="stat-number"><?php echo $criticalStock; ?></div>
            <div class="stat-label"><i class="glyphicon glyphicon-exclamation-sign"></i> Critically Low</div>
        </a>
    </div>

</div>

<div class="row">

    <!-- Date card -->
    <div class="col-md-2 col-sm-4">
        <div class="date-card">
            <div class="day-num"><?php echo date('d'); ?></div>
            <div class="day-text"><?php echo date('l'); ?><br><?php echo date('F Y'); ?></div>
        </div>
    </div>

    <!-- Recent activity -->
    <div class="col-md-10 col-sm-8">
        <div class="panel panel-default">
            <div class="panel-heading">
                <i class="glyphicon glyphicon-time"></i> Recent Activity
            </div>
            <div class="panel-body" style="padding:0;">
                <table class="table table-condensed" style="margin:0;">
                    <thead>
                        <tr>
                            <th>Date &amp; Time</th>
                            <th>User</th>
                            <th>Item</th>
                            <th>Action</th>
                            <th>Qty</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if($recentResult && $recentResult->num_rows > 0): ?>
                            <?php while($row = $recentResult->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo date('d M Y H:i', strtotime($row['log_date'])); ?></td>
                                <td><?php echo htmlspecialchars($row['username']); ?></td>
                                <td><?php echo htmlspecialchars($row['product_name']); ?></td>
                                <td>
                                    <?php if($row['action_type'] == 'deduct'): ?>
                                        <span class="label label-danger"><i class="glyphicon glyphicon-arrow-down"></i> Signed Out</span>
                                    <?php else: ?>
                                        <span class="label label-success"><i class="glyphicon glyphicon-arrow-up"></i> Added</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo (int)$row['quantity']; ?></td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="5" class="text-center text-muted" style="padding:20px;">No recent activity</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<script type="text/javascript">
    $(function() {
        $('#navDashboard').addClass('active');
    });
</script>

<?php require_once 'includes/footer.php'; ?>
