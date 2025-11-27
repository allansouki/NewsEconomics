<footer id="mainFooter" class="text-center py-4 border-top mt-auto">
  <p class="mb-1">
    🧠 Dados em tempo real —
    <strong>CoinGecko</strong> •
    <strong>AwesomeAPI</strong> •
    <strong>GNews API</strong>
  </p>
  <small>
    &copy; {{ date('Y') }} — Desenvolvido por
    <a href="https://souki.dev" target="_blank" class="fw-semibold text-success text-decoration-none">
      Allan Souki
    </a>
  </small>
</footer>

<style>
  /* 🔧 Footer 100% integrado ao modo escuro */
  footer {
    background-color: var(--footer-bg);
    color: var(--footer-text);
    border-top: 1px solid var(--footer-border);
    margin-top: auto;
    transition: all 0.4s ease-in-out;
  }

  /* -------- Tema Claro -------- */
  :root {
    --footer-bg: #f8f9fa;
    --footer-text: #212529;
    --footer-border: rgba(0, 0, 0, 0.1);
  }

  /* -------- Tema Escuro -------- */
  body.dark-mode {
    --footer-bg: #0d1117;
    --footer-text: #e6edf3;
    --footer-border: #30363d;
  }

  footer a {
    color: #198754;
    transition: color 0.3s ease;
  }

  body.dark-mode footer a {
    color: #9ae6b4 !important;
  }

  body.dark-mode footer a:hover {
    color: #58a6ff !important;
  }

  footer strong {
    color: var(--text-color);
  }

  /* 🔲 Remove o branco entre conteúdo e rodapé */
  body, main {
    background-color: var(--bg-color);
  }

  /* 💫 Gradiente sutil no modo escuro */
  body.dark-mode footer {
    background: linear-gradient(180deg, #0d1117 0%, #0a0f12 100%);
  }
</style>
