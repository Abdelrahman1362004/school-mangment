<?php 
include_once "../connect.php";
include_once "../header.php";

$connect = new connect();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['user_name'], $_POST['password'])) {
    $user = $connect->login($_POST['user_name'], $_POST['password']);

    if ($user) {
        $_SESSION['userName'] = $user['user_name'];
        $_SESSION['id'] = $user['id'];

        // رجوع للصفحة اللي جاي منها أو الهوم
        if (isset($_SESSION['redirect_to'])) {
            $redirect = $_SESSION['redirect_to'];
            unset($_SESSION['redirect_to']);
            header("Location: $redirect");
        } else {
            header("Location: /school_mangment/home.php");
        }
        exit;
    } else {
        echo "<div class='alert alert-danger text-center'>Invalid username or password</div>";
    }
}
?>

<div class="row justify-content-center">
    <h1 class="text-center mb-4">USER LOGIN</h1> 
    <div class="col-6">
        <form action="" method="post">
            <div class="m-3">
                <label class="form-label">USER NAME</label>
                <input type="text" class="form-control" name="user_name" required>
            </div>
            <div class="m-3">
                <label class="form-label">PASSWORD</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="m-3">
                <button type="submit" class="btn btn-primary w-100">Login</button>
            </div>
        </form>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<?php include_once "../footer.php"; ?>
