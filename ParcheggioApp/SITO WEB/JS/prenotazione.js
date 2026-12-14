//PRENOTAZIONE.JS
//PRENOTA POSTO

let caricamentoInCorso = false;
export let costoPosto = 0; 

export const statoPrenotazione = {
  postoSelezionato: null,
  dataArrivo: null,
  oraArrivo: null,
  dataPartenza: null,
  oraPartenza: null,
  costoPosto: 0
};

export async function caricaPrenotazione() {
  if (caricamentoInCorso) return;
  caricamentoInCorso = true;

  const titolo = document.getElementById('titolo');
  const contenuto = document.getElementById('boxCentrale');
  titolo.textContent = "Prenota un posto";
  contenuto.innerHTML = '<p>Caricamento form prenotazione...</p>';
  try {
    const res = await fetch('HTML/prenotazione.html');
    if (!res.ok) throw new Error('Errore caricamento form');
    const html = await res.text();
    contenuto.innerHTML = html;
    contenuto.classList.add('fade-in');
    setTimeout(() => contenuto.classList.remove('fade-in'), 300);

    const costoSpan = document.getElementById('costoPosto');
    function aggiornaCosto(nuovoCosto) {
      costoPosto = nuovoCosto;
      costoSpan.textContent = costoPosto;
    }

    const step1Module = await import('./prenotazioneSTEP1.js');
    step1Module.inizializzaStep1(aggiornaCosto); 

    } catch (error) {
    contenuto.innerHTML = `<p>Ops, qualcosa è andato storto nel caricare il form!<br>${error.message}</p>`;
    console.error(error);
  } finally {
    caricamentoInCorso = false;
  }
}
