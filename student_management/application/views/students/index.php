<div class="section-header">
  <div>
    <div class="breadcrumb">
      <a href="<?= site_url('dashboard') ?>">Dashboard</a>
      <span class="breadcrumb-sep"><i class="bi bi-chevron-right"></i></span>
      <span>Students</span>
    </div>
  </div>
  <a href="<?= site_url('students/add') ?>" class="btn btn-primary">
    <i class="bi bi-person-plus-fill"></i> Add New Student
  </a>
</div>

<!-- Filter Bar -->
<div class="card" style="margin-bottom:20px;">
  <div class="card-body" style="padding:16px 20px;">
    <div style="display:flex;gap:12px;align-items:center;flex-wrap:wrap;">
      <div style="position:relative;flex:1;min-width:200px;">
        <i class="bi bi-search" style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:var(--muted);"></i>
        <input type="text" id="searchInput" class="form-control" placeholder="Search students..."
               style="padding-left:36px;">
      </div>
      <select id="statusFilter" class="form-control" style="width:140px;">
        <option value="">All Status</option>
        <option value="active">Active</option>
        <option value="inactive">Inactive</option>
        <option value="graduated">Graduated</option>
      </select>
      <span id="studentCount" class="badge badge-primary" style="padding:6px 14px;font-size:12px;">
        <?= count($students) ?> Students
      </span>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-body" style="padding:0;">
    <?php if ($students): ?>
    <div class="table-wrapper" style="border:none;border-radius:0;">
      <table class="table" id="studentsTable">
        <thead>
          <tr>
            <th>#</th>
            <th>Student</th>
            <th>Student ID</th>
            <th>Phone</th>
            <th>Course</th>
            <th>Enrolled</th>
            <th>Status</th>
            <th style="text-align:center">Actions</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($students as $i => $s): ?>
          <tr class="student-row" data-status="<?= $s->status ?>">
            <td style="color:var(--muted);font-size:12px;"><?= $i+1 ?></td>
            <td>
              <div class="student-info">
                <div class="avatar"><?= strtoupper(substr($s->first_name,0,1).substr($s->last_name,0,1)) ?></div>
                <div class="student-details">
                  <strong><?= $s->first_name.' '.$s->last_name ?></strong>
                  <span><?= $s->email ?></span>
                </div>
              </div>
            </td>
            <td><code style="font-size:12px;color:var(--primary);background:var(--primary-light);padding:2px 8px;border-radius:6px;"><?= $s->student_id ?></code></td>
            <td style="color:var(--muted)"><?= $s->phone ?></td>
            <td>
              <?php if ($s->course_name): ?>
                <span class="badge badge-info"><?= $s->course_code ?></span>
                <span style="font-size:12px;color:var(--muted);margin-left:4px;"><?= $s->course_name ?></span>
              <?php else: ?>
                <span class="text-muted">—</span>
              <?php endif; ?>
            </td>
            <td style="font-size:12px;color:var(--muted)"><?= date('d M Y', strtotime($s->enrollment_date)) ?></td>
            <td>
              <?php
              $badges = ['active'=>'badge-success','inactive'=>'badge-secondary','graduated'=>'badge-primary'];
              $icons  = ['active'=>'bi-circle-fill','inactive'=>'bi-dash-circle-fill','graduated'=>'bi-award-fill'];
              $badge  = $badges[$s->status] ?? 'badge-secondary';
              $icon   = $icons[$s->status]  ?? 'bi-circle';
              ?>
              <span class="badge <?= $badge ?>">
                <i class="bi <?= $icon ?>" style="font-size:8px;"></i>
                <?= ucfirst($s->status) ?>
              </span>
            </td>
            <td>
              <div style="display:flex;gap:6px;justify-content:center;">
                <a href="<?= site_url('students/view/'.$s->id) ?>" class="btn btn-outline btn-sm btn-icon" title="View">
                  <i class="bi bi-eye"></i>
                </a>
                <a href="<?= site_url('students/edit/'.$s->id) ?>" class="btn btn-outline btn-sm btn-icon" title="Edit" style="color:var(--primary);">
                  <i class="bi bi-pencil"></i>
                </a>
                <button onclick="confirmDelete(<?= $s->id ?>, '<?= $s->first_name.' '.$s->last_name ?>')"
                        class="btn btn-sm btn-icon" title="Delete"
                        style="background:#FEE2E2;color:var(--danger);border:none;">
                  <i class="bi bi-trash"></i>
                </button>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php else: ?>
      <div class="empty-state" style="padding:64px 24px;">
        <i class="bi bi-people" style="font-size:56px;color:var(--border);display:block;margin-bottom:16px;"></i>
        <h3>No students found</h3>
        <p style="margin-bottom:16px;">Get started by adding your first student.</p>
        <a href="<?= site_url('students/add') ?>" class="btn btn-primary">
          <i class="bi bi-person-plus-fill"></i> Add Student
        </a>
      </div>
    <?php endif; ?>
  </div>
</div>

<!-- Delete Confirm Modal -->
<div id="deleteModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:9999;align-items:center;justify-content:center;">
  <div style="background:white;border-radius:16px;padding:28px;max-width:380px;width:90%;box-shadow:0 20px 60px rgba(0,0,0,.2);">
    <div style="text-align:center;margin-bottom:20px;">
      <div style="width:56px;height:56px;background:#FEE2E2;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 12px;font-size:24px;color:var(--danger);">
        <i class="bi bi-trash"></i>
      </div>
      <h3 style="font-size:17px;font-weight:700;margin-bottom:6px;">Delete Student?</h3>
      <p style="font-size:13px;color:var(--muted);">Are you sure you want to delete <strong id="deleteStudentName"></strong>? This cannot be undone.</p>
    </div>
    <div style="display:flex;gap:10px;">
      <button onclick="document.getElementById('deleteModal').style.display='none'" class="btn btn-outline w-100">Cancel</button>
      <a id="deleteConfirmBtn" href="#" class="btn btn-danger w-100">Delete</a>
    </div>
  </div>
</div>

<script>
// Search & Filter
const searchInput   = document.getElementById('searchInput');
const statusFilter  = document.getElementById('statusFilter');
const rows          = document.querySelectorAll('.student-row');
const countBadge    = document.getElementById('studentCount');

function filterTable() {
  const q = searchInput.value.toLowerCase();
  const s = statusFilter.value;
  let count = 0;
  rows.forEach(row => {
    const text   = row.textContent.toLowerCase();
    const status = row.dataset.status;
    const show   = (!q || text.includes(q)) && (!s || status === s);
    row.style.display = show ? '' : 'none';
    if (show) count++;
  });
  countBadge.textContent = count + ' Students';
}

searchInput.addEventListener('input', filterTable);
statusFilter.addEventListener('change', filterTable);

// Delete modal
function confirmDelete(id, name) {
  document.getElementById('deleteStudentName').textContent = name;
  document.getElementById('deleteConfirmBtn').href = '<?= site_url("students/delete/") ?>' + id;
  document.getElementById('deleteModal').style.display = 'flex';
}
document.getElementById('deleteModal').addEventListener('click', function(e) {
  if (e.target === this) this.style.display = 'none';
});
</script>
