<?php include __DIR__.'/../includes/header.php'; ?>
<section style="margin:2rem 0;max-width:640px">
  <h2 class="section-title">Create your account</h2>
  <form class="form-grid two">
    <div>
      <label class="label">Full name</label>
      <input class="input" />
    </div>
    <div>
      <label class="label">Phone</label>
      <input class="input" />
    </div>
    <div>
      <label class="label">Email</label>
      <input class="input" type="email" />
    </div>
    <div>
      <label class="label">Password</label>
      <input class="input" type="password" />
    </div>
    <div>
      <label class="label">Role</label>
      <select class="input">
        <option>buyer</option>
        <option>seller</option>
      </select>
    </div>
    <div>
      <label class="label">Address</label>
      <input class="input" />
    </div>
    <button class="btn" type="submit">Sign up</button>
  </form>
</section>
<?php include __DIR__.'/../includes/footer.php'; ?>