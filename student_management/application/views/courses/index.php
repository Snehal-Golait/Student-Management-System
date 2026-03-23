<div class="section-header">
  <div>
    <div class="breadcrumb">
      <a href="<?= site_url('dashboard') ?>">Dashboard</a>
      <span class="breadcrumb-sep"><i class="bi bi-chevron-right"></i></span>
      <span>Courses</span>
    </div>
  </div>
  <a href="<?= site_url('courses/add') ?>" class="btn btn-primary">
    <i class="bi bi-plus-lg"></i> Add Course
  </a>
</div>

<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:20px;">
<?php if ($courses): ?>
  <?php
  $colors = [
    ['#EEF2FF','#4F46E5','#818CF8'],
    ['#D1FAE5','#059669','#34D399'],
    ['#FEF3C7','#D97706','#FCD34D'],
    ['#FEE2E2','#DC2626','#F87171'],
    ['#CFFAFE','#0891B2','#22D3EE'],
    ['#F3E8FF','#7C3AED','#A78BFA'],
  ];
  foreach ($courses as $i => $c):
    $col = $colors[$i % count($colors)];
  ?>
  <div class="card" style="border-top:4px solid <?= $col[1] ?>;transition:transform .2s,box-shadow .2s;"
       onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='var(--shadow-md)'"
       onmouseout="this.style.transform='';this.style.boxShadow=''">
    <div class="card-body">
      <div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:12px;">
        <div style="width:44px;height:44px;background:<?= $col[0] ?>;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:20px;color:<?= $col[1] ?>;">
          <i class="bi bi-book-half"></i>
        </div>
        <div style="display:flex;gap:6px;align-items:center;">
          <span class="badge <?= $c->status=='active'?'badge-success':'badge-secondary' ?>">
            <?= ucfirst($c->status) ?>
          </span>
        </div>
      </div>

      <div style="margin-bottom:12px;">
        <span style="font-size:11px;font-weight:700;color:<?= $col[1] ?>;background:<?= $col[0] ?>;padding:2px 8px;border-radius:6px;">
          <?= $c->course_code ?>
        </span>
        <h3 style="font-size:15px;font-weight:700;color:var(--dark);margin-top:8px;margin-bottom:4px;"><?= $c->course_name ?></h3>
        <p style="font-size:12px;color:var(--muted);line-height:1.5;">
          <?= $c->description ? substr($c->description, 0, 90).(strlen($c->description)>90?'...':'') : 'No description' ?>
        </p>
      </div>

      <div style="display:flex;align-items:center;gap:16px;margin-bottom:16px;padding:10px 0;border-top:1px solid var(--border);border-bottom:1px solid var(--border);">
        <div style="text-align:center;flex:1;">
          <div style="font-size:18px;font-weight:800;color:var(--dark);font-family:'Space Grotesk',sans-serif;"><?= $c->credits ?></div>
          <div style="font-size:10px;color:var(--muted);font-weight:600;text-transform:uppercase;">Credits</div>
        </div>
        <div style="width:1px;height:32px;background:var(--border);"></div>
        <div style="text-align:center;flex:1;">
          <div style="font-size:18px;font-weight:800;color:<?= $col[1] ?>;font-family:'Space Grotesk',sans-serif;"><?= $c->student_count ?></div>
          <div style="font-size:10px;color:var(--muted);font-weight:600;text-transform:uppercase;">Students</div>
        </div>
      </div>

      <div style="display:flex;gap:8px;">
        <a href="<?= site_url('courses/edit/'.$c->id) ?>" class="btn btn-outline btn-sm" style="flex:1;justify-content:center;">
          <i class="bi bi-pencil"></i> Edit
        </a>
        <button onclick="confirmDeleteCourse(<?= $c->id ?>, '<?= htmlspecialchars($c->course_name) ?>')"
                class="btn btn-sm btn-icon" style="background:#FEE2E2;color:var(--danger);border:none;" title="Delete">
          <i class="bi bi-trash"></i>
        </button>
      </div>
    </div>
  </div>
  <?php endforeach; ?>
<?php else: ?>
  <div class="card" style="grid-column:1/-1;">
    <div class="empty-state" style="padding:64px">
      <i class="bi bi-book" style="font-size:56px;color:var(--border);display:block;margin-bottom:16px;"></i>
      <h3>No courses found</h3>
      <p style="margin-bottom:16px;">Add your first course to get started.</p>
      <a href="<?= site_url('courses/add') ?>" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Add Course
      </a>
    </div>
  </div>
<?php endif; ?>
</div>

<!-- Delete Modal -->
<div id="deleteCourseModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:9999;align-items:center;justify-content:center;">
  <div style="background:white;border-radius:16px;padding:28px;max-width:380px;width:90%;">
    <div style="text-align:center;margin-bottom:20px;">
      <div style="width:56px;height:56px;background:#FEE2E2;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 12px;font-size:24px;color:var(--danger);">
        <i class="bi bi-trash"></i>
      </div>
      <h3 style="font-size:17px;font-weight:700;margin-bottom:6px;">Delete Course?</h3>
      <p style="font-size:13px;color:var(--muted);">Delete <strong id="deleteCourseNameSpan"></strong>? Students enrolled may lose their course assignment.</p>
    </div>
    <div style="display:flex;gap:10px;">
      <button onclick="document.getElementById('deleteCourseModal').style.display='none'" class="btn btn-outline w-100">Cancel</button>
      <a id="deleteCourseConfirmBtn" href="#" class="btn btn-danger w-100">Delete</a>
    </div>
  </div>
</div>

<script>
function confirmDeleteCourse(id, name) {
  document.getElementById('deleteCourseNameSpan').textContent = name;
  document.getElementById('deleteCourseConfirmBtn').href = '<?= site_url("courses/delete/") ?>' + id;
  document.getElementById('deleteCourseModal').style.display = 'flex';
}
document.getElementById('deleteCourseModal').addEventListener('click', function(e) {
  if (e.target === this) this.style.display = 'none';
});
</script>
