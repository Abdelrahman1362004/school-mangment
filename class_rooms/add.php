<?php

session_start(); 


if (!isset($_SESSION['userName'])) {
    header('Location: /school_mangment/users/login.php');
    exit;
}

include("../conect2.php");

$conec = new conect2();

if (isset($_POST["class_room_grade"])) {
    if ($conec->insert($_POST, 'class_room_info')) {
        header('Location: /school_mangment/class_rooms/index.php?add=success');
        exit;
    } else {
        $errorMsg = "class room not added. Please try again.";
    }
}

include_once "../header.php";
?>

<div class="alert alert-success text-center">Page: Add Class Room</div>

<h2 class="text-center mb-4">Add New Class Room</h2>

<?php if (isset($errorMsg)): ?>
    <div class="alert alert-danger text-center"><?= $errorMsg ?></div>
<?php endif; ?>

<div class="row justify-content-center">
    <div class="col-md-6">
    <form method="POST">
  <div class="mb-3">
      <label for="class_room_grade" class="form-label">Class Room Grade</label>
      <input type="text" name="class_room_grade" class="form-control" id="class_room_grade" required>
  </div>
  <div class="mb-3">
      <label for="number_of_students" class="form-label">Number Of Students</label>
      <input type="number" name="number_of_students" class="form-control" id="number_of_students" required>
  </div>
  <div class="mb-3">
      <label for="floor" class="form-label">Floor</label>
      <input type="text" name="floor" class="form-control" id="floor" required>
  </div>

 
  <input type="hidden" name="user_id" value="<?= $_SESSION['id'] ?>">

  <button type="submit" class="btn btn-primary w-100">Add Class Room</button>
</form>

    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<?php include_once "../footer.php"; ?>
