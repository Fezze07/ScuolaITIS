// VERIFICA DISPONIBILITA.JS
// GRIGLIA PARCHEGGIO

// ─── VARIABILI ───────────────────────────────────────────────
let ultimoIntervallo = "";
let ultimaGrigliaHTML = "";

// ─── FUNZIONI PRINCIPALI ─────────────────────────────────────
function aggiornaTitolo(titoloElemento) {
  const ora = new Date();
  const oraInizio = ora.toTimeString().slice(0, 5);
  const fine = new Date(ora.getTime() + 3600000);
  const oraFine = fine.toTimeString().slice(0, 5);
  const intervallo = `${oraInizio}-${oraFine}`;
  titoloElemento.innerHTML = `Verifica disponibilità dalle <span class="ora-verde">${oraInizio}</span> alle <span class="ora-rossa">${oraFine}</span>`;
  return intervallo;
}

function aggiornaGrigliaSeServe(intervallo, contenutoElemento, forza = false) {
  if (!forza && intervallo === ultimoIntervallo) return;
  fetch(`/PHP/grigliaParcheggio.php?oraInizio=${intervallo.split("-")[0]}&oraFine=${intervallo.split("-")[1]}`)
    .then(res => {
      if (!res.ok) throw new Error('Errore nel fetch');
      return res.text();
    })
    .then(html => {
      const nuovaHTML = html.trim();
      const diversa = nuovaHTML !== ultimaGrigliaHTML.trim();
      if (forza || diversa) {
        contenutoElemento.innerHTML = nuovaHTML;
        contenutoElemento.classList.add('fade-in');
        setTimeout(() => contenutoElemento.classList.remove('fade-in'), 300);
        ultimaGrigliaHTML = nuovaHTML;
        aggiornaLayout();
      } 
      ultimoIntervallo = intervallo;
    })
    .catch(err => {
      contenutoElemento.innerHTML = `<div class="messaggio-errore">Ops, qualcosa è andato storto 😢<br>${err.message}</div>`;
    });
}

function aggiornaTitoloVerificaEGriglia(titoloElemento, contenutoElemento, forza = false) {
  const intervallo = aggiornaTitolo(titoloElemento);
  aggiornaGrigliaSeServe(intervallo, contenutoElemento, forza);
}

function mostraVerificaAllAvvio(attivaPulsante, btnVerifica, btnPrenota) {
  attivaPulsante(btnVerifica, btnPrenota);
  resettaGriglia();
}

function resettaGriglia() {
  ultimaGrigliaHTML = "";
}

// ─── LAYOUT E DIMENSIONI ─────────────────────────────────────
function aggiornaDimensioneGriglia() {
  const box = document.getElementById('boxCentrale');
  const griglia = box.querySelector('.griglia-parcheggio');
  if (!griglia) return;

  const maxGridWidth = 850; 
  const viewportHeight = window.innerHeight;
  const headerHeight = document.querySelector('.header').offsetHeight;
  const paddingExtra = 40; 
  const maxGridHeight = viewportHeight - headerHeight - paddingExtra;
  const boxHeight = box.clientHeight;
  const boxWidth = box.clientWidth;

  const scaleX = maxGridWidth / boxWidth;
  const scaleY = maxGridHeight / boxHeight;
  const scale = Math.min(scaleX, scaleY, 1); 
  const scaledWidth = boxWidth * scale;
  const scaledHeight = boxHeight * scale;
  griglia.style.width = scaledWidth + 'px';
  griglia.style.height = scaledHeight + 'px';
}

function aggiornaAltezzaBox() {
  const header = document.querySelector('.header');
  const box = document.getElementById('boxCentrale');
  const viewportHeight = window.innerHeight;

  const headerHeight = header.offsetHeight;
  const altezzaDisponibile = viewportHeight - headerHeight - 40; 
  box.style.height = altezzaDisponibile + 'px';
}

function aggiornaLayout() {
  aggiornaAltezzaBox();
  aggiornaDimensioneGriglia();
}

// ─── UTILITIES ───────────────────────────────────────────────
function debounce(func, wait) {
  let timeout;
  return function(...args) {
    clearTimeout(timeout);
    timeout = setTimeout(() => func.apply(this, args), wait);
  };
}

export {
  aggiornaTitolo,
  aggiornaGrigliaSeServe,
  aggiornaTitoloVerificaEGriglia,
  mostraVerificaAllAvvio,
  resettaGriglia,
  aggiornaLayout,
  debounce
};