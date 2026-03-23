<?php
$weekly = $attendance_chart;
$labels  = json_encode(array_column($weekly, 'date'));
$present = json_encode(array_column($weekly, 'present'));
$absent  = json_encode(array_column($weekly, 'absent'));
?>

<!-- Stats Grid -->
<div class="stats-grid">
  <div class="stat-card primary">
    <div class="stat-icon"><i class="bi bi-people-fill"></i></div>
    <div>
      <div class="stat-value"><?= $total_students ?></div>
      <div class="stat-label">Total Students</div>
    </div>
  </div>
  <div class="stat-card success">
    <div class="stat-icon"><i class="bi bi-person-check-fill"></i></div>
    <div>
      <div class="stat-value"><?= $active_students ?></div>
      <div class="stat-label">Active Students</div>
    </div>
  </div>
  <div class="stat-card info">
    <div class="stat-icon"><i class="bi bi-book-half"></i></div>
    <div>
      <div class="stat-value"><?= $total_courses ?></div>
      <div class="stat-label">Total Courses</div>
    </div>
  </div>
  <div class="stat-card warning">
    <div class="stat-icon"><i class="bi bi-calendar-check-fill"></i></div>
    <div>
      <div class="stat-value"><?= $today_present ?></div>
      <div class="stat-label">Present Today</div>
    </div>
  </div>
  <div class="stat-card secondary">
    <div class="stat-icon"><i class="bi bi-calendar-x-fill"></i></div>
    <div>
      <div class="stat-value"><?= $today_absent ?></div>
      <div class="stat-label">Absent Today</div>
    </div>
  </div>
</div>

<!-- Main Grid -->
<div style="display:grid;grid-template-columns:1fr 340px;gap:24px;margin-bottom:24px;">

  <!-- Attendance Chart -->
  <div class="card">
    <div class="card-header">
      <span class="card-title"><i class="bi bi-bar-chart-fill text-primary"></i> Weekly Attendance</span>
      <span class="badge badge-primary">Last 7 Days</span>
    </div>
    <div class="card-body">
      <div class="chart-container"><canvas id="attendanceChart"></canvas></div>
    </div>
  </div>

  <!-- Course Stats -->
  <div class="card">
    <div class="card-header">
      <span class="card-title"><i class="bi bi-pie-chart-fill text-primary"></i> Courses</span>
      <a href="<?= site_url('courses') ?>" class="btn btn-outline btn-sm">View All</a>
    </div>
    <div class="card-body">
      <?php if ($course_stats): ?>
        <?php foreach ($course_stats as $c): ?>
        <div style="margin-bottom:16px;">
          <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:4px;">
            <span style="font-size:13px;font-weight:600;color:var(--dark-3)"><?= $c->course_code ?></span>
            <span style="font-size:12px;color:var(--muted)"><?= $c->student_count ?> students</span>
          </div>
          <div style="font-size:12px;color:var(--muted);margin-bottom:6px;"><?= $c->course_name ?></div>
          <?php $pct = $total_students > 0 ? round(($c->student_count/$total_students)*100) : 0; ?>
          <div class="progress"><div class="progress-bar" style="width:<?= $pct ?>%"></div></div>
        </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="empty-state"><p>No courses yet</p></div>
      <?php endif; ?>
    </div>
  </div>
</div>

<!-- Recent Students -->
<div class="card">
  <div class="card-header">
    <span class="card-title"><i class="bi bi-clock-history text-primary"></i> Recent Enrollments</span>
    <a href="<?= site_url('students') ?>" class="btn btn-primary btn-sm"><i class="bi bi-arrow-right"></i> All Students</a>
  </div>
  <div class="card-body" style="padding:0;">
    <?php if ($recent_students): ?>
    <div class="table-wrapper" style="border:none;border-radius:0;">
      <table class="table">
        <thead>
          <tr>
            <th>Student</th>
            <th>ID</th>
            <th>Course</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($recent_students as $s): ?>
          <tr>
            <td>
              <div class="student-info">
                <div class="avatar"><?= strtoupper(substr($s->first_name,0,1).substr($s->last_name,0,1)) ?></div>
                <div class="student-details">
                  <strong><?= $s->first_name.' '.$s->last_name ?></strong>
                  <span><?= $s->email ?></span>
                </div>
              </div>
            </td>
            <td><code style="font-size:12px;color:var(--primary)"><?= $s->student_id ?></code></td>
            <td><?= $s->course_name ?? '<span class="text-muted">—</span>' ?></td>
            <td>
              <?php
              $badge = ['active'=>'badge-success','inactive'=>'badge-secondary','graduated'=>'badge-info'];
              echo '<span class="badge '.($badge[$s->status]??'badge-secondary').'">'.$s->status.'</span>';
              ?>
            </td>
            <td>
              <a href="<?= site_url('students/view/'.$s->id) ?>" class="btn btn-outline btn-sm btn-icon" title="View">
                <i class="bi bi-eye"></i>
              </a>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php else: ?>
      <div class="empty-state">
        <i class="bi bi-people"></i>
        <h3>No students yet</h3>
        <p><a href="<?= site_url('students/add') ?>">Add your first student</a></p>
      </div>
    <?php endif; ?>
  </div>
</div>

<script>
const ctx = document.getElementById('attendanceChart').getContext('2d');
new Chart(ctx, {
  type: 'bar',
  data: {
    labels: <?= $labels ?>,
    datasets: [
      {
        label: 'Present',
        data: <?= $present ?>,
        backgroundColor: 'rgba(16,185,129,.8)',
        borderRadius: 6,
        borderSkipped: false,
      },
      {
        label: 'Absent',
        data: <?= $absent ?>,
        backgroundColor: 'rgba(239,68,68,.7)',
        borderRadius: 6,
        borderSkipped: false,
      }
    ]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,
    plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, font: { size: 12 } } } },
    scales: {
      x: { grid: { display: false }, ticks: { font: { size: 12 } } },
      y: { grid: { color: '#F1F5F9' }, ticks: { font: { size: 12 }, stepSize: 1 }, beginAtZero: true }
    }
  }
});
</script>
