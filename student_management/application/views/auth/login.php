<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login – EduManage SMS</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
body{font-family:'Plus Jakarta Sans',sans-serif;min-height:100vh;background:#0F172A;display:flex;align-items:stretch}

/* Left Panel */
.login-left{
  flex:1;
  background:linear-gradient(140deg,#1E293B 0%,#0F172A 100%);
  display:flex;flex-direction:column;justify-content:center;align-items:center;
  padding:48px;position:relative;overflow:hidden;
}
.login-left::before{
  content:'';position:absolute;top:-100px;left:-100px;
  width:400px;height:400px;
  background:radial-gradient(circle,rgba(79,70,229,.25) 0%,transparent 70%);
  border-radius:50%;
}
.login-left::after{
  content:'';position:absolute;bottom:-80px;right:-80px;
  width:300px;height:300px;
  background:radial-gradient(circle,rgba(6,182,212,.2) 0%,transparent 70%);
  border-radius:50%;
}
.brand-wrap{text-align:center;position:relative;z-index:2}
.brand-icon-lg{
  width:72px;height:72px;
  background:linear-gradient(135deg,#4F46E5,#06B6D4);
  border-radius:20px;display:flex;align-items:center;justify-content:center;
  font-size:32px;color:white;margin:0 auto 20px;
  box-shadow:0 12px 40px rgba(79,70,229,.4);
}
.brand-name{
  font-family:'Space Grotesk',sans-serif;
  font-size:28px;font-weight:700;color:white;letter-spacing:-.5px;
}
.brand-sub{font-size:13px;color:rgba(255,255,255,.4);margin-top:4px;}

.features{margin-top:48px;display:flex;flex-direction:column;gap:16px;width:100%;max-width:320px;position:relative;z-index:2;}
.feature{display:flex;align-items:center;gap:14px;padding:14px 18px;background:rgba(255,255,255,.05);border-radius:12px;border:1px solid rgba(255,255,255,.08);}
.feature-icon{width:36px;height:36px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:15px;flex-shrink:0;}
.feature-icon.a{background:rgba(79,70,229,.2);color:#818CF8;}
.feature-icon.b{background:rgba(16,185,129,.2);color:#34D399;}
.feature-icon.c{background:rgba(245,158,11,.2);color:#FCD34D;}
.feature-icon.d{background:rgba(6,182,212,.2);color:#22D3EE;}
.feature-text strong{display:block;font-size:13px;font-weight:600;color:rgba(255,255,255,.85);}
.feature-text span{font-size:11px;color:rgba(255,255,255,.4);}

/* Right Panel */
.login-right{
  width:480px;flex-shrink:0;
  background:white;
  display:flex;flex-direction:column;justify-content:center;
  padding:48px 52px;
}
.login-greeting{margin-bottom:32px;}
.login-greeting h2{font-family:'Space Grotesk',sans-serif;font-size:26px;font-weight:700;color:#0F172A;letter-spacing:-.5px;}
.login-greeting p{font-size:13px;color:#64748B;margin-top:6px;}

.form-group{margin-bottom:18px;}
.form-label{display:block;font-size:12.5px;font-weight:600;color:#334155;margin-bottom:6px;}
.input-wrap{position:relative;}
.input-wrap i{position:absolute;left:14px;top:50%;transform:translateY(-50%);color:#94A3B8;font-size:15px;}
.form-control{
  width:100%;padding:11px 14px 11px 40px;
  border:1.5px solid #E2E8F0;border-radius:10px;
  font-size:13.5px;color:#0F172A;background:white;
  transition:all .2s;outline:none;
  font-family:'Plus Jakarta Sans',sans-serif;
}
.form-control:focus{border-color:#4F46E5;box-shadow:0 0 0 3px rgba(79,70,229,.12);}
.form-control::placeholder{color:#CBD5E1;}

.btn-login{
  width:100%;padding:12px;
  background:linear-gradient(135deg,#4F46E5,#6366F1);
  color:white;border:none;border-radius:10px;
  font-size:14px;font-weight:700;
  font-family:'Plus Jakarta Sans',sans-serif;
  cursor:pointer;transition:all .2s;
  box-shadow:0 4px 16px rgba(79,70,229,.35);
  margin-top:4px;
}
.btn-login:hover{transform:translateY(-1px);box-shadow:0 8px 24px rgba(79,70,229,.4);}
.btn-login:active{transform:none;}

.alert-error{
  background:#FEE2E2;color:#991B1B;
  border:1px solid #FECACA;border-radius:10px;
  padding:12px 16px;font-size:13px;font-weight:500;
  margin-bottom:20px;display:flex;align-items:center;gap:8px;
}

.demo-creds{
  margin-top:28px;padding:16px;
  background:#F8FAFC;border-radius:10px;
  border:1px dashed #CBD5E1;
}
.demo-creds h4{font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:#94A3B8;margin-bottom:10px;}
.cred-row{display:flex;align-items:center;justify-content:space-between;margin-bottom:6px;}
.cred-row:last-child{margin-bottom:0;}
.cred-label{font-size:12px;color:#64748B;font-weight:500;}
.cred-value{font-size:12px;font-weight:700;color:#4F46E5;background:#EEF2FF;padding:2px 8px;border-radius:6px;font-family:monospace;}

.login-footer{margin-top:32px;text-align:center;font-size:12px;color:#94A3B8;}

@media(max-width:768px){
  .login-left{display:none;}
  .login-right{width:100%;}
}
</style>
</head>
<body>

<div class="login-left">
  <div class="brand-wrap">
    <div class="brand-icon-lg"><i class="bi bi-mortarboard-fill"></i></div>
    <div class="brand-name">EduManage</div>
    <div class="brand-sub">Student Management System</div>
  </div>
  <div class="features">
    <div class="feature">
      <div class="feature-icon a"><i class="bi bi-people-fill"></i></div>
      <div class="feature-text">
        <strong>Student Records</strong>
        <span>Complete CRUD operations for all student data</span>
      </div>
    </div>
    <div class="feature">
      <div class="feature-icon b"><i class="bi bi-calendar-check-fill"></i></div>
      <div class="feature-text">
        <strong>Attendance Tracking</strong>
        <span>Mark and monitor daily attendance easily</span>
      </div>
    </div>
    <div class="feature">
      <div class="feature-icon c"><i class="bi bi-book-half"></i></div>
      <div class="feature-text">
        <strong>Course Management</strong>
        <span>Organize courses, credits and enrollments</span>
      </div>
    </div>
    <div class="feature">
      <div class="feature-icon d"><i class="bi bi-bar-chart-fill"></i></div>
      <div class="feature-text">
        <strong>Reports & Analytics</strong>
        <span>Visual dashboards and attendance reports</span>
      </div>
    </div>
  </div>
</div>

<div class="login-right">
  <div class="login-greeting">
    <h2>Welcome back 👋</h2>
    <p>Sign in to your account to continue</p>
  </div>

  <?php if (isset($error)): ?>
  <div class="alert-error"><i class="bi bi-exclamation-circle-fill"></i><?= $error ?></div>
  <?php endif; ?>

  <?= form_open('login') ?>
    <div class="form-group">
      <label class="form-label">Email Address</label>
      <div class="input-wrap">
        <i class="bi bi-envelope"></i>
        <input type="email" name="email" class="form-control"
               placeholder="admin@sms.com"
               value="<?= set_value('email') ?>" required>
      </div>
    </div>
    <div class="form-group">
      <label class="form-label">Password</label>
      <div class="input-wrap">
        <i class="bi bi-lock"></i>
        <input type="password" name="password" class="form-control"
               placeholder="••••••••" required>
      </div>
    </div>
    <?= form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash()) ?>
    <button type="submit" class="btn-login">
      <i class="bi bi-arrow-right-circle-fill" style="margin-right:6px"></i> Sign In
    </button>
  <?= form_close() ?>

  <div class="demo-creds">
    <h4>🔑 Demo Credentials</h4>
    <div class="cred-row">
      <span class="cred-label">Admin Email</span>
      <span class="cred-value">admin@sms.com</span>
    </div>
    <div class="cred-row">
      <span class="cred-label">Password</span>
      <span class="cred-value">password</span>
    </div>
  </div>

  <div class="login-footer">EduManage SMS &copy; <?= date('Y') ?> &nbsp;·&nbsp; Built with CodeIgniter 3</div>
</div>

</body>
</html>
