// Validasi sisi browser. Server PHP tetap melakukan validasi ulang.
document.addEventListener('DOMContentLoaded', () => {
  const loginForm = document.getElementById('loginForm');
  if (loginForm) {
    loginForm.addEventListener('submit', (event) => {
      const username = document.getElementById('username').value.trim();
      const password = document.getElementById('password').value;
      const output = document.getElementById('loginClientError');
      let valid = true;
      output.textContent = '';
      // Struktur percabangan IF sesuai instruksi tugas.
      if (username === '') {
        output.textContent = 'Username wajib diisi.';
        valid = false;
      } else if (password === '') {
        output.textContent = 'Password wajib diisi.';
        valid = false;
      } else if (password.length < 6) {
        output.textContent = 'Password minimal 6 karakter.';
        valid = false;
      }
      if (!valid) event.preventDefault();
    });
  }

  const registerForm = document.getElementById('registerForm');
  if (registerForm) {
    registerForm.addEventListener('submit', (event) => {
      const name = document.getElementById('name').value.trim();
      const username = document.getElementById('regUsername').value.trim();
      const password = document.getElementById('regPassword').value;
      const confirm = document.getElementById('confirmPassword').value;
      const output = document.getElementById('registerClientError');
      let error = '';
      if (name.length < 2) {
        error = 'Nama minimal 2 karakter.';
      } else if (!/^[a-zA-Z0-9_]{4,20}$/.test(username)) {
        error = 'Username harus 4–20 karakter.';
      } else if (password.length < 6) {
        error = 'Password minimal 6 karakter.';
      } else if (password !== confirm) {
        error = 'Konfirmasi password tidak sama.';
      }
      output.textContent = error;
      if (error !== '') event.preventDefault();
    });
  }
});
