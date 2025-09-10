<?php
include("../connect.php");

$connect = new connect();

if(isset($_POST["user_name"])) {
    if($connect->insert($_POST, 'user_info')) {
        header('Location: /school_mangment/users/index.php?add=success');
        exit;
    } else {
        $errorMsg = "User not added. Please try again.";
    }
}

include_once "../header.php";
?>

<h2 class="text-center mb-4">Add New User</h2>

<?php if(isset($errorMsg)): ?>
    <div class="alert alert-danger text-center"><?= $errorMsg ?></div>
<?php endif; ?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <form method="POST">
            <div class="mb-3">
                <label for="user_name" class="form-label">User Name</label>
                <input type="text" name="user_name" class="form-control" id="user_name" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" class="form-control" id="email" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" name="password" class="form-control" id="password" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Add User</button>
        </form>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<?php include_once "../footer.php"; ?>
