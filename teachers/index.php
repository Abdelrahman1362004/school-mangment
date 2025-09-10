<?php
session_start(); 

include_once "../conect1.php";
$conect1 = new conect1();


if (!isset($_SESSION['userName'])) {
    header("Location: /school_mangment/users/login.php");
    exit();
}

if (isset($_POST["id"])) {
    if ($conect1->delete("teacher_info", (int)$_POST["id"])) {
        header("Location: index.php?delete=success");
        exit;
    }
}


$studentData = $conect1->select("teacher_info");

include_once "../header.php";
?>

<div class="row justify-content-center">
 


<div class="text-center mb-4">
  <h1 style="background-color: blue; color: white; padding: 5px;">
  Welcome to teacher Show
</h1>
  <a class="btn btn-success" href="/school_mangment/teachers/add.php">Add New teacher</a>
</div>
<?php if (isset($_GET["add"]) && $_GET["add"] == "success"): ?>
  <div class="alert alert-success text-center">teacher added successfully</div>
<?php endif; ?>
<?php if (isset($_GET["delete"]) && $_GET["delete"] == "success"): ?>
  <div class="alert alert-danger text-center">teacher deleted successfully</div>
<?php endif; ?>
<?php if (isset($_GET["edit"]) && $_GET["edit"] == "success"): ?>
  <div class="alert alert-warning text-center">teacher updated successfully</div>
<?php endif; ?>

<div class="table-responsive">
  <table class="table table-bordered table-striped text-center shadow">
    <thead class="table-dark">
      <tr>
        <th>#</th>
        <th>First Name</th>
        <th>Last Name</th>
        <th>Teaching subject</th>
         <th>Age</th>
        <th>Email</th>
        <th>Password</th>
        <th>Added By (User)</th>
        <th>Delete</th>
        <th>Edit</th>
      </tr>
    </thead>
    <tbody>
      <?php if (!empty($studentData)): ?>
        <?php foreach ($studentData as $key => $value): ?>
          <tr>
            <th scope="row"><?= $key + 1 ?></th>
            <td><?= htmlspecialchars($value['teacher_first_name']) ?></td>
            <td><?= htmlspecialchars($value['teacher_last_name']) ?></td>
            <td><?= htmlspecialchars($value['teaching_subject']) ?></td>
            <td><?= htmlspecialchars($value['age']) ?></td>
            <td><?= htmlspecialchars($value['email']) ?></td>
            <td><?= htmlspecialchars($value['password']) ?></td>
            
         
            <td>
              <?php 
                $user = $conect1->selectOne($value['user_id'], 'user_info');
                echo $user ? htmlspecialchars($user['user_name']) : 'Unknown';
              ?>
            </td>

          
            <td>
              <form method="POST" action="" onsubmit="return confirm('Are you sure to delete this teacher?')">
                <input type="hidden" name="id" value="<?= $value['id'] ?>">
                <input type="submit" class="btn btn-danger btn-sm" value="Delete">
              </form>
            </td>

            
            <td>
              <a class="btn btn-info btn-sm" href="/school_mangment/teachers/edit.php?id=<?= $value['id'] ?>">Edit</a>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr>
          <td colspan="8" class="text-center">No teachers found.</td>
        </tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<?php include_once "../footer.php" ?>
