//PRENOTAZIONESTEP1.JS
//SCEGLI DATA E ORA, CON VERIFICA SULLA GRIGLIA

// ───────────── IMPORT & SETUP ─────────────
import { statoPrenotazione } from './prenotazione.js';

export function inizializzaStep1(aggiornaCosto) {
  const step1 = document.getElementById('prenotazioneStep1');
  const nextStep1Btn  = document.getElementById('nextStep1');
  const step2 = document.getElementById('prenotazioneStep2');

  const dataArrivo = document.getElementById('dataArrivo');
  const oraArrivo = document.getElementById('oraArrivo');
  const dataPartenza = document.getElementById('dataPartenza');
  const oraPartenza = document.getElementById('oraPartenza');
  const griglia = document.getElementById('grigliaPrenotazione');

  // ───────────── UTILS ─────────────
  function controllaDateOrari() {
    if (!dataArrivo.value || !oraArrivo.value || !dataPartenza.value || !oraPartenza.value) {
        nextStep1Btn.disabled = true;
        return false;
    }

    const arrivo = new Date(`${dataArrivo.value}T${oraArrivo.value}`);
    const partenza = new Date(`${dataPartenza.value}T${oraPartenza.value}`);
    const oraCorrente = new Date();
    oraCorrente.setSeconds(0, 0);

    if (arrivo >= partenza || arrivo < oraCorrente) {
      nextStep1Btn.disabled = true;
      return false;
    }
    return true;
  }

  function attivaClickSuiPosti() {
    griglia.querySelectorAll('.posto img[alt="Libero"]').forEach(img => {
      const div = img.closest('.posto');
      div.style.cursor = "pointer";
      div.addEventListener('click', () => {
        griglia.querySelectorAll('.posto').forEach(p => p.classList.remove('selezionato'));
        div.classList.add('selezionato');
        statoPrenotazione.postoSelezionato = div.dataset.numero || "???";
        statoPrenotazione.costoPosto = parseFloat(div.dataset.costo) || 0;
        aggiornaCosto(statoPrenotazione.costoPosto);
        nextStep1Btn.disabled = false;
      });
    });
  }

  // ───────────── CARICAMENTO GRIGLIA ─────────────
  function caricaGriglia(opzioni = {}) {
    const adesso = new Date();
    const parametri = new URLSearchParams({
      dataArrivo: opzioni.dataArrivo || adesso.toISOString().slice(0, 10),
      oraArrivo: opzioni.oraArrivo || adesso.toTimeString().slice(0, 5),
      dataPartenza: opzioni.dataPartenza || adesso.toISOString().slice(0, 10),
      oraFine: opzioni.oraFine || new Date(adesso.getTime() + 60 * 60 * 1000).toTimeString().slice(0, 5)
    });

    fetch(`/PHP/grigliaParcheggio.php?${parametri.toString()}`)
      .then(res => {
        if (!res.ok) throw new Error("Errore nel caricamento della griglia");
        return res.text();
      })
      .then(html => {
        griglia.innerHTML = html;
        attivaClickSuiPosti();
      })
      .catch(err => {
        griglia.innerHTML = `<p style="color:red;">Errore nella griglia: ${err.message}</p>`;
      });
  }
  
  // ───────────── EVENTI ─────────────
  [dataArrivo, oraArrivo, dataPartenza, oraPartenza].forEach(el => {
    el.addEventListener('change', () => {
      statoPrenotazione.dataArrivo = dataArrivo.value;
      statoPrenotazione.oraArrivo = oraArrivo.value;
      statoPrenotazione.dataPartenza = dataPartenza.value;
      statoPrenotazione.oraPartenza = oraPartenza.value;
      if (controllaDateOrari()) {
        aggiornaGrigliaConDateUtente();
      } else {
        statoPrenotazione.postoSelezionato = null; 
        nextStep1Btn.disabled = true;  
      }
    });
  });

  nextStep1Btn.addEventListener('click', () => {
    if (!controllaDateOrari()) {
      alert("⚠️ Inserisci un intervallo di data/ora valido prima di continuare!");
      return;
    }
    if (!statoPrenotazione.postoSelezionato) {
      alert("⚠️ Seleziona un posto dalla griglia prima di andare avanti!");
      return;
    }
    console.log("Posto scelto:", statoPrenotazione.postoSelezionato);
    step1.style.display = 'none';
    step2.style.display = 'block';
  });

  // ───────────── INIZIALIZZAZIONE VALORI ─────────────
  function inizializzaDate() {
    const oggiISO = new Date().toISOString().slice(0, 10);
    dataArrivo.value = oggiISO;
    dataPartenza.value = oggiISO;
    oraArrivo.value = "08:00";
    oraPartenza.value = "18:00";
    aggiornaGrigliaConDateUtente();
    nextStep1Btn.disabled = true;
  }
  inizializzaDate();

  function aggiornaGrigliaConDateUtente() {
    caricaGriglia({
      dataArrivo: dataArrivo.value,
      oraArrivo: oraArrivo.value,
      dataPartenza: dataPartenza.value,
      oraFine: oraPartenza.value
    });
  }

  function evidenziaDateVecchie(inputId) {
    const input = document.getElementById(inputId);
    input.addEventListener('change', () => {
      const oggi = new Date().toISOString().split('T')[0];
      if (input.value < oggi) {
        input.style.border = '2px solid red';
        input.style.backgroundColor = '#ffe5e5';
      } else {
        input.style.border = '';
        input.style.backgroundColor = '';
      }
    });
  }
  evidenziaDateVecchie('dataArrivo');
  evidenziaDateVecchie('dataPartenza');
}