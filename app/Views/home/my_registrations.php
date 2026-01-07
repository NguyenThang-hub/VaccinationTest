<?php
if (!isset($_SESSION)) session_start();
if (!isset($_SESSION['user_id'])) { header('Location: index.php?page=login'); exit(); }
require_once __DIR__ . '/../../Models/VaccineModel.php';
$vm = new VaccineModel();
$requests = $vm->getRequestsByUser($_SESSION['user_id']);
$base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\'); $publicPath = $base; if (strtolower(basename($publicPath)) !== 'public') { $publicPath .= '/public'; }
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <title>Yêu cầu đăng ký của tôi</title>
  <link rel="stylesheet" href="<?php echo $publicPath; ?>/css/style.css">
  <link rel="stylesheet" href="<?php echo $publicPath; ?>/css/my_registrations.css">
</head>
<body>
  <div class="container">
    <section>
      <h2>Yêu cầu đăng ký của tôi</h2>
      <?php if (!empty($_SESSION['flash'])) { echo '<p class="success">'.htmlspecialchars($_SESSION['flash']).'</p>'; unset($_SESSION['flash']); } ?>
      <div class="requests-table">
        <table>
          <thead>
            <tr>
              <th>Bác sĩ</th>
              <th>Vắc xin</th>
              <th>Ngày mong muốn</th>
              <th>Thực hiện vào ngày</th>
              <th>Lịch hẹn tiếp theo</th>
              <th>Ghi chú bác sĩ</th>
              <th>Trạng thái</th>
            </tr>
          </thead>
          <tbody>
          <?php foreach ($requests as $r):
            // parse response_note: extract suggested_datetime=... if present
            $suggested_dt = null;
            $doctor_note = $r['response_note'] ?? '';
            if (!empty($doctor_note) && preg_match('/suggested_datetime=([0-9:\- ]{16,19})/m', $doctor_note, $mdt)) {
                $suggested_dt = trim(substr($mdt[1],0,16));
                // remove the marker from displayed note
                $doctor_note = preg_replace('/^suggested_datetime=[0-9:\- ]{16,19}\r?\n?/m', '', $doctor_note);
                $doctor_note = trim($doctor_note);
            }
            // parse user's preferred time from request_note if available
            $pref_time = null;
            if (!empty($r['request_note']) && preg_match('/preferred_time=([0-9:]+)/', $r['request_note'], $m)) {
                $pref_time = $m[1];
            }
          ?>
            <tr>
              <td><?= htmlspecialchars($vm->getDoctorName($r['doctor_id'] ?? null) ?: '-') ?></td>
              <td><?= htmlspecialchars($r['vaccine_name'] ?? $r['vaccine'] ?? '') ?></td>
              <td><?= htmlspecialchars($r['preferred_date'] ?? '') ?><?= $pref_time ? ' ' . htmlspecialchars($pref_time) : '' ?></td>
                <?php
                // scheduled_display: prefer suggested datetime; if none and request not completed, show next_appointment_date
                $scheduled_display = '-';
                $next_appointment_display = '-';
                $status = $r['status'] ?? '';
                if ($suggested_dt) {
                  $scheduled_display = $suggested_dt;
                } elseif (!empty($r['next_appointment_date']) && $status !== 'completed') {
                  $scheduled_display = $r['next_appointment_date'];
                }

                // If the request is completed and next_appointment_date is set, show it as follow-up
                if ($status === 'completed' && !empty($r['next_appointment_date'])) {
                  $next_appointment_display = $r['next_appointment_date'];
                }
                ?>
                <td><?= htmlspecialchars($scheduled_display) ?></td>
                <td><?= $next_appointment_display !== '-' ? htmlspecialchars($next_appointment_display) : '-' ?></td>
                <td><?= $doctor_note !== '' ? nl2br(htmlspecialchars($doctor_note)) : '-' ?></td>
              <td>
                <?php
                  $s = $r['status'] ?? '';
                  if ($s === 'pending') echo 'Đang chờ';
                  elseif ($s === 'accepted') echo 'Đã chấp nhận';
                  elseif ($s === 'completed') echo 'Hoàn thành';
                  elseif ($s === 'rejected') echo 'Đã từ chối';
                  else echo htmlspecialchars($s);
                ?>
              </td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <p class="mt-1"><a class="btn btn-ghost" href="index.php?page=home">Quay lại</a></p>
    </section>
  </div>
</body>
</html>
