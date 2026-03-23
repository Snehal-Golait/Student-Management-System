<div class="section-header">
  <div>
    <div class="breadcrumb">
      <a href="<?= site_url('dashboard') ?>">Dashboard</a>
      <span class="breadcrumb-sep"><i class="bi bi-chevron-right"></i></span>
      <a href="<?= site_url('attendance') ?>">Attendance</a>
      <span class="breadcrumb-sep"><i class="bi bi-chevron-right"></i></span>
      <span>Report</span>
    </div>
  </div>
</div>

<!-- Filter -->
<div class="card" style="margin-bottom:20px;">
  <div class="card-header"><span class="card-title"><i class="bi bi-funnel-fill text-primary"></i> Filter Report</span></div>
  <div class="card-body">
    <form method="get" action="<?= site_url('attendance/report') ?>">
      <div style="display:grid;grid-template-columns:1fr 1fr 1fr 1fr auto;gap:14px;align-items:flex-end;flex-wrap:wrap;">
        <div class="form-group" style="margin-bottom:0;">
          <label class="form-label">Student</label>
          <select name="student_id" class="form-control">
            <option value="">All Students</option>
            <?php foreach ($students as $s): ?>
            <option value="<?= $s->id ?>" <?= $filter['student_id']==$s->id?'selected':'' ?>>
              <?= $s->first_name.' '.$s->last_name ?>
            </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group" style="margin-bottom:0;">
          <label class="form-label">Course</label>
          <select name="course_id" class="form-control">
            <option value="">All Courses</option>
            <?php foreach ($courses as $c): ?>
            <option value="<?= $c->id ?>" <?= $filter['course_id']==$c->id?'selected':'' ?>>
              <?= $c->course_code ?>
            </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group" style="margin-bottom:0;">
          <label class="form-label">From Date</label>
          <input type="date" name="from" class="form-control" value="<?= $filter['from'] ?>">
        </div>
        <div class="form-group" style="margin-bottom:0;">
          <label class="form-label">To Date</label>
          <input type="date" name="to" class="form-control" value="<?= $filter['to'] ?>">
        </div>
        <button type="submit" class="btn btn-primary" style="height:42px;">
          <i class="bi bi-search"></i> Filter
        </button>
      </div>
    </form>
  </div>
</div>

<?php if ($report): ?>
<!-- Summary Badges -->
<?php
$total   = count($report);
$present = count(array_filter($report, fn($r) => $r->status == 'present'));
$absent  = count(array_filter($report, fn($r) => $r->status == 'absent'));
$late    = count(array_filter($report, fn($r) => $r->status == 'late'));
?>
<div style="display:flex;gap:12px;margin-bottom:20px;flex-wrap:wrap;">
  <div style="background:white;border:1px solid var(--border);border-radius:10px;padding:12px 20px;display:flex;align-items:center;gap:10px;">
    <i class="bi bi-collection" style="color:var(--primary)"></i>
    <span style="font-size:13px;font-weight:600;color:var(--dark)"><?= $total ?> Total Records</span>
  </div>
  <div style="background:#D1FAE5;border-radius:10px;padding:12px 20px;display:flex;align-items:center;gap:10px;">
    <i class="bi bi-check-circle-fill" style="color:var(--success)"></i>
    <span style="font-size:13px;font-weight:600;color:#065F46"><?= $present ?> Present</span>
  </div>
  <div style="background:#FEE2E2;border-radius:10px;padding:12px 20px;display:flex;align-items:center;gap:10px;">
    <i class="bi bi-x-circle-fill" style="color:var(--danger)"></i>
    <span style="font-size:13px;font-weight:600;color:#991B1B"><?= $absent ?> Absent</span>
  </div>
  <div style="background:#FEF3C7;border-radius:10px;padding:12px 20px;display:flex;align-items:center;gap:10px;">
    <i class="bi bi-clock-fill" style="color:var(--warning)"></i>
    <span style="font-size:13px;font-weight:600;color:#92400E"><?= $late ?> Late</span>
  </div>
</div>
<?php endif; ?>

<div class="card">
  <div class="card-header">
    <span class="card-title"><i class="bi bi-table text-primary"></i> Attendance Records</span>
    <?php if ($report): ?>
    <button onclick="window.print()" class="btn btn-outline btn-sm">
      <i class="bi bi-printer"></i> Print
    </button>
    <?php endif; ?>
  </div>
  <div class="card-body" style="padding:0;">
    <?php if ($report): ?>
    <div class="table-wrapper" style="border:none;border-radius:0;">
      <table class="table">
        <thead>
          <tr>
            <th>#</th>
            <th>Student</th>
            <th>Course</th>
            <th>Date</th>
            <th>Day</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($report as $i => $r): ?>
          <tr>
            <td style="color:var(--muted);font-size:12px;"><?= $i+1 ?></td>
            <td>
              <div class="student-info">
                <div class="avatar" style="width:30px;height:30px;font-size:11px;">
                  <?= strtoupper(substr($r->student_name,0,2)) ?>
                </div>
                <span style="font-weight:600;font-size:13px;"><?= $r->student_name ?></span>
              </div>
            </td>
            <td><span class="badge badge-info"><?= $r->course_name ?></span></td>
            <td style="font-size:12px;"><?= date('d M Y', strtotime($r->date)) ?></td>
            <td style="font-size:12px;color:var(--muted)"><?= date('l', strtotime($r->date)) ?></td>
            <td>
              <?php
              $map = ['present'=>['badge-success','bi-check-circle-fill'],'absent'=>['badge-danger','bi-x-circle-fill'],'late'=>['badge-warning','bi-clock-fill']];
              $m = $map[$r->status]??['badge-secondary','bi-dash-circle'];
              echo '<span class="badge '.$m[0].'"><i class="bi '.$m[1].'" style="font-size:9px;"></i> '.ucfirst($r->status).'</span>';
              ?>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php else: ?>
      <div class="empty-state" style="padding:56px;">
        <i class="bi bi-file-earmark-bar-graph" style="font-size:48px;color:var(--border);display:block;margin-bottom:12px;"></i>
        <h3>No records found</h3>
        <p>Try adjusting the filters above.</p>
      </div>
    <?php endif; ?>
  </div>
</div>
