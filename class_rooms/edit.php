<?php
include_once "../conect2.php";
session_start();

// ✅ منع الوصول لغير المسجلين دخول
if (!isset($_SESSION['userName'])) {
    header('Location: /school_mangment/users/login.php');
    exit();
}

// ✅ تأمين الاتصال
$conct = new conect2();

// ✅ جلب الـ id والتأكد إنه رقم صحيح
$id = intval($_GET['id'] ?? 0);

// ✅ جلب بيانات الطالب
$class_room = $conct->selectOne($id, 'class_room_info');

if (!$class_room) {
    die("class room not found.");
}

// ✅ عند إرسال التعديل
if (isset($_POST['class_room_grade'])) {
    $conct->update($_POST, $class_room['id'], 'class_room_info');
    header('Location: /school_mangment/class_rooms/index.php?edit=success');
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

<!-- ✅ العنوان -->
<div class="row justify-content-center">
  <div class="col-lg-6">
    <div class="header">Edit class room</div>
  </div>
</div>

<!-- ✅ الفورم -->
<div class="row justify-content-center">
  <div class="col-lg-6">
    <form method="POST" class="form-box">
      <div class="mb-3">
        <label for="class_room_grade" class="form-label">Class Room Grade</label>
        <input type="text" name="class_room_grade" class="form-control"
               value="<?= htmlspecialchars($class_room['class_room_grade']) ?>" required>
      </div>

      <div class="mb-3">
        <label for="number_of_students" class="form-label">Number Of Students</label>
        <input type="number" name="number_of_students" class="form-control"
               value="<?= htmlspecialchars($class_room['number_of_students']) ?>" required>
      </div>
      
      <div class="mb-3">
        <label for="floor" class="form-label">Floor</label>
        <input type="text" name="floor" class="form-control"
               value="<?= htmlspecialchars($class_room['floor']) ?>" required>
      </div>
      <button type="submit" class="btn btn-primary w-100">Submit</button>
    </form>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<?php include_once "../footer.php"; ?>
