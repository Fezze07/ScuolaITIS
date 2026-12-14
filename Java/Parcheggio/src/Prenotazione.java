public class Prenotazione {
    GestioneOutput output = new GestioneOutput();
    GestioneInput input = new GestioneInput();
    Prezzi prezzo = new Prezzi();
    Menu menu = new Menu();

    private String targa;
    private String nome;
    private String cognome;
    private String tipo;

    public Prenotazione() {
        targa = "";
        nome = "";
        cognome = "";
        tipo = "";
    }

    public Posto inserisciDati() {
        int costo=0;
        nome = input.leggiStringa("Nome : ");
        cognome = input.leggiStringa("Cognome : ");
        targa = input.leggiTarga("Targa (AA111AA) : ");
        tipo = input.leggiTipo("Tipo (auto,moto,camion,corriera) : ");
        int scelta=input.leggiInt("Vuoi anche delle opzioni, premi 1 : ");
        if(scelta==1){
            costo+=menu.menuOpzioni();
        } else {
            output.stampaSuccesso("Nessun opzione aggiunta");
        }
        costo+=prezzo.getPrezzo(tipo);
        Posto posto = new Posto(nome, cognome, targa, tipo, costo);
        output.stampaMessaggi("Il costo della prenotazione è di " +costo+ " euro\n");
        return posto;
    }

    public Posto modificaDati(Posto posto) {
        boolean esci = true;
        output.stampaMessaggi("1-Nome  ");
        output.stampaMessaggi("2-Cognome  ");
        output.stampaMessaggi("3-Targa  ");
        output.stampaMessaggi("4-Tipo  ");
        output.stampaMessaggi("5-Esci  ");
        while (esci) {
            int a = input.leggiIntPositivo("\nChe cosa vuoi cambiare ? : ");
            switch (a) {
                case 1:
                    posto.setNome(input.leggiStringa("Nuovo nome : "));
                    break;
                case 2:
                    posto.setCognome(input.leggiStringa("Nuovo cognome : "));
                    break;
                case 3:
                    posto.setTarga(input.leggiTarga("Nuova targa : "));
                    break;
                case 4:
                    posto.setTipo(input.leggiTipo("Nuovo tipo : "));
                    break;
                case 5:
                    esci = false;
                    break;
                default:
                    output.stampaErrore("Inserisci un numero valido");
                    break;
            }
        }
        return posto;
    }
}
