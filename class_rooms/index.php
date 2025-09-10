<?php
session_start(); // ✅ أول حاجة

include_once "../conect2.php";
$conect2 = new conect2();

// ✅ الحماية
if (!isset($_SESSION['userName'])) {
    header("Location: /school_mangment/users/login.php");
    exit();
}

// ✅ تنفيذ الحذف
if (isset($_POST["id"])) {
    if ($conect2->delete("class_room_info", (int)$_POST["id"])) {
        header("Location: index.php?delete=success");
        exit;
    }
}

// ✅ جلب البيانات
$studentData = $conect2->select("class_room_info");

include_once "../header.php";
?>

<div class="row justify-content-center">
 


<div class="text-center mb-4">
  <h1 style="background-color: blue; color: white; padding: 5px;">
  Welcome to class room Show
</h1>
  <a class="btn btn-success" href="/school_mangment/class_rooms/add.php">Add New class room</a>
</div>
<?php if (isset($_GET["add"]) && $_GET["add"] == "success"): ?>
  <div class="alert alert-success text-center">class room  added successfully</div>
<?php endif; ?>
<?php if (isset($_GET["delete"]) && $_GET["delete"] == "success"): ?>
  <div class="alert alert-danger text-center">class room successfully</div>
<?php endif; ?>
<?php if (isset($_GET["edit"]) && $_GET["edit"] == "success"): ?>
  <div class="alert alert-warning text-center">class room successfully</div>
<?php endif; ?>

<div class="table-responsive">
  <table class="table table-bordered table-striped text-center shadow">
    <thead class="table-dark">
      <tr>
        <th>#</th>
          <th>Class Room Grade</th>
            <th>Number Of Students</th>
              <th>Floor</th>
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
            <td><?= htmlspecialchars($value['class_room_grade']) ?></td>
            <td><?= htmlspecialchars($value['number_of_students']) ?></td>
            <td><?= htmlspecialchars($value['floor']) ?></td>
            
            <!-- ✅ اسم المستخدم اللي أضاف الطالب -->
            <td>
              <?php 
                $user = $conect2->selectOne($value['user_id'], 'user_info');
                echo $user ? htmlspecialchars($user['user_name']) : 'Unknown';
              ?>
            </td>

            <!-- ✅ حذف -->
            <td>
              <form method="POST" action="" onsubmit="return confirm('Are you sure to delete this class room?')">
                <input type="hidden" name="id" value="<?= $value['id'] ?>">
                <input type="submit" class="btn btn-danger btn-sm" value="Delete">
              </form>
            </td>

            <!-- ✅ تعديل -->
            <td>
              <a class="btn btn-info btn-sm" href="/school_mangment/class_rooms/edit.php?id=<?= $value['id'] ?>">Edit</a>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr>
          <td colspan="8" class="text-center">No class room found.</td>
        </tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<?php include_once "../footer.php" ?>
