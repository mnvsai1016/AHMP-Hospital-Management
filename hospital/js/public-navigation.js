const picker = document.createElement('dialog');
picker.id = 'role-picker';
picker.setAttribute('aria-labelledby', 'role-picker-title');
picker.innerHTML = `
  <div class="picker-heading">
    <h2 id="role-picker-title">Choose your portal</h2>
    <form method="dialog"><button type="submit" autofocus>Close</button></form>
  </div>
  <div class="role-grid">
    <article class="role-card patient">
      <span class="role-icon" aria-hidden="true">&#xf007;</span>
      <h3>Patient Portal</h3>
      <p>Book, view, or cancel an appointment and see your care history.</p>
      <a class="button" href="/login.html?role=patient">Patient sign in</a>
    </article>
    <article class="role-card doctor">
      <span class="role-icon" aria-hidden="true">&#xf0f0;</span>
      <h3>Doctor Portal</h3>
      <p>See your appointments, review patient records, and document visits.</p>
      <a class="button" href="/login.html?role=doctor">Doctor sign in</a>
    </article>
    <article class="role-card admin">
      <span class="role-icon" aria-hidden="true">&#xf0c0;</span>
      <h3>Admin Portal</h3>
      <p>Manage doctors, bed assignments, and hospital reports.</p>
      <a class="button" href="/login.html?role=admin">Admin sign in</a>
    </article>
  </div>`;

document.body.append(picker);
const trigger = document.querySelector('.portal-trigger');
trigger.setAttribute('aria-expanded', 'false');
trigger.addEventListener('click', () => {
  picker.showModal();
  trigger.setAttribute('aria-expanded', 'true');
});
picker.addEventListener('close', () => trigger.setAttribute('aria-expanded', 'false'));
picker.addEventListener('click', (event) => {
  if (event.target !== picker) return;
  const bounds = picker.getBoundingClientRect();
  if (event.clientX < bounds.left || event.clientX > bounds.right ||
      event.clientY < bounds.top || event.clientY > bounds.bottom) picker.close();
});
