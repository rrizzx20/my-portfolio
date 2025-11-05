function showSection(id) {
  var sections = document.querySelectorAll('.halaman-section');
  sections.forEach(function(sec) {
    sec.style.display = 'none';
  });
  document.getElementById(id).style.display = 'block';
}

if (document.getElementById('beranda')) {
  showSection('beranda');
}
const form = document.getElementById('formKontak');

form.addEventListener('submit', function(e) {
  e.preventDefault();


  document.getElementById('namaError').textContent = '';
  document.getElementById('emailError').textContent = '';
  document.getElementById('hpError').textContent = '';
  document.getElementById('pesanError').textContent = '';

  let valid = true;
  const nama = document.getElementById('nama').value.trim();
  const email = document.getElementById('email').value.trim();
  const hp = document.getElementById('hp').value.trim();
  const pesan = document.getElementById('pesan').value.trim();

  if (nama === '') {
    document.getElementById('namaError').textContent = 'Nama wajib diisi!';
    valid = false;
  }
  if (email === '') {
    document.getElementById('emailError').textContent = 'Email wajib diisi!';
    valid = false;
  } else if (!/^\S+@\S+\.\S+$/.test(email)) {
    document.getElementById('emailError').textContent = 'Format email tidak valid!';
    valid = false;
  }
  if (hp === '') {
    document.getElementById('hpError').textContent = 'No. HP wajib diisi!';
    valid = false;
  } else if (!/^08[0-9]{8,13}$/.test(hp)) {
    document.getElementById('hpError').textContent = 'No. HP harus diawali 08 dan 10-15 digit!';
    valid = false;
  }
  if (pesan === '') {
    document.getElementById('pesanError').textContent = 'Pesan wajib diisi!';
    valid = false;
  }
  if (!valid) return;

  const waNumber = '6282220184632';
  const waMessage = `Halo Admin,%0ANama: ${nama}%0AEmail: ${email}%0ANo HP: ${hp}%0APesan: ${pesan}`;
  const waUrl = `https://wa.me/${waNumber}?text=${waMessage}`;
  window.open(waUrl, '_blank');

  window.open(`https://wa.me/${waNumber}?text=${waMessage}`, '_blank');
});
