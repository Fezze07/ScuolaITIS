import java.util.Vector;

public class Parcheggio {
    GestioneOutput output = new GestioneOutput();
    GestioneInput input = new GestioneInput();
    Prenotazione prenotazione = new Prenotazione();
    public Vector<Posto> parcheggio;
    private final int MAX_POSTI;

    public Parcheggio() {
        MAX_POSTI = 25;
        parcheggio = new Vector<>();
    }

    public void prenotaPosto() {
        output.stampaTitolo("dati per la prenotazione");
        Posto posto = prenotazione.inserisciDati();
        if (parcheggio.size() < MAX_POSTI) {
            parcheggio.add(posto);
        } else {
            output.stampaErrore("Impossibile prenotare, parcheggio PIENO");
        }
    }

    public void cancellaPosto() {
        stampaParcheggio();
        if (parcheggio.isEmpty()) {
            output.stampaErrore("Nessuna prenotazione da cancellare");
            return;
        }
        output.stampaTitolo("elimina prenotazione");
        int dove = input.leggiIntPositivo("Che prenotazione vuoi eliminare? : ");
        if (dove >= 1 && dove <= parcheggio.size()) {
            parcheggio.removeElementAt(dove - 1);
            output.stampaSuccesso("Prenotazione eliminata con successo");
        } else {
            output.stampaErrore("Numero di prenotazione non valido");
        }
        stampaParcheggio();
    }

    public void modificaPosto() {
        stampaParcheggio();
        if (parcheggio.isEmpty()) {
            output.stampaErrore("Nessuna prenotazione da modificare.");
            return;
        }
        output.stampaTitolo("modifica prenotazione");
        int dove = input.leggiIntPositivo("Che prenotazione vuoi modificare? : ");
        if (dove >= 1 && dove <= parcheggio.size()) {
            Posto posto = parcheggio.get(dove - 1);
            posto = prenotazione.modificaDati(posto);
            parcheggio.set(dove - 1, posto);
            output.stampaSuccesso("Prenotazione modificata con successo");
        } else {
            output.stampaErrore("Numero di prenotazione non valido");
        }
        stampaParcheggio();
    }

    public void guadagnoTotale() {
        output.stampaTitolo("Guadagno totale");
        int totale = 0;
        for (int i = 0; i < parcheggio.size(); i++) {
            Posto posto = parcheggio.elementAt(i);
            totale += posto.getCosto();
        }
        output.stampaSuccesso("Il guadagno totale è pari a " + totale + " euro");
    }

    public void calcolaPosti(int a) {
        output.stampaTitolo("calcolo posti");
        int posti;
        switch (a) {
            case 1:
                posti = parcheggio.size();
                if (posti == 1) {
                    output.stampaMessaggi("Hanno prenotato solo 1 posto!");
                } else {
                    output.stampaMessaggi("Hanno prenotato " + posti + " posti");
                }
                break;
            case 2:
                posti = MAX_POSTI - parcheggio.size();
                if (posti == 1) {
                    output.stampaMessaggi("E' rimasto solo 1 posto!");
                } else {
                    output.stampaMessaggi("Sono liberi " + posti + " posti");
                }
                break;
        }
    }

    public void stampaParcheggio() {
        output.stampaTitolo("il parcheggio corrente: ");
        for (int i = 0; i < MAX_POSTI; i++) {
            if (i>= parcheggio.size() ) {
                int posti = MAX_POSTI - parcheggio.size();
                if (posti == 1) {
                    output.stampaMessaggi("C'è solo un altro posto. Affrettati a prenotare! ");
                } else {
                    output.stampaMessaggi("Ci sono altri " + posti + " posti");
                }
                break;
            } else {
                Posto posto = parcheggio.elementAt(i);
                if (posto != null) {
                    output.stampaMessaggi("PS. " + (i + 1) + "  ");
                    output.stampaPosto(posto);
                }
            }
        }
        System.out.println();
    }

    public void ordina(int a) {
        Ordinamenti ordina = new Ordinamenti(parcheggio);
        output.stampaSuccesso("Parcheggio ordinato correttamente! ");
        parcheggio = ordina.ordina(a);
        stampaParcheggio();
    }

    public void gestioneDati(int a) {
        SalvaCarica salva = new SalvaCarica(parcheggio);
        parcheggio = salva.GestioneDati(a);
        output.stampaSuccesso("Il parcheggio è : ");
        stampaParcheggio();
    }
}
