<?php
if (!isset($_SESSION)) session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') { header('Location: index.php?page=login'); exit(); }
require_once __DIR__ . '/../../Models/VaccineModel.php';
$vm = new VaccineModel();
$id = (int)($_GET['id'] ?? 0);
$vt = $vm->getVaccineDetailsById($id);
if (!$vt) { $_SESSION['admin_flash'] = 'Vắc xin không tồn tại.'; header('Location: index.php?page=manage_vaccines'); exit(); }
$base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\'); $publicPath = $base; if (strtolower(basename($publicPath)) !== 'public') { $publicPath .= '/public'; }
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <title>Sửa Vắc xin</title>
  <link rel="stylesheet" href="<?php echo $publicPath; ?>/css/style.css">
</head>
<body>
  <div class="container">
    <h2>Sửa Vắc xin #<?= $vt['id'] ?></h2>
    <form method="post" action="<?php echo $publicPath; ?>/index.php?page=update_vaccine">
      <input type="hidden" name="id" value="<?= $vt['id'] ?>">
      <div class="form-row"><label>Tên</label><input type="text" name="name" value="<?= htmlspecialchars($vt['name']) ?>" required></div>
      <div class="form-row"><label>Loại (category)</label><input type="text" name="category" value="<?= htmlspecialchars($vt['category'] ?? 'all') ?>"></div>
      <div class="form-row"><label>Độ tuổi (age_group)</label><input type="text" name="age_group" value="<?= htmlspecialchars($vt['age_group'] ?? '') ?>"></div>
      <div class="form-row"><label>Icon (FontAwesome class)</label><input type="text" name="icon" value="<?= htmlspecialchars($vt['icon'] ?? 'fa-syringe') ?>"></div>
      <div class="form-row"><label>Giá (hiển thị)</label><input type="text" name="price" value="<?= htmlspecialchars($vt['price'] ?? 'Liên hệ') ?>" /></div>
      <div class="form-row"><label>Mô tả</label><textarea name="description"><?= htmlspecialchars($vt['description'] ?? '') ?></textarea></div>
      <div class="form-row"><label>Tồn kho</label><input type="number" name="stock" value="<?= htmlspecialchars($vt['stock'] ?? 0) ?>" min="0"></div>
      <div class="form-row"><button class="btn btn-primary" type="submit">Lưu</button> <a class="btn" href="index.php?page=manage_vaccines">Hủy</a></div>
    </form>
  </div>
</body>
</html>
