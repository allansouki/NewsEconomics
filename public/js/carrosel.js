const ticker = document.getElementById('ticker');
      ticker.innerHTML += ticker.innerHTML;


  document.addEventListener("DOMContentLoaded", () => {
  const ticker = document.querySelector(".ticker-section");
  if (!ticker) return console.warn("❌ ticker-section não encontrado");

  console.log("✅ carrosel.js carregado e ticker encontrado!");

  // Função pra mostrar/ocultar conforme rolagem
  let lastScroll = 0;

  window.addEventListener("scroll", () => {
    const current = window.scrollY;

    // Rolando pra baixo -> esconde
    if (current > lastScroll && current > 100) {
      ticker.classList.add("hidden");
    }

    // Rolando pra cima -> mostra
    if (current < lastScroll) {
      ticker.classList.remove("hidden");
    }

    lastScroll = current;
  });
});

