import java.util.Vector;
import java.io.*;

public class SalvaCarica {
    GestioneOutput output = new GestioneOutput();
    Vector<Posto> parcheggio;
    public SalvaCarica(Vector<Posto> parcheggio) {
        this.parcheggio=parcheggio;
    }

    public Vector<Posto> GestioneDati(int a) {
        switch(a) {
            case 1:
                salvaDati();
                break;
            case 2:
                parcheggio=caricaDati();
                break;
        }
        return parcheggio;
    }

    public void salvaDati() {
        boolean verifica = true;
        try(BufferedWriter scrivi = new BufferedWriter(new FileWriter("Parcheggio.txt"))) {
            for(int i=0; i<parcheggio.size(); i++) {
                Posto p=parcheggio.get(i);
                scrivi.write("Posto " + (i + 1) + "\n");
                scrivi.write(String.format("Nome : %s\n", p.getNome()));
                scrivi.write(String.format("Cognome : %s\n", p.getCognome()));
                scrivi.write(String.format("Targa : %s\n", p.getTarga()));
                scrivi.write(String.format("Tipo : %s\n", p.getTipo()));
                scrivi.write(String.format("Costo : %d\n", p.getCosto()));
                scrivi.write("\n");
                scrivi.write("\n");
            }
        } catch(IOException e) {
            output.stampaErrore("Errore durante il salvataggio del parcheggio");
            verifica=false;
        }
        if(verifica) {
            output.stampaSuccesso("Parcheggio salvato correttamente! ");
        }
    }
    public Vector<Posto> caricaDati() {
        boolean verifica = true;
        try(BufferedReader leggi = new BufferedReader(new FileReader("Parcheggio.txt"))) {
            String riga;
            while ((riga = leggi.readLine()) != null) {
                if (riga.startsWith("Posto")) {
                    String nome = leggi.readLine().split(":")[1].trim();
                    String cognome = leggi.readLine().split(":")[1].trim();
                    String targa = leggi.readLine().split(":")[1].trim();
                    String tipo = leggi.readLine().split(":")[1].trim();
                    int prezzo = Integer.parseInt(leggi.readLine().split(":")[1].trim());
                    Posto p = new Posto(nome, cognome, targa, tipo, prezzo);
                    parcheggio.add(p);
                }
            }
        }
        catch(IOException | NumberFormatException | ArrayIndexOutOfBoundsException e) {
            output.stampaErrore("Errore durante il caricamento del file");
            output.stampaErrore("Il sistema caricherà un nuovo parcheggio da zero");
            verifica=false;
        }
        if(verifica) {
            output.stampaSuccesso("Parcheggio caricato correttamente! ");
        }
        return parcheggio;
    }
}


