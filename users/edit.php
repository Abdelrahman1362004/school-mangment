<?php
include_once "../connect.php";

$connect = new connect();

$id = intval($_GET['id'] ?? 0);
$user = $connect->selectOne($id, 'user_info');

if(!$user) {
    die("User not found.");
}

if(isset($_POST['user_name'])){
    $connect->update($_POST, $user['id'], 'user_info');
    header('Location: /school_mangment/users/index.php?edit=success');
    exit;
}

include_once "../header.php";
?>

<div class="row justify-content-center">
  <div class="col-lg-6">
    <div class="header">Edit User</div>
  </div>
</div>

<div class="row justify-content-center">
  <div class="col-lg-6">
    <form method="POST" class="form-box">
      <div class="mb-3">
        <label for="user_name" class="form-label">User Name</label>
        <input type="text" name="user_name" class="form-control" 
               value="<?= htmlspecialchars($user['user_name']) ?>" required>
      </div>

      <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" name="email" class="form-control" 
               value="<?= htmlspecialchars($user['email']) ?>" required>
      </div>

      <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" name="password" class="form-control" 
               value="<?= htmlspecialchars($user['password']) ?>" required>
      </div>

      <button type="submit" class="btn btn-primary w-100">Submit</button>
    </form>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<?php include_once "../footer.php"; ?>
