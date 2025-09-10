<?php

session_start();

if (!isset($_SESSION['userName'])) {
    header('Location: /school_mangment/users/login.php');
    exit;
}

include("../conect1.php");


$conec = new conect1();


if (isset($_POST["teacher_first_name"])) {
   
    if ($conec->insert($_POST, 'teacher_info')) {
        header('Location: /school_mangment/teachers/index.php?add=success');
        exit;
    } else {
        $errorMsg = "teacher not added. Please try again.";
    }
}

include_once "../header.php";
?>

<div class="alert alert-success text-center">Page: Add Teacher</div>

<h2 class="text-center mb-4">Add New Teacher</h2>

<?php if (isset($errorMsg)): ?>
    <div class="alert alert-danger text-center"><?= $errorMsg ?></div>
<?php endif; ?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <form method="POST">
            <div class="mb-3">
                <label for="teacher_first_name" class="form-label">Teacher First Name</label>
                <input type="text" name="teacher_first_name" class="form-control" id="teacher_first_name" required>
            </div>

            <div class="mb-3">
                <label for="teacher_last_name" class="form-label">Teacher Last Name</label>
                <input type="text" name="teacher_last_name" class="form-control" id="teacher_last_name" required>
            </div>

            <div class="mb-3">
                <label for="teaching_subject" class="form-label">Teaching Subject</label>
                <input type="text" name="teaching_subject" class="form-control" id="teaching_subject" required>
            </div>

            <div class="mb-3">
                <label for="age" class="form-label">Age</label>
                <input type="number" name="age" class="form-control" id="age" required>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" class="form-control" id="email" required>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" name="password" class="form-control" id="password" required>
            </div>

              <input type="hidden" name="user_id" value="<?= $_SESSION['id'] ?>">

            <button type="submit" class="btn btn-primary w-100">Add Teacher</button>
        </form>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<?php include_once "../footer.php"; ?>
