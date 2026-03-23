<div class="section-header">
  <div>
    <div class="breadcrumb">
      <a href="<?= site_url('dashboard') ?>">Dashboard</a>
      <span class="breadcrumb-sep"><i class="bi bi-chevron-right"></i></span>
      <a href="<?= site_url('attendance') ?>">Attendance</a>
      <span class="breadcrumb-sep"><i class="bi bi-chevron-right"></i></span>
      <span>Mark Attendance</span>
    </div>
  </div>
</div>

<!-- Filter Card -->
<div class="card" style="margin-bottom:20px;">
  <div class="card-header"><span class="card-title"><i class="bi bi-funnel-fill text-primary"></i> Select Class & Date</span></div>
  <div class="card-body">
    <form method="get" action="<?= site_url('attendance/mark') ?>">
      <div style="display:flex;gap:14px;align-items:flex-end;flex-wrap:wrap;">
        <div class="form-group" style="flex:1;min-width:200px;margin-bottom:0;">
          <label class="form-label">Course</label>
          <select name="course_id" class="form-control" required>
            <option value="">— Select Course —</option>
            <?php foreach ($courses as $c): ?>
            <option value="<?= $c->id ?>" <?= isset($selected_course)&&$selected_course==$c->id?'selected':'' ?>>
              <?= $c->course_code ?> — <?= $c->course_name ?>
            </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group" style="flex:1;min-width:160px;margin-bottom:0;">
          <label class="form-label">Date</label>
          <input type="date" name="date" class="form-control"
                 value="<?= isset($selected_date) ? $selected_date : date('Y-m-d') ?>" max="<?= date('Y-m-d') ?>">
        </div>
        <button type="submit" class="btn btn-primary">
          <i class="bi bi-search"></i> Load Students
        </button>
      </div>
    </form>
  </div>
</div>

<?php if ($students): ?>
<div class="card">
  <div class="card-header">
    <span class="card-title">
      <i class="bi bi-check2-all text-primary"></i>
      Mark Attendance — <?= date('D, d M Y', strtotime($selected_date)) ?>
    </span>
    <div style="display:flex;gap:8px;">
      <button onclick="markAll('present')" class="btn btn-sm" style="background:#D1FAE5;color:#065F46;border:none;font-weight:600;">
        <i class="bi bi-check-all"></i> All Present
      </button>
      <button onclick="markAll('absent')" class="btn btn-sm" style="background:#FEE2E2;color:#991B1B;border:none;font-weight:600;">
        <i class="bi bi-x-lg"></i> All Absent
      </button>
    </div>
  </div>
  <div class="card-body" style="padding:0;">
    <?= form_open('attendance/mark') ?>
    <?= form_hidden('course_id', $selected_course) ?>
    <?= form_hidden('date', $selected_date) ?>
    <?= form_hidden('save_attendance', '1') ?>

    <table class="table">
      <thead>
        <tr>
          <th>#</th>
          <th>Student</th>
          <th>Student ID</th>
          <th style="text-align:center">Attendance</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach ($students as $i => $s): ?>
        <?php $status = isset($existing[$s->id]) ? $existing[$s->id] : 'present'; ?>
        <tr>
          <td style="color:var(--muted)"><?= $i+1 ?></td>
          <td>
            <div class="student-info">
              <div class="avatar" style="width:32px;height:32px;font-size:11px;">
                <?= strtoupper(substr($s->first_name,0,1).substr($s->last_name,0,1)) ?>
              </div>
              <span style="font-weight:600;font-size:13px;"><?= $s->first_name.' '.$s->last_name ?></span>
            </div>
          </td>
          <td><code style="font-size:12px;color:var(--primary)"><?= $s->student_id ?></code></td>
          <td>
            <div class="attendance-radio-group" style="justify-content:center;">
              <div class="attendance-radio">
                <input type="radio" id="p_<?= $s->id ?>" name="attendance[<?= $s->id ?>]"
                       value="present" <?= $status=='present'?'checked':'' ?>>
                <label for="p_<?= $s->id ?>" class="present"><i class="bi bi-check2"></i> Present</label>
              </div>
              <div class="attendance-radio">
                <input type="radio" id="a_<?= $s->id ?>" name="attendance[<?= $s->id ?>]"
                       value="absent" <?= $status=='absent'?'checked':'' ?>>
                <label for="a_<?= $s->id ?>" class="absent"><i class="bi bi-x"></i> Absent</label>
              </div>
              <div class="attendance-radio">
                <input type="radio" id="l_<?= $s->id ?>" name="attendance[<?= $s->id ?>]"
                       value="late" <?= $status=='late'?'checked':'' ?>>
                <label for="l_<?= $s->id ?>" class="late"><i class="bi bi-clock"></i> Late</label>
              </div>
            </div>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>

    <div style="padding:16px 20px;border-top:1px solid var(--border);display:flex;gap:12px;align-items:center;">
      <button type="submit" class="btn btn-success">
        <i class="bi bi-save-fill"></i> Save Attendance
      </button>
      <a href="<?= site_url('attendance') ?>" class="btn btn-outline">Cancel</a>
      <span style="margin-left:auto;font-size:13px;color:var(--muted);">
        <i class="bi bi-people-fill me-2"></i><?= count($students) ?> students
      </span>
    </div>
    <?= form_close() ?>
  </div>
</div>
<?php elseif (isset($selected_course)): ?>
<div class="card">
  <div class="empty-state" style="padding:48px;">
    <i class="bi bi-people" style="font-size:48px;color:var(--border);display:block;margin-bottom:12px;"></i>
    <h3>No students in this course</h3>
    <p>Add students to this course to mark attendance.</p>
  </div>
</div>
<?php endif; ?>

<script>
function markAll(status) {
  document.querySelectorAll('input[type=radio][value='+status+']').forEach(r => r.checked = true);
}
</script>
