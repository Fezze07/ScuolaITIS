public class Menu {
    GestioneOutput output = new GestioneOutput();
    GestioneInput input = new GestioneInput();
    Prezzi prezzo = new Prezzi();

    public String[] principale = {
            "Prenota Posto", "Disdici Prenotazione", "Stampa Posti", "Posti Occupati", "Posti Liberi",
            "Calcola Guadagno Totale", "Modifica Prenotazione", "Ordina per Targa", "Ordina per Nome",
            "Ordina per Tipo", "Salva Dati", "Carica Dati", "Esci"
    };
    public String[] opzioni = {
            "Custodia Parcheggio (5€)", "Albergo (30€)", "Accesso a disabili (5€)",
            "Bagni (1€)", "Area Picnic (5€)", "Pieno di Benzina/Gasolio/Metano (50€)", "Esci"
    };

    public int menuPrincipale() {
        int scelta;
        while (true) {
            output.stampaTitolo("Menu Principale");
            for (int i = 0; i < principale.length; i++) {
                output.stampaMessaggi(String.format("%-2d - %-30s", i + 1, principale[i]) + "\n");
            }
            scelta = input.leggiIntPositivo("\nScegli un'opzione (1-13): ");
            if (scelta >= 1 && scelta <= 13) {
                return scelta;
            } else {
                output.stampaErrore("\nOpzione non valida, riprova");
            }
        }
    }

    public int menuOpzioni() {
        int scelta;
        int costo = 0;
        boolean[] opzioniScelte = new boolean[6];
        output.stampaTitolo("Opzioni Parcheggio");
        for (int i = 0; i < opzioni.length; i++) {
            output.stampaMessaggi(String.format("%-2d - %-30s", i + 1, opzioni[i]) + "\n");
        }
        System.out.println();
        while (true) {
            scelta = input.leggiIntPositivo("Scegli un'opzione (1-7): ");
            if (scelta >= 1 && scelta <= 6) {
                if (opzioniScelte[scelta - 1]) {
                    output.stampaErrore("Hai già selezionato questa opzione, scegline un'altra");
                } else {
                    opzioniScelte[scelta - 1] = true;
                    costo += prezzo.getPrezzoOpzioni(scelta);
                    output.stampaSuccesso("Opzione aggiunta correttamente");
                }
            } else if (scelta == 7) {
                output.stampaSuccesso("A breve, altre opzioni...");
                return costo;
            } else {
                output.stampaErrore("\nOpzione non valida, riprova");
            }
        }
    }
}
