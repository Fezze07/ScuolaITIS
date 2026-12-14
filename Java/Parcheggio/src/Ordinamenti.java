import java.util.Comparator;
import java.util.Collections;
import java.util.Vector;

public class Ordinamenti {
    Vector<Posto> parcheggio;
    GestioneOutput output = new GestioneOutput();
    public Ordinamenti(Vector<Posto> parcheggio) {
        this.parcheggio = parcheggio;
    }

    public Vector<Posto> ordina(int ordine) {
        switch(ordine) {
            case 1:
                parcheggio=perTarga();
                break;
            case 2:
                parcheggio=perTipo();
                break;
            case 3:
                parcheggio=perNome();
                break;
        }
        return parcheggio;
    }

    public Vector<Posto> perTarga() {
        output.stampaMessaggi("Il parcheggio ordinato secondo la targa in ordine alfabetico :");
        Collections.sort(parcheggio, Comparator.comparing(Posto::getTarga));
        return parcheggio;
    }
    public Vector<Posto> perTipo() {
        output.stampaMessaggi("Il parcheggio ordinato secondo il tipo :");
        Collections.sort(parcheggio, Comparator.comparing(Posto::getTipo));
        return parcheggio;
    }
    public Vector<Posto> perNome() {
        output.stampaMessaggi("Il parcheggio ordinato secondo il nome in ordine alfabetico:");
        Collections.sort(parcheggio, Comparator.comparing(Posto::getNome).thenComparing(Posto::getCognome));
        return parcheggio;
    }
}



