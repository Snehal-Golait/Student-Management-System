<div class="breadcrumb">
  <a href="<?= site_url('dashboard') ?>">Dashboard</a>
  <span class="breadcrumb-sep"><i class="bi bi-chevron-right"></i></span>
  <a href="<?= site_url('students') ?>">Students</a>
  <span class="breadcrumb-sep"><i class="bi bi-chevron-right"></i></span>
  <span><?= $student->first_name.' '.$student->last_name ?></span>
</div>

<div style="display:grid;grid-template-columns:300px 1fr;gap:24px;max-width:1000px;">

  <!-- Profile Card -->
  <div>
    <div class="card" style="text-align:center;padding:28px;">
      <div style="margin-bottom:16px;">
        <?php if ($student->photo): ?>
          <img src="<?= base_url('assets/uploads/'.$student->photo) ?>" alt=""
               style="width:80px;height:80px;border-radius:50%;object-fit:cover;border:3px solid var(--border);">
        <?php else: ?>
          <div class="avatar" style="width:80px;height:80px;font-size:28px;margin:0 auto;">
            <?= strtoupper(substr($student->first_name,0,1).substr($student->last_name,0,1)) ?>
          </div>
        <?php endif; ?>
      </div>
      <h2 style="font-size:17px;font-weight:700;color:var(--dark);"><?= $student->first_name.' '.$student->last_name ?></h2>
      <code style="font-size:12px;color:var(--primary);background:var(--primary-light);padding:3px 10px;border-radius:6px;display:inline-block;margin:6px 0;">
        <?= $student->student_id ?>
      </code>
      <?php
      $badges = ['active'=>'badge-success','inactive'=>'badge-secondary','graduated'=>'badge-primary'];
      echo '<div style="margin-top:6px;"><span class="badge '.($badges[$student->status]??'badge-secondary').'">'.ucfirst($student->status).'</span></div>';
      ?>

      <div style="margin-top:20px;text-align:left;border-top:1px solid var(--border);padding-top:16px;">
        <?php $fields = [
          ['bi-envelope','Email',$student->email],
          ['bi-phone','Phone',$student->phone],
          ['bi-calendar3','DOB', $student->dob ? date('d M Y',strtotime($student->dob)) : '—'],
          ['bi-gender-ambiguous','Gender', $student->gender ? ucfirst($student->gender) : '—'],
          ['bi-book-half','Course',$student->course_name ?? '—'],
          ['bi-calendar-check','Enrolled',date('d M Y',strtotime($student->enrollment_date))],
        ];
        foreach ($fields as [$icon,$label,$val]): ?>
        <div style="display:flex;align-items:flex-start;gap:10px;margin-bottom:12px;">
          <i class="bi <?= $icon ?>" style="color:var(--primary);font-size:14px;margin-top:2px;flex-shrink:0;"></i>
          <div>
            <div style="font-size:11px;color:var(--muted);font-weight:600;"><?= $label ?></div>
            <div style="font-size:13px;color:var(--dark-3);font-weight:500;"><?= $val ?></div>
          </div>
        </div>
        <?php endforeach; ?>
        <?php if ($student->address): ?>
        <div style="display:flex;align-items:flex-start;gap:10px;margin-bottom:12px;">
          <i class="bi bi-geo-alt" style="color:var(--primary);font-size:14px;margin-top:2px;flex-shrink:0;"></i>
          <div>
            <div style="font-size:11px;color:var(--muted);font-weight:600;">Address</div>
            <div style="font-size:13px;color:var(--dark-3);"><?= $student->address ?></div>
          </div>
        </div>
        <?php endif; ?>
      </div>

      <div style="display:flex;gap:8px;margin-top:8px;">
        <a href="<?= site_url('students/edit/'.$student->id) ?>" class="btn btn-primary w-100 btn-sm">
          <i class="bi bi-pencil"></i> Edit
        </a>
        <a href="<?= site_url('students') ?>" class="btn btn-outline w-100 btn-sm">
          <i class="bi bi-arrow-left"></i> Back
        </a>
      </div>
    </div>
  </div>

  <!-- Attendance Summary -->
  <div>
    <div class="card">
      <div class="card-header">
        <span class="card-title"><i class="bi bi-calendar-week-fill text-primary"></i> Attendance Summary</span>
      </div>
      <div class="card-body">
        <?php
        $total = 0; $p = 0; $a = 0; $l = 0;
        foreach ($attendance as $att) {
          $total += $att->count;
          if ($att->status == 'present') $p = $att->count;
          if ($att->status == 'absent')  $a = $att->count;
          if ($att->status == 'late')    $l = $att->count;
        }
        $pct = $total > 0 ? round(($p/$total)*100) : 0;
        ?>

        <?php if ($total > 0): ?>
        <div style="display:grid;grid-template-columns:1fr 1fr 1fr 1fr;gap:16px;margin-bottom:24px;">
          <div style="text-align:center;padding:16px;background:var(--bg);border-radius:10px;">
            <div style="font-size:24px;font-weight:800;color:var(--dark);font-family:'Space Grotesk',sans-serif;"><?= $total ?></div>
            <div style="font-size:11px;color:var(--muted);margin-top:2px;">Total Classes</div>
          </div>
          <div style="text-align:center;padding:16px;background:#D1FAE5;border-radius:10px;">
            <div style="font-size:24px;font-weight:800;color:var(--success);font-family:'Space Grotesk',sans-serif;"><?= $p ?></div>
            <div style="font-size:11px;color:#065F46;margin-top:2px;">Present</div>
          </div>
          <div style="text-align:center;padding:16px;background:#FEE2E2;border-radius:10px;">
            <div style="font-size:24px;font-weight:800;color:var(--danger);font-family:'Space Grotesk',sans-serif;"><?= $a ?></div>
            <div style="font-size:11px;color:#991B1B;margin-top:2px;">Absent</div>
          </div>
          <div style="text-align:center;padding:16px;background:#FEF3C7;border-radius:10px;">
            <div style="font-size:24px;font-weight:800;color:var(--warning);font-family:'Space Grotesk',sans-serif;"><?= $l ?></div>
            <div style="font-size:11px;color:#92400E;margin-top:2px;">Late</div>
          </div>
        </div>
        <div>
          <div style="display:flex;justify-content:space-between;margin-bottom:8px;">
            <span style="font-size:13px;font-weight:600;">Attendance Rate</span>
            <span style="font-size:13px;font-weight:700;color:<?= $pct>=75?'var(--success)':'var(--danger)' ?>"><?= $pct ?>%</span>
          </div>
          <div class="progress" style="height:10px;">
            <div class="progress-bar" style="width:<?= $pct ?>%;background:<?= $pct>=75?'linear-gradient(90deg,var(--success),#34D399)':'linear-gradient(90deg,var(--danger),#F87171)' ?>"></div>
          </div>
          <?php if ($pct < 75): ?>
          <div style="margin-top:8px;font-size:12px;color:var(--danger);display:flex;align-items:center;gap:4px;">
            <i class="bi bi-exclamation-triangle-fill"></i> Below required 75% attendance
          </div>
          <?php endif; ?>
        </div>
        <?php else: ?>
        <div class="empty-state">
          <i class="bi bi-calendar3" style="font-size:40px;display:block;margin-bottom:12px;color:var(--border)"></i>
          <h3>No attendance records</h3>
          <p>Attendance hasn't been marked for this student yet.</p>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
