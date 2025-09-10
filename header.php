<!-- header.php -->
<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$currentPage = basename($_SERVER['PHP_SELF']); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <title>School Management</title>
</head>
<body>
<div class="container-fluid p-0">
  <nav class="navbar navbar-expand-lg bg-body-tertiary shadow">
        <div class="container">
            <!-- اللوجو -->
            <a class="navbar-brand fw-bold" href="/school_mangment/home.php">
                <?php echo isset($_SESSION['userName']) ? htmlspecialchars($_SESSION['userName']) : "School Management"; ?>
            </a>

            <!-- زرار الموبايل -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
                    data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" 
                    aria-expanded="false" aria-label="Toggle navigation">
              <span class="navbar-toggler-icon"></span>
            </button>

            <!-- اللينكات -->
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
              <ul class="navbar-nav me-auto mb-2 mb-lg-0">

                <!-- Home -->
                <li class="nav-item">
                  <a class="nav-link<?= $currentPage == 'home.php' ? ' active' : '' ?>" 
                     href="/school_mangment/home.php">Home</a>
                </li>

                <!-- Students (للمسجلين فقط) -->
                <?php if(isset($_SESSION['userName'])): ?>
                <li class="nav-item">
                  <a class="nav-link<?= strpos($_SERVER['PHP_SELF'], 'student') !== false ? ' active' : '' ?>" 
                     href="/school_mangment/student/">Students</a>
                </li>
                <?php endif; ?>
                 <?php if(isset($_SESSION['userName'])): ?>
                <li class="nav-item">
                  <a class="nav-link<?= strpos($_SERVER['PHP_SELF'], 'teachers') !== false ? ' active' : '' ?>" 
                     href="/school_mangment/teachers/">teachers</a>
                </li>
                <?php endif; ?>
                <?php if(isset($_SESSION['userName'])): ?>
                <li class="nav-item">
                  <a class="nav-link<?= strpos($_SERVER['PHP_SELF'], 'class_rooms') !== false ? ' active' : '' ?>" 
                     href="/school_mangment/class_rooms/">class room</a>
                </li>
                <?php endif; ?>

                <!-- Users -->
                <li class="nav-item">
                  <a class="nav-link<?= strpos($_SERVER['PHP_SELF'], 'users') !== false ? ' active' : '' ?>" 
                     href="/school_mangment/users/">Users</a>
                </li>

                <!-- Dropdown Auth -->
                <li class="nav-item dropdown">
                  <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    Auth
                  </a>
                  <ul class="dropdown-menu">
                      <?php if(!isset($_SESSION['userName'])): ?>
                          <li><a class="dropdown-item" href="/school_mangment/users/login.php">Login</a></li>
                          <li><a class="dropdown-item" href="/school_mangment/users/add.php">Registration</a></li>
                      <?php else: ?>
                          <li><a class="dropdown-item text-danger" href="/school_mangment/users/logout.php">Logout</a></li>
                      <?php endif; ?>
                  </ul>
                </li>
              </ul>

              <!-- Search -->
              <form class="d-flex" role="search">
                  <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search"/>
                  <button class="btn btn-outline-success" type="submit">Search</button>
              </form>
            </div>
        </div>
   </nav>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
