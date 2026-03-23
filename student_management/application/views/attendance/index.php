<div class="section-header">
  <div>
    <div class="breadcrumb">
      <a href="<?= site_url('dashboard') ?>">Dashboard</a>
      <span class="breadcrumb-sep"><i class="bi bi-chevron-right"></i></span>
      <span>Attendance Log</span>
    </div>
  </div>
  <div style="display:flex;gap:10px;">
    <a href="<?= site_url('attendance/mark') ?>" class="btn btn-primary">
      <i class="bi bi-check2-square"></i> Mark Attendance
    </a>
    <a href="<?= site_url('attendance/report') ?>" class="btn btn-outline">
      <i class="bi bi-bar-chart"></i> Reports
    </a>
  </div>
</div>

<div class="card">
  <div class="card-header">
    <span class="card-title"><i class="bi bi-calendar3-week-fill text-primary"></i> Recent Attendance Records</span>
    <span class="badge badge-secondary"><?= count($records) ?> records</span>
  </div>
  <div class="card-body" style="padding:0;">
    <?php if ($records): ?>
    <div class="table-wrapper" style="border:none;border-radius:0;">
      <table class="table">
        <thead>
          <tr>
            <th>Student</th>
            <th>Student ID</th>
            <th>Course</th>
            <th>Date</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($records as $r): ?>
          <tr>
            <td>
              <div class="student-info">
                <div class="avatar" style="width:32px;height:32px;font-size:11px;">
                  <?= strtoupper(substr($r->student_name,0,2)) ?>
                </div>
                <span style="font-weight:600;font-size:13px;"><?= $r->student_name ?></span>
              </div>
            </td>
            <td><code style="font-size:12px;color:var(--primary)"><?= $r->student_code ?></code></td>
            <td><span class="badge badge-info"><?= $r->course_name ?></span></td>
            <td style="font-size:12px;color:var(--muted)"><?= date('D, d M Y', strtotime($r->date)) ?></td>
            <td>
              <?php
              $map = [
                'present' => ['badge-success','bi-check-circle-fill'],
                'absent'  => ['badge-danger', 'bi-x-circle-fill'],
                'late'    => ['badge-warning','bi-clock-fill'],
              ];
              $m = $map[$r->status] ?? ['badge-secondary','bi-dash-circle'];
              echo '<span class="badge '.$m[0].'"><i class="bi '.$m[1].'" style="font-size:9px;"></i> '.ucfirst($r->status).'</span>';
              ?>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php else: ?>
      <div class="empty-state" style="padding:64px;">
        <i class="bi bi-calendar3" style="font-size:48px;color:var(--border);display:block;margin-bottom:16px;"></i>
        <h3>No attendance records</h3>
        <p style="margin-bottom:16px;">Start by marking attendance for a class.</p>
        <a href="<?= site_url('attendance/mark') ?>" class="btn btn-primary">
          <i class="bi bi-check2-square"></i> Mark Attendance
        </a>
      </div>
    <?php endif; ?>
  </div>
</div>
