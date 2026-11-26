(() => {
 const toggle = document.querySelector('.nav-toggle');
 const links = document.getElementById('site-links');
 function closeMenu() { links.classList.remove('is-open'); toggle.setAttribute('aria-expanded','false'); toggle.textContent = 'Menu'; }
 toggle?.addEventListener('click', () => { const open = links.classList.toggle('is-open'); toggle.setAttribute('aria-expanded',String(open)); toggle.textContent = open ? 'Close' : 'Menu'; });
 document.addEventListener('keydown', e => { if (e.key === 'Escape' && links?.classList.contains('is-open')) { closeMenu(); toggle.focus(); } });
 window.addEventListener('resize', () => { if (window.innerWidth > 760 && toggle && links) closeMenu(); });
 document.documentElement.classList.add('js');
 document.querySelectorAll('[data-password-toggle]').forEach(button => {
  button.addEventListener('click', () => { const input = document.getElementById(button.dataset.passwordToggle); if (!input) return; const visible = input.type === 'password'; input.type = visible ? 'text' : 'password'; button.textContent = visible ? 'Hide' : 'Show'; button.setAttribute('aria-pressed',String(visible)); });
 });
 const dialog = document.getElementById('confirm-dialog');
 let pending = null;
 document.querySelectorAll('form[data-confirm]').forEach(form => {
  form.addEventListener('submit', e => {
   if (form.dataset.confirmed === 'true') return;
   if (!dialog || typeof dialog.showModal !== 'function') { if (!window.confirm(form.dataset.confirm)) e.preventDefault(); return; }
   e.preventDefault(); pending = form; dialog.querySelector('[data-confirm-text]').textContent = form.dataset.confirm; dialog.showModal();
  });
 });
 dialog?.querySelector('[data-confirm-cancel]')?.addEventListener('click', () => { dialog.close(); pending = null; });
 dialog?.querySelector('[data-confirm-accept]')?.addEventListener('click', () => { if (!pending) return; const form = pending; pending = null; dialog.close(); form.dataset.confirmed = 'true'; form.requestSubmit(); });
 document.querySelectorAll('input[type=file][data-preview]').forEach(input => {
  input.addEventListener('change', () => {
   input.setCustomValidity('');
   const file = input.files?.[0]; const img = document.getElementById(input.dataset.preview); if (!file || !img) return;
   if (file.size > 2097152 || !['image/jpeg','image/png'].includes(file.type)) { input.setCustomValidity('Choose a JPG or PNG image no larger than 2MB.'); input.reportValidity(); return; }
   input.setCustomValidity(''); const url = URL.createObjectURL(file); img.src = url; img.hidden = false; img.onload = () => URL.revokeObjectURL(url);
  });
 });
})();
