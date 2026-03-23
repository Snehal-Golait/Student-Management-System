<?php $editing = isset($course); ?>

<div class="breadcrumb">
  <a href="<?= site_url('dashboard') ?>">Dashboard</a>
  <span class="breadcrumb-sep"><i class="bi bi-chevron-right"></i></span>
  <a href="<?= site_url('courses') ?>">Courses</a>
  <span class="breadcrumb-sep"><i class="bi bi-chevron-right"></i></span>
  <span><?= $editing ? 'Edit Course' : 'Add Course' ?></span>
</div>

<div style="max-width:600px;">
  <div class="card">
    <div class="card-header">
      <span class="card-title">
        <i class="bi bi-book-half text-primary"></i>
        <?= $editing ? 'Edit Course' : 'Add New Course' ?>
      </span>
    </div>
    <div class="card-body">

      <?php if (isset($error)): ?>
      <div class="alert alert-danger"><i class="bi bi-exclamation-circle-fill"></i><?= $error ?></div>
      <?php endif; ?>

      <?= form_open($editing ? 'courses/edit/'.$course->id : 'courses/add') ?>

        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Course Code <span style="color:var(--danger)">*</span></label>
            <input type="text" name="course_code" class="form-control"
                   placeholder="e.g. CS101"
                   value="<?= $editing ? $course->course_code : set_value('course_code') ?>" required>
          </div>
          <div class="form-group">
            <label class="form-label">Credits <span style="color:var(--danger)">*</span></label>
            <input type="number" name="credits" class="form-control"
                   placeholder="e.g. 3" min="1" max="10"
                   value="<?= $editing ? $course->credits : set_value('credits', 3) ?>" required>
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">Course Name <span style="color:var(--danger)">*</span></label>
          <input type="text" name="course_name" class="form-control"
                 placeholder="e.g. Introduction to Computer Science"
                 value="<?= $editing ? $course->course_name : set_value('course_name') ?>" required>
        </div>

        <div class="form-group">
          <label class="form-label">Description</label>
          <textarea name="description" class="form-control" rows="3"
                    placeholder="Brief description of the course..."><?= $editing ? $course->description : set_value('description') ?></textarea>
        </div>

        <div class="form-group">
          <label class="form-label">Status</label>
          <select name="status" class="form-control">
            <option value="active"   <?= ($editing && $course->status=='active')  ||(!$editing)?'selected':'' ?>>Active</option>
            <option value="inactive" <?= ($editing && $course->status=='inactive')?'selected':'' ?>>Inactive</option>
          </select>
        </div>

        <div style="display:flex;gap:12px;margin-top:8px;">
          <button type="submit" class="btn btn-primary">
            <i class="bi bi-save"></i>
            <?= $editing ? 'Update Course' : 'Add Course' ?>
          </button>
          <a href="<?= site_url('courses') ?>" class="btn btn-outline">
            <i class="bi bi-arrow-left"></i> Cancel
          </a>
        </div>

      <?= form_close() ?>
    </div>
  </div>
</div>
