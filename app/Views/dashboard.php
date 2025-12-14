<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Virtual Assistant</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: #f5f6fa;
    }
    .card-app {
      cursor: pointer;
      transition: 0.2s;
    }
    .card-app:hover {
      transform: translateY(-5px);
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    .chat-toggle {
        position: fixed;
        bottom: 20px;
        right: 20px;
        width: 55px;
        height: 55px;
        border-radius: 50%;
        background: #0d6efd;
        color: white;
        border: none;
        font-size: 24px;
        z-index: 999;
    }

    .chat-box {
        position: fixed;
        bottom: 85px;
        right: 20px;
        width: 320px;
        display: none;
        z-index: 999;
    }

  </style>
</head>
<body>

<div class="container py-4">

  <!-- Header -->
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">Dashboard ERP Sekolah</h4>
    <a href="<?= base_url('login/logout') ?>" 
       class="btn btn-danger btn-sm"
       onclick="return confirm('Yakin ingin logout?')">
      Logout
    </a>
  </div>

  <div class="row g-4">
    <!-- Absensi -->
    <div class="col-md-3">
      <div class="card card-app" onclick="location.href='<?= base_url('absen/absen/dashboard') ?>'">
        <div class="card-body text-center">
          <h6>Aplikasi Absensi</h6>
          <p class="text-muted small">Kelola kehadiran Siswa dan Guru</p>
        </div>
      </div>
    </div>

    <!-- Olimpiade -->
    <div class="col-md-3">
      <div class="card card-app" onclick="location.href='<?= base_url('olimpiade/dashboard') ?>'">
        <div class="card-body text-center">
          <h6>Aplikasi Olimpiade</h6>
          <p class="text-muted small">Mengelola Data Olimpiade</p>
        </div>
      </div>
    </div>
  </div>
  <pre></pre>


</div>
<!-- Button Chat -->
<button class="chat-toggle" onclick="toggleChat()">💬</button>
<div class="card chat-box" id="chatBoxContainer">
  <div class="card-header bg-primary text-white d-flex justify-content-between">
    <span>Virtual Assistant</span>
    <span style="cursor:pointer" onclick="toggleChat()">✕</span>
  </div>

  <div class="card-body" id="chatBox" style="height:250px; overflow-y:auto;">
    <div class="mb-2">
      <strong>Bot:</strong> Hai <?= session('nama_user') ?> 👋<br>
      Ada yang bisa aku bantu?
      <div id="keywordArea"></div>
    </div>
  </div>

  <div class="card-footer">
    <div class="input-group input-group-sm">
      <input type="text" id="chatInput" class="form-control" placeholder="Ketik perintah...">
      <button class="btn btn-primary" onclick="sendChat()">Kirim</button>
    </div>
  </div>
</div>


</div>

<script>
function sendKeyword(keyword) {
  let chatBox = document.getElementById('chatBox');

  chatBox.innerHTML += `
    <div class="mb-2 text-end">
      <strong>Kamu:</strong> ${keyword}
    </div>
  `;

  fetch('<?= base_url('assistant/getData') ?>', {
    method: 'POST',
    headers: {'Content-Type': 'application/json'},
    body: JSON.stringify({keyword: keyword})
  })
  .then(res => res.text())
  .then(data => {
    chatBox.innerHTML += `
      <div class="mb-2">
        <strong>Bot:</strong><br>${data}
      </div>
    `;
    chatBox.scrollTop = chatBox.scrollHeight;
  });
}
</script>
<script>
function sendChat(message = null) {
  const input = document.getElementById('chatInput');
  if (!message) message = input.value.trim();
  if (message === '') return;

  let chatBox = document.getElementById('chatBox');

  chatBox.innerHTML += `
    <div class="mb-2 text-end">
      <strong>Kamu:</strong> ${message}
    </div>
  `;

  input.value = '';

  fetch('<?= base_url('assistant/chat') ?>', {
    method: 'POST',
    headers: {'Content-Type': 'application/json'},
    body: JSON.stringify({message: message})
  })
  .then(res => res.text())
  .then(data => {
    chatBox.innerHTML += `
      <div class="mb-2">
        <strong>Bot:</strong><br>
        ${data}
        ${renderKeywords()}
      </div>
    `;
    chatBox.scrollTop = chatBox.scrollHeight;
  });
}
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
  document.getElementById('keywordArea').innerHTML = renderKeywords();
});
</script>

<script>
function toggleChat() {
  const chat = document.getElementById('chatBoxContainer');
  chat.style.display = chat.style.display === 'none' || chat.style.display === '' 
    ? 'block' 
    : 'none';
}
</script>

<script>
function renderKeywords() {
  return `
    <div class="mt-2">
      <button class="btn btn-outline-primary btn-sm" onclick="sendChat('absensi')">Absensi</button>
      <button class="btn btn-outline-primary btn-sm" onclick="sendChat('olimpiade')">Olimpiade</button>
      <button class="btn btn-outline-danger btn-sm ms-1" onclick="sendChat('reset')">Reset</button>
    </div>
  `;
}

</script>

</body>
</html>
