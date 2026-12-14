<?php require_once 'php_action/core.php'; ?>

<!DOCTYPE html>
<html>
<head>

	<title>Nkokonjeru Primary School - Inventory</title>

	<!-- bootstrap -->
	<link rel="stylesheet" href="assests/bootstrap/css/bootstrap.min.css">
	<!-- bootstrap theme-->
	<link rel="stylesheet" href="assests/bootstrap/css/bootstrap-theme.min.css">
	<!-- font awesome -->
	<link rel="stylesheet" href="assests/font-awesome/css/font-awesome.min.css">

  <!-- custom css -->
  <link rel="stylesheet" href="custom/css/custom.css">

	<!-- DataTables -->
  <link rel="stylesheet" href="assests/plugins/datatables/jquery.dataTables.min.css">

  <!-- file input -->
  <link rel="stylesheet" href="assests/plugins/fileinput/css/fileinput.min.css">

  <!-- jquery -->
	<script src="assests/jquery/jquery.min.js"></script>
  <!-- jquery ui -->
  <link rel="stylesheet" href="assests/jquery-ui/jquery-ui.min.css">
  <script src="assests/jquery-ui/jquery-ui.min.js"></script>

  <!-- bootstrap js -->
	<script src="assests/bootstrap/js/bootstrap.min.js"></script>

</head>
<body>

	<nav class="navbar navbar-default navbar-static-top">
		<div class="container">
    <div class="navbar-header">
      <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1" aria-expanded="false">
        <span class="sr-only">Toggle navigation</span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
      </button>
      <a class="navbar-brand" href="dashboard.php" style="padding:0px;">
        <img src="logonew.png" alt="Nkokonjeru Primary School">
      </a>
    </div>

    <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">

      <ul class="nav navbar-nav navbar-right">

      	<li id="navDashboard"><a href="dashboard.php"><i class="glyphicon glyphicon-list-alt"></i> Dashboard</a></li>

        <?php if(isAdmin()): ?>
        <li id="navBrand"><a href="brand.php"><i class="glyphicon glyphicon-btc"></i> Supplier</a></li>
        <li id="navCategories"><a href="categories.php"><i class="glyphicon glyphicon-th-list"></i> Category</a></li>
        <li id="navProduct"><a href="product.php"><i class="glyphicon glyphicon-list"></i> Items</a></li>
        <li id="navReport"><a href="report.php"><i class="glyphicon glyphicon-check"></i> Report</a></li>
        <?php endif; ?>

        <li id="navTransaction"><a href="transactions.php"><i class="glyphicon glyphicon-transfer"></i> Transactions</a></li>

        <li class="dropdown" id="navSetting">
          <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
            <i class="glyphicon glyphicon-user"></i> <span class="caret"></span>
          </a>
          <ul class="dropdown-menu">
            <?php if(isAdmin()): ?>
            <li id="topNavSetting"><a href="setting.php"><i class="glyphicon glyphicon-wrench"></i> Settings</a></li>
            <li id="topNavUser"><a href="user.php"><i class="glyphicon glyphicon-users"></i> Manage Users</a></li>
            <?php endif; ?>
            <li id="topNavLogout"><a href="logout.php"><i class="glyphicon glyphicon-log-out"></i> Logout</a></li>
          </ul>
        </li>

      </ul>
    </div>
  </div>
	</nav>

	<div class="container">
