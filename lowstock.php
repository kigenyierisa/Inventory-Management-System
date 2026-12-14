<?php require_once 'includes/header.php'; ?>

<?php
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'low';

if($filter == 'critical') {
	$title = 'Critically Low Stock Items';
	$where = "product.status = 1 AND product.max_quantity > 0 AND product.quantity < (product.max_quantity * 0.05)";
} else {
	$title = 'Low Stock Items';
	$where = "product.status = 1 AND product.max_quantity > 0 AND product.quantity < (product.max_quantity * 0.20)";
}

$sql = "SELECT product.product_id, product.product_name, product.quantity, product.max_quantity,
	brands.brand_name, categories.categories_name
	FROM product
	INNER JOIN brands ON product.brand_id = brands.brand_id
	INNER JOIN categories ON product.categories_id = categories.categories_id
	WHERE $where
	ORDER BY (product.quantity / product.max_quantity) ASC";
$result = $connect->query($sql);
$connect->close();
?>

<div class="row">
    <div class="col-md-12">
        <ol class="breadcrumb">
          <li><a href="dashboard.php">Home</a></li>
          <li class="active"><?php echo $title; ?></li>
        </ol>
        <div class="panel panel-default">
            <div class="panel-heading">
                <i class="glyphicon glyphicon-warning-sign"></i> <?php echo $title; ?>
                &nbsp;
                <?php if($filter == 'critical'): ?>
                    <a href="lowstock.php" class="btn btn-xs btn-default">Show Low Stock</a>
                <?php else: ?>
                    <a href="lowstock.php?filter=critical" class="btn btn-xs btn-danger">Show Critically Low</a>
                <?php endif; ?>
            </div>
            <div class="panel-body">
                <table class="table table-striped" id="lowStockTable">
                    <thead>
                        <tr>
                            <th>Item Name</th>
                            <th>Supplier</th>
                            <th>Category</th>
                            <th>Qty Available</th>
                            <th>Max Qty</th>
                            <th>Stock Level</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if($result && $result->num_rows > 0): ?>
                            <?php while($row = $result->fetch_assoc()):
                                $pct = ($row['max_quantity'] > 0) ? ($row['quantity'] / $row['max_quantity'] * 100) : 0;
                                if($pct < 5) {
                                    $label = "<span class='label label-danger'>Critically Low</span>";
                                    $barClass = 'danger';
                                } elseif($pct < 20) {
                                    $label = "<span class='label' style='background-color:#b8860b;'>Low Stock</span>";
                                    $barClass = 'warning';
                                } else {
                                    $label = "<span class='label label-success'>Available</span>";
                                    $barClass = 'success';
                                }
                            ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['product_name']); ?></td>
                                <td><?php echo htmlspecialchars($row['brand_name']); ?></td>
                                <td><?php echo htmlspecialchars($row['categories_name']); ?></td>
                                <td><?php echo (int)$row['quantity']; ?></td>
                                <td><?php echo (int)$row['max_quantity']; ?></td>
                                <td>
                                    <?php echo $label; ?>
                                    <div class="progress" style="margin-top:4px;margin-bottom:0;height:8px;">
                                        <div class="progress-bar progress-bar-<?php echo $barClass; ?>" style="width:<?php echo min(100, $pct); ?>%"></div>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="6" class="text-center text-muted" style="padding:30px;">
                                <i class="glyphicon glyphicon-ok-circle" style="font-size:2em;color:#27ae60;"></i><br>No items in this category!
                            </td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
$(function() {
    $('#navDashboard').addClass('active');
});
</script>

<?php require_once 'includes/footer.php'; ?>
