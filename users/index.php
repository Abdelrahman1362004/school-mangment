<?php
include_once "../connect.php";
$connect = new connect();

if (isset($_POST["id"])) {
    if ($connect->delete($_POST["id"], "user_info")) {
        header("Location: index.php?delete=success");
        exit;
    }
}

$userData = $connect->select("user_info");
include_once "../header.php";
?>



<div class="text-center mb-4">
  <h1 style="background-color: blue; color: white; padding: 5px;">
  Welcome to user Show
</h1>
  <a class="btn btn-success" href="/school_mangment/users/add.php">Add New User</a>
</div>

<?php if (isset($_GET["add"]) && $_GET["add"] == "success"): ?>
  <div class="alert alert-success text-center">User added successfully</div>
<?php endif; ?>
<?php if (isset($_GET["delete"]) && $_GET["delete"] == "success"): ?>
  <div class="alert alert-danger text-center">User deleted successfully</div>
<?php endif; ?>
<?php if (isset($_GET["edit"]) && $_GET["edit"] == "success"): ?>
  <div class="alert alert-warning text-center">User updated successfully</div>
<?php endif; ?>

<div class="table-responsive">
  <table class="table table-bordered table-striped text-center shadow">
    <thead class="table-dark">
      <tr>
        <th>#</th>
        <th>User Name</th>
        <th>Email</th>
        <th>Password</th>
        <th>Delete</th>
        <th>Edit</th>
      </tr>
    </thead>
    <tbody>
      <?php if (!empty($userData)): ?>
        <?php foreach ($userData as $key => $value): ?>
          <tr>
            <th scope="row"><?= $key + 1 ?></th>
            <td><?= htmlspecialchars($value['user_name']) ?></td>
            <td><?= htmlspecialchars($value['email']) ?></td>
            <td><?= htmlspecialchars($value['password']) ?></td>
            <td>
              <form method="POST" action="" onsubmit="return confirm('Are you sure to delete user?')">
                <input type="hidden" name="id" value="<?= $value['id'] ?>">
                <input type="submit" class="btn btn-danger btn-sm" value="Delete">
              </form>
            </td>
            <td>
              <a class="btn btn-info btn-sm" href="/school_mangment/users/edit.php?id=<?= $value['id'] ?>">Edit</a>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr>
          <td colspan="6" class="text-center">No users found.</td>
        </tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<?php include_once "../footer.php"; ?>
