<?php $editing = isset($student); ?>

<div class="breadcrumb">
  <a href="<?= site_url('dashboard') ?>">Dashboard</a>
  <span class="breadcrumb-sep"><i class="bi bi-chevron-right"></i></span>
  <a href="<?= site_url('students') ?>">Students</a>
  <span class="breadcrumb-sep"><i class="bi bi-chevron-right"></i></span>
  <span><?= $editing ? 'Edit Student' : 'Add Student' ?></span>
</div>

<div style="max-width:860px;">
  <div class="card">
    <div class="card-header">
      <span class="card-title">
        <i class="bi <?= $editing ? 'bi-pencil-square' : 'bi-person-plus-fill' ?> text-primary"></i>
        <?= $editing ? 'Edit Student — '.$student->first_name.' '.$student->last_name : 'Add New Student' ?>
      </span>
    </div>
    <div class="card-body">

      <?php if (isset($error)): ?>
      <div class="alert alert-danger"><i class="bi bi-exclamation-circle-fill"></i><?= $error ?></div>
      <?php endif; ?>

      <?= form_open($editing ? 'students/edit/'.$student->id : 'students/add') ?>

        <!-- Section: Personal Info -->
        <div style="margin-bottom:24px;">
          <div style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:var(--muted);margin-bottom:16px;padding-bottom:8px;border-bottom:1px solid var(--border);">
            <i class="bi bi-person-fill me-2"></i>Personal Information
          </div>
          <div class="form-row">
            <div class="form-group">
              <label class="form-label">First Name <span style="color:var(--danger)">*</span></label>
              <input type="text" name="first_name" class="form-control"
                     placeholder="e.g. Alice"
                     value="<?= $editing ? $student->first_name : set_value('first_name') ?>" required>
            </div>
            <div class="form-group">
              <label class="form-label">Last Name <span style="color:var(--danger)">*</span></label>
              <input type="text" name="last_name" class="form-control"
                     placeholder="e.g. Johnson"
                     value="<?= $editing ? $student->last_name : set_value('last_name') ?>" required>
            </div>
          </div>
          <div class="form-row">
            <div class="form-group">
              <label class="form-label">Date of Birth</label>
              <input type="date" name="dob" class="form-control"
                     value="<?= $editing ? $student->dob : set_value('dob') ?>">
            </div>
            <div class="form-group">
              <label class="form-label">Gender</label>
              <select name="gender" class="form-control">
                <option value="">— Select —</option>
                <?php foreach (['male','female','other'] as $g): ?>
                <option value="<?= $g ?>" <?= ($editing && $student->gender==$g)||set_value('gender')==$g?'selected':'' ?>>
                  <?= ucfirst($g) ?>
                </option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>
          <div class="form-group">
            <label class="form-label">Address</label>
            <textarea name="address" class="form-control" rows="2"
                      placeholder="Full address..."><?= $editing ? $student->address : set_value('address') ?></textarea>
          </div>
        </div>

        <!-- Section: Contact & Academic -->
        <div style="margin-bottom:24px;">
          <div style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:var(--muted);margin-bottom:16px;padding-bottom:8px;border-bottom:1px solid var(--border);">
            <i class="bi bi-envelope-fill me-2"></i>Contact & Academic
          </div>
          <div class="form-row">
            <div class="form-group">
              <label class="form-label">Student ID <span style="color:var(--danger)">*</span></label>
              <input type="text" name="student_id" class="form-control"
                     placeholder="e.g. STU001"
                     value="<?= $editing ? $student->student_id : set_value('student_id') ?>" required>
            </div>
            <div class="form-group">
              <label class="form-label">Email Address <span style="color:var(--danger)">*</span></label>
              <input type="email" name="email" class="form-control"
                     placeholder="student@example.com"
                     value="<?= $editing ? $student->email : set_value('email') ?>" required>
            </div>
          </div>
          <div class="form-row">
            <div class="form-group">
              <label class="form-label">Phone <span style="color:var(--danger)">*</span></label>
              <input type="text" name="phone" class="form-control"
                     placeholder="e.g. 9876543210"
                     value="<?= $editing ? $student->phone : set_value('phone') ?>" required>
            </div>
            <div class="form-group">
              <label class="form-label">Course <span style="color:var(--danger)">*</span></label>
              <select name="course_id" class="form-control" required>
                <option value="">— Select Course —</option>
                <?php foreach ($courses as $c): ?>
                <option value="<?= $c->id ?>"
                  <?= ($editing && $student->course_id==$c->id)||set_value('course_id')==$c->id?'selected':'' ?>>
                  <?= $c->course_code ?> — <?= $c->course_name ?>
                </option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>
          <div class="form-row">
            <div class="form-group">
              <label class="form-label">Enrollment Date</label>
              <input type="date" name="enrollment_date" class="form-control"
                     value="<?= $editing ? $student->enrollment_date : date('Y-m-d') ?>">
            </div>
            <div class="form-group">
              <label class="form-label">Status</label>
              <select name="status" class="form-control">
                <?php foreach (['active','inactive','graduated'] as $st): ?>
                <option value="<?= $st ?>"
                  <?= ($editing && $student->status==$st)||(!$editing && $st=='active')?'selected':'' ?>>
                  <?= ucfirst($st) ?>
                </option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>
        </div>

        <!-- Section: Photo -->
        <div style="margin-bottom:28px;">
          <div style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:var(--muted);margin-bottom:16px;padding-bottom:8px;border-bottom:1px solid var(--border);">
            <i class="bi bi-image me-2"></i>Profile Photo (optional)
          </div>
          <input type="file" name="photo" class="form-control" accept="image/*" style="padding:8px;">
          <?php if ($editing && $student->photo): ?>
            <div style="margin-top:10px;">
              <img src="<?= base_url('assets/uploads/'.$student->photo) ?>" alt="Photo"
                   style="width:64px;height:64px;border-radius:50%;object-fit:cover;border:2px solid var(--border);">
            </div>
          <?php endif; ?>
        </div>

        <!-- Buttons -->
        <div style="display:flex;gap:12px;">
          <button type="submit" class="btn btn-primary">
            <i class="bi bi-<?= $editing ? 'save' : 'person-plus-fill' ?>"></i>
            <?= $editing ? 'Update Student' : 'Add Student' ?>
          </button>
          <a href="<?= site_url('students') ?>" class="btn btn-outline">
            <i class="bi bi-arrow-left"></i> Cancel
          </a>
        </div>

      <?= form_close() ?>
    </div>
  </div>
</div>
