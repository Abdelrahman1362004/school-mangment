<?php
include_once "../conect.php";
session_start();

if (!isset($_SESSION['userName'])) {
    header('Location: /school_mangment/users/login.php');
    exit();
}

$conct = new conect();


$id = intval($_GET['id'] ?? 0);


$student = $conct->selectOne($id, 'student_info');

if (!$student) {
    die("Student not found.");
}

if (isset($_POST['first_name'])) {
    $conct->update($_POST, $student['id'], 'student_info');
    header('Location: /school_mangment/student/index.php?edit=success');
    exit;
}

include_once "../header.php";
?>


<style>
  body {
    background-color: #f0f2f5;
  }
  .header {
    background-color: #007bff;
    color: white;
    padding: 20px;
    text-align: center;
    font-size: 2rem;
    font-weight: bold;
    border-radius: 10px;
    margin-top: 30px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
  }
  .form-box {
    background-color: white;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
    margin-top: 30px;
  }
</style>


<div class="row justify-content-center">
  <div class="col-lg-6">
    <div class="header">Edit Student</div>
  </div>
</div>


<div class="row justify-content-center">
  <div class="col-lg-6">
    <form method="POST" class="form-box">
      <div class="mb-3">
        <label for="first_name" class="form-label">First Name</label>
        <input type="text" name="first_name" class="form-control"
               value="<?= htmlspecialchars($student['first_name']) ?>" required>
      </div>

      <div class="mb-3">
        <label for="last_name" class="form-label">Last Name</label>
        <input type="text" name="last_name" class="form-control"
               value="<?= htmlspecialchars($student['last_name']) ?>" required>
      </div>

      <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" name="email" class="form-control"
               value="<?= htmlspecialchars($student['email']) ?>" required>
      </div>

      <div class="mb-3">
        <label for="age" class="form-label">Age</label>
        <input type="number" name="age" class="form-control"
               value="<?= htmlspecialchars($student['age']) ?>" required>
      </div>

      <button type="submit" class="btn btn-primary w-100">Submit</button>
    </form>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<?php include_once "../footer.php"; ?>
