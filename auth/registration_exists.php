<?php include __DIR__ . '/../includes/header.php'; ?>
<section class="container" style="display:flex;justify-content:center;align-items:center;height:80vh;">
  <div style="background:var(--card);border:1px solid var(--ring);border-radius:20px;box-shadow:var(--shadow);padding:3rem 2.5rem;text-align:center;max-width:420px;">
    <h2 style="color:var(--warning);margin-bottom:.8rem;font-size:1.8rem;">⚠️ Account Already Exists</h2>
    <p style="color:var(--muted);margin-bottom:1.6rem;font-size:1.05rem;">This email is already registered. Please log in to continue.</p>
    <a href="login.php" class="btn">Go to Login →</a>
  </div>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
