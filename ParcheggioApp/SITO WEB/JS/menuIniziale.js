// MENUINIZIALE.JS

import { 
  aggiornaTitoloVerificaEGriglia, 
  mostraVerificaAllAvvio,
  aggiornaLayout,
  debounce,
  resettaGriglia
} from './verificaDisponibilita.js';

import {
  caricaPrenotazione
} from './prenotazione.js';

// ─── VARIABILI GLOBALI ───────────────────────────────────────
const btnPrenota = document.getElementById('menuPrenota');
const btnVerifica = document.getElementById('menuVerifica');
const contenuto = document.getElementById('boxCentrale');
const titolo = document.getElementById('titolo');
const orologio = document.getElementById('orologio');
let intervalAggiornamento = null;
let timeoutAggiornamento = null;

// ─── OROLOGIO LIVE ───────────────────────────────────────────
function aggiornaOrologio() {
  const ora = new Date();
   orologio.textContent = ora.toLocaleTimeString('it-IT', { hour12: false });
}

// ─── GESTIONE MENU ───────────────────────────────────────────
function attivaPulsante(attivo, inattivo) {
  if (attivo.classList.contains('attivo')) return false; 
  attivo.classList.add('attivo');
  inattivo.classList.remove('attivo');
  return true;
}

function setupEventiMenu() {
  btnPrenota.addEventListener('click', () => {
    const cambiato = attivaPulsante(btnPrenota, btnVerifica);
    if (!cambiato) return;
    stopAggiornamento();
    document.title = "ParkingLife - Prenotazione";
    caricaPrenotazione();
  });

  btnVerifica.addEventListener('click', () => {
    const cambiato = attivaPulsante(btnVerifica, btnPrenota);
    if (!cambiato) return;
    document.title = "ParkingLife - Verifica disponibilità";
    resettaGriglia();
    aggiornaTitoloVerificaEGriglia(titolo, contenuto, true);
    stopAggiornamento();
    startAggiornamento(); 
  });
}

// ─── AGGIORNAMENTO AUTOMATICO ───────────────────────────────
function startAggiornamento() {
  aggiornaTitoloVerificaEGriglia(titolo, contenuto, true);
  const adesso = new Date();
  const msMancanti = (60 - adesso.getSeconds()) * 1000 - adesso.getMilliseconds();
  timeoutAggiornamento  = setTimeout(() => {
    aggiornaTitoloVerificaEGriglia(titolo, contenuto);
    intervalAggiornamento = setInterval(() => aggiornaTitoloVerificaEGriglia(titolo, contenuto), 60000);
  }, msMancanti);
}

function stopAggiornamento() {
  if (timeoutAggiornamento) {
    clearTimeout(timeoutAggiornamento);
    timeoutAggiornamento = null;
  }
  if (intervalAggiornamento) {
    clearInterval(intervalAggiornamento);
    intervalAggiornamento = null;
  }
}

// ─── MODALE "CHI SIAMO" ─────────────────────────────────────
function setupModaleChiSiamo() {
  const modal = document.getElementById('popupChiSiamo');
  const logo = document.querySelector('.logo');
  const closeBtn = modal.querySelector('.close');

  logo.addEventListener('click', () => { modal.style.display = 'flex'; });
  closeBtn.addEventListener('click', () => { modal.style.display = 'none'; });
  window.addEventListener('click', e => { if (e.target === modal) modal.style.display = 'none'; });
}

// ─── INIZIALIZZAZIONE ───────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
  aggiornaOrologio();
  setInterval(aggiornaOrologio, 1000);

  mostraVerificaAllAvvio(attivaPulsante, btnVerifica, btnPrenota);
  aggiornaTitoloVerificaEGriglia(titolo, contenuto, true);
  setupEventiMenu();
  setupModaleChiSiamo();
  startAggiornamento();
});

// ─── EVENTI LAYOUT ──────────────────────────────────────────
window.addEventListener('resize', debounce(aggiornaLayout, 100));
window.addEventListener('load', aggiornaLayout);