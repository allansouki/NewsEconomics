let lastScroll = 0;

window.addEventListener("scroll", () => {
    const currentScroll = window.pageYOffset;

    if (currentScroll > lastScroll) {
        // rolando para baixo -> esconder ticker
        document.querySelector(".ticker-section").classList.add("ticker-hidden");
    } else {
        // rolando para cima -> mostrar ticker
        document.querySelector(".ticker-section").classList.remove("ticker-hidden");
    }

    lastScroll = currentScroll;
});





// =========================================================
// 📰 PAINEL ECONÔMICO — VERSÃO PREMIUM OTIMIZADA
// =========================================================

// Estado global
let noticias = [];
let pagina = 1;
const limite = 6;

// =========================================================
// 🌗 APLICA O TEMA SALVO ANTES DE RENDERIZAR A PÁGINA
// =========================================================
(() => {
  const savedTheme = localStorage.getItem('theme');
  const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
  const html = document.documentElement;

  html.classList.toggle('dark-mode', savedTheme === 'dark' || (!savedTheme && prefersDark));
})();

// =========================================================
// 🔄 FUNÇÃO GENÉRICA PARA SETAR TICKER ITEM
// =========================================================
function tickerItem(nome, item) {
  const tendencia = item.tendencia === 'up';
  const simbolo = tendencia ? '▲' : '▼';
  const classe = tendencia ? 'ticker-up' : 'ticker-down';

  return `
    <div class="ticker-item ${classe}">
      <img src="${item.img}" alt="${nome}">
      <strong>${nome}</strong>
      R$${parseFloat(item.preco_brl).toLocaleString('pt-BR', { minimumFractionDigits: 2 })}
      <span>${simbolo}</span>
    </div>
  `;
}

// =========================================================
// ⚡ RENDERIZA O TICKER PREMIUM
// =========================================================
function renderizarTicker(criptos) {
    const ticker = $("#ticker");
    ticker.empty();

    const ativos = {
        BITCOIN: criptos.bitcoin,
        ETHEREUM: criptos.ethereum,
        SOLANA: criptos.solana,
        PEPE: criptos.pepe,
        DOGECOIN: criptos.dogecoin,
        RIPPLE: criptos.ripple,
        CARDANO: criptos.cardano,
        POLKADOT: criptos.polkadot,
    };

    const lista = Object.entries(ativos);

    lista.forEach(([nome, data], i) => {
        const tendencia = data.tendencia === "up";
        const simbolo = tendencia ? "▲" : "▼";
        const classe = tendencia ? "ticker-up" : "ticker-down";

        ticker.append(`
          <div class="ticker-item ${classe} ${i < lista.length - 1 ? 'ticker-sep' : ''}">
              <img src="${data.img}" alt="${nome}">
              <strong>${nome}</strong>
              R$${parseFloat(data.preco_brl).toLocaleString("pt-BR", { minimumFractionDigits: 2 })}
              <span>${simbolo}</span>
          </div>
        `);
    });

    // DUPLICAÇÃO → Loop infinito suave
    ticker.append(ticker.html());
}


// =========================================================
// 📊 ATUALIZAÇÃO GERAL DO PAINEL
// =========================================================
function atualizarPainel() {
  $.ajax({
    url: "/api/noticias",
    method: "GET",
    dataType: "json",

    beforeSend: () => {
      $("#newsContainer").html('<p class="text-muted">Carregando...</p>');
      $(".ticker-section").hide();
    },

    success: (data) => {
      $(".ticker-section").show();
      noticias = data.noticias || [];

      // --- COTACOES ---
      const c = data.cript;
      const usd = data.dollar;
      const btc = c.bitcoin;

      if (btc) {
        $("#btcPrice").text(
          `$${parseFloat(btc.preco_brl).toLocaleString("en-US", {
            minimumFractionDigits: 2,
          })}`
        );
        $("#usdValue").text(
          `R$ ${parseFloat(usd.ask).toLocaleString("pt-BR", {
            minimumFractionDigits: 4,
          })}`
        );
        $("#dataBitcoin").text(`Última atualização: ${new Date(btc.ultimaDate).toLocaleString("pt-BR")}`);
        $("#dataDollar").text(`Última atualização: ${new Date(usd.create_date).toLocaleString("pt-BR")}`);
      }

      // --- TICKER ---
      renderizarTicker(c);

      // --- Destaque notícia ---
      if (noticias.length > 0) {
        const n = noticias[0];
        $("#newsHighlight").html(`
          <a href="${n.url}" target="_blank" class="fw-bold text-dark text-decoration-none d-block mb-2">
            ${n.title}
          </a>
          <p class="small text-muted">${n.description || ""}</p>
        `);
      }

      mostrarNoticias();
    },

    error: () => {
      $("#newsContainer").html('<p class="text-danger">Erro ao carregar notícias.</p>');
    },
  });
}

// =========================================================
// 🗞️ PAGINAÇÃO VISUAL DAS NOTÍCIAS
// =========================================================
function mostrarNoticias() {
  const inicio = (pagina - 1) * limite;
  const fim = pagina * limite;

  const lote = noticias.slice(inicio, fim);

  if (pagina === 1) $("#newsContainer").empty();

  lote.forEach((n) => {
    $("#newsContainer").append(`
      <div class="col-md-6">
        <div class="news-card p-3 rounded shadow-sm mb-3" style="background-color: var(--card-bg); transition: 0.3s;">
          <img src="${n.image || "https://via.placeholder.com/150x100?text=Sem+Imagem"}"
               class="rounded me-3 float-start"
               width="130" height="90" style="object-fit: cover;">
          <div>
            <h6 class="fw-bold mb-1">${n.title}</h6>
            <p class="small text-muted mb-2">${n.description || ""}</p>
            <a href="${n.url}" target="_blank" class="text-success small fw-semibold">
              Ler matéria completa →
            </a>
          </div>
        </div>
      </div>
    `);
  });

  if (fim >= noticias.length) {
    $("#btnCarregarMais").prop("disabled", true).text("Sem mais notícias");
  }
}

// =========================================================
// 🌙 BOTÃO DE TEMA — VERSÃO ESTÁVEL
// =========================================================
function configurarBotaoTema() {
  const html = $("html");
  const btn = $("#toggleTheme");

  const enabled = html.hasClass("dark-mode");
  btn.text(enabled ? "☀️ Modo Claro" : "🌙 Modo Escuro");

  btn.on("click", () => {
    const dark = !html.hasClass("dark-mode");
    html.toggleClass("dark-mode", dark);
    localStorage.setItem("theme", dark ? "dark" : "light");
    btn.text(dark ? "☀️ Modo Claro" : "🌙 Modo Escuro");
  });
}

// =========================================================
// 🚀 APP READY
// =========================================================
$(document).ready(() => {
  configurarBotaoTema();
  atualizarPainel();

  $("#btnCarregarMais").on("click", () => {
    pagina++;
    mostrarNoticias();
  });
});
