<?php

session_start(); 
if (!isset($_SESSION['userName'])) {
    header('Location: /school_mangment/users/login.php');
    exit;
}

include("../conect.php");


$conect = new conect();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($conect->insert($_POST, 'student_info')) {
        setcookie("lastStudent", $_POST['first_name'], time() + (86400 * 7), '/');
        setcookie("lastStudentEmail", $_POST['email'], time() + (86400 * 7), '/');
        header('Location: /school_mangment/student/index.php?add=success');
        exit;
    } else {
        $errorMsg = "No, student not added. Please try again.";
    }
}


//<if (isset($_POST["first_name"])) {
    
   // if ($conect->insert($_POST, 'student_info')) {
     //   header('Location: /school_mangment/student/index.php?add=success');
       // exit;
    //} else {
      //  $errorMsg = "Student not added. Please try again.";
    //}
//}>

include_once "../header.php";
?>

<div class="alert alert-success">Page: Add Student</div>

<h2 class="text-center mb-4">Add New Student</h2>

<?php if (isset($errorMsg)): ?>
    <div class="alert alert-danger text-center"><?= $errorMsg ?></div>
<?php endif; ?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <form method="POST">
            <div class="mb-3">
                <label for="first_name" class="form-label">First Name</label>
                <input type="text" name="first_name" class="form-control" id="first_name" required>
            </div>
            <div class="mb-3">
                <label for="last_name" class="form-label">Last Name</label>
                <input type="text" name="last_name" class="form-control" id="last_name" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" class="form-control" id="email" required>
            </div>
            <div class="mb-3">
                <label for="age" class="form-label">Age</label>
                <input type="number" name="age" class="form-control" id="age" required>
            </div>
            
            <input type="hidden" name="user_id" value="<?= $_SESSION['id'] ?>">

            <button type="submit" class="btn btn-primary w-100">Add Student</button>
        </form>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<?php include_once "../footer.php"; ?>
