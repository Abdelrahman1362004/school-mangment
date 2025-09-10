<?php
include_once "./header.php";
?>

<div class="row justify-content-center mt-5">
    <div class="col-6 text-center">
        <?php 
        if (isset($_SESSION['userName'])) { 
            echo "<h1>👋 Welcome, " . htmlspecialchars($_SESSION['userName']) . "</h1>";
        } else {
            echo '<div class="alert alert-warning">You are not logged in. 
                  <a href="/school_mangment/users/login.php" class="alert-link">Login here</a>.</div>';
        }
        ?>
    </div>
</div>

<?php
include_once "./footer.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <title>School Management</title>
</head>
<body>

<div class="container mt-4">
  <div class="row justify-content-center">
    <div class="col-md-8"> 
      <!-- ✅ السلايدر -->
      <div id="carouselExample" class="carousel slide" data-bs-ride="carousel" data-bs-interval="2000">
        <div class="carousel-inner">
          <div class="carousel-item active">
            <img src="https://wallpapers.com/images/hd/cool-school-vbnctxelo8r0qny8.jpg" class="d-block w-100" alt="Cool school wallpaper">
          </div>
          <div class="carousel-item">
            <img src="https://images2.alphacoders.com/747/thumb-1920-747506.jpg" class="d-block w-100" alt="Classroom wallpaper">
          </div>
          <div class="carousel-item">
            <img src="https://c1.wallpaperflare.com/preview/968/730/441/building-cheyenne-photos-high-school.jpg" class="d-block w-100" alt="School building wallpaper">
          </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
          <span class="carousel-control-prev-icon"></span>
          <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
          <span class="carousel-control-next-icon"></span>
          <span class="visually-hidden">Next</span>
        </button>
      </div>
    </div>
  </div>
</div>

<!-- ✅ الكروت -->
<div class="container mt-4">
  <div class="row justify-content-center">

    <div class="col-md-4">
      <div class="card">
        <img src="https://wallpapers.com/images/hd/cool-school-hoass6vv288oimvg.jpg" class="card-img-top" alt="Student page image">
        <div class="card-body">
          <h5 class="card-title">Student</h5>
          <p class="card-text">Student page</p>
          <a href="http://localhost/school_mangment/student/" class="btn btn-primary">Go to Students</a>
        </div>
      </div>
    </div>
    

    <div class="col-md-4">
      <div class="card">
        <img src="https://www.pixelstalk.net/wp-content/uploads/2016/10/Cool-Back-to-School-1920x1080.jpg" class="card-img-top" alt="Users page image">
        <div class="card-body">
          <h5 class="card-title">Users</h5>
          <p class="card-text">Login page</p>
          <a href="http://localhost/school_mangment/users/login.php" class="btn btn-primary">Go to Users</a>
        </div>
      </div>
    </div>
<div class="card text-center shadow-lg" style="width: 25rem; margin:auto; margin-top:30px;">
  <img src="https://ichef.bbci.co.uk/news/480/cpsprodpb/536f/live/5833fe30-3663-11f0-a2c9-cb3e24c16fff.jpg.webp" class="card-img-top" alt="Student Image">

  <div class="card-body">
    <h5 class="card-title">Last Student Added</h5>
    <p class="card-text">
      <strong>Name:</strong> 
      <?= isset($_COOKIE['lastStudent']) ? htmlspecialchars($_COOKIE['lastStudent']) : 'Not available'; ?>
      <br>
      <strong>Email:</strong> 
      <?= isset($_COOKIE['lastStudentEmail']) ? htmlspecialchars($_COOKIE['lastStudentEmail']) : 'Not available'; ?>
    </p>
    <a href="/school_mangment/student/index.php" class="btn btn-primary">View All Students</a>
  </div>
</div>


  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

