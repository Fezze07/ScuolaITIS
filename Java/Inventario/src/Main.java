/*
GRUPPO 1: CISERA, CATTO, CALLIGARIS, BATTISTUZ, BOTTARI
CREAZIONE DI UN "INVENTARIO"
Un programma che gestisce un inventario di prodotti. Ogni prodotto ha un nome, una quantita , un prezzo e una descrizione.
Il programma dovrebbe permettere di aggiungere, modificare e rimuovere prodotti e calcolare il valore totale dell'inventario.
*/

import java.io.BufferedReader;
import java.io.IOException;
import java.io.InputStreamReader;
import java.util.Arrays;            //utilizzato per comparare l'inventario a seconda del prezzo o della quantita
import java.util.Comparator;        //utilizzato per comparare l'inventario a seconda del prezzo o della quantita

public class Main {
    final static String ANSI_RESET = "\u001B[0m";
    final static String ANSI_RED = "\u001B[31m";        // usato per il colore rosso
    final static String ANSI_CYAN = "\u001B[36m";       // usato per il colore blu chiaro
    final static String ANSI_GREEN = "\u001B[32m";      // usato per il colore verde
    final static String ANSI_YELLOW = "\u001B[33m";     // usato per il colore giallo

    public static void main(String[] args) {
        int continua = 0;
        int casella = 0;
        final int MAX_PRODOTTI = 50;
        String[] nomeutente = new String[1];
        nomeutente[0] = "utente";
        Inventario[] inventario = new Inventario[MAX_PRODOTTI];
        BufferedReader tastiera = new BufferedReader(new InputStreamReader(System.in));
        int a = configurazioneiniziale(nomeutente);
        switch (a) {
            case 1:
                break;
            case 2:
                casella = Inventario.caricainventario(inventario, casella);
                System.out.println(ANSI_CYAN + "L'inventario caricato e': " + ANSI_RESET);
                for (int i = 0; i < casella; i++) {
                    inventario[i].visualizza(i);
                }
                break;
            default:
                System.out.println(ANSI_RED + "\nInserisci un numero valido !" + ANSI_RESET);
                break;
        }
        while (continua == 0) {
            int b = menu(nomeutente);
            if (b == 0) {
                System.out.print(ANSI_GREEN + "Vuoi salvare prima di uscire? Premi" + ANSI_CYAN + " 1 " + ANSI_RESET);
                try {
                    int scelta = Integer.parseInt(tastiera.readLine());
                    if (scelta == 1) {
                        for (int i = 0; i < casella; i++) {
                            if (inventario[i] != null) {
                                inventario[i].salvainventario(inventario);
                            }
                        }
                    }
                } catch (NumberFormatException e) {
                    System.out.println(ANSI_RED + "Errore, inserisci un numero valido." + ANSI_RESET);
                } catch (IOException e) {
                    System.out.println(ANSI_RED + "Errore durante la lettura." + ANSI_RESET);
                }
                System.out.println(ANSI_GREEN + "Arrivederci! Grazie per aver usato l'inventario" + ANSI_RESET);
                System.exit(0);
            }
            if (b == 10) {
                continue;
            }
            if (b == 15) {
                b = menu(nomeutente);
            }
            switch (b) {
                case 2: case 4: case 5: case 6: case 7: case 8: case 9: case 11: case 12: case 13: case 14:
                    if (casella > 0) {
                        for (int i = 0; i < casella; i++) {
                            if (inventario[i] != null) {
                                if (b == 2) {
                                    inventario[i].visualizza(i);
                                } else if (b == 9) {
                                    inventario[i].salvainventario(inventario);
                                    System.out.println("Casella " + (i + 1) + " salvata correttamente");
                                }
                            }
                        }
                        switch (b) {
                            case 4:
                                cercaprodotti(inventario, casella);
                                break;
                            case 5:
                                casella=rimuoviprodotti(inventario, casella);
                                break;
                            case 6:
                                modificaprodotti(inventario, casella);
                                break;
                            case 7:
                                double prezzotot;
                                prezzotot = prezzototale(inventario, casella);
                                System.out.println(ANSI_GREEN+ "Il prezzo totale dei " + casella + " prodotti nell'inventario e' pari a " + ANSI_CYAN + prezzotot + ANSI_RESET + " euro");
                                break;
                            case 8:
                                quantitatotale(inventario, casella);
                                break;
                            case 11:
                                ordinaprezzomaggiore(inventario, casella);
                                break;
                            case 12:
                                ordinaprezzominore(inventario, casella);
                                break;
                            case 13:
                                ordinaquantitamaggiore(inventario, casella);
                                break;
                            case 14:
                                ordinaquantitaminore(inventario, casella);
                                break;
                        }
                    } else {
                        System.out.println(ANSI_RED + "\nL'inventario e' vuoto!" + ANSI_RESET);
                    }
                    break;
                case 1:
                    boolean aggiunto = false;
                    for (int i = 0; i < casella; i++) {
                        if (inventario[i] == null) {
                            inventario[i] = new Inventario();
                            inventario[i].inseriscidati();
                            aggiunto = true;
                            break;
                        }
                    }
                    if (!aggiunto) {
                        if (casella < MAX_PRODOTTI) {
                            inventario[casella] = new Inventario();
                            inventario[casella].inseriscidati();
                            casella++;
                        } else {
                            System.out.println("\nInventario pieno!");
                        }
                    }
                    break;
                case 3:
                    cambianomeutente(nomeutente);
                    break;
                default:
                    System.out.println(ANSI_RED + "\nInserisci un numero valido !" + ANSI_RESET);
                    break;
            }
            System.out.print(ANSI_GREEN + "\nVuoi fare altro? Premi " + ANSI_CYAN + "0" + ANSI_GREEN + " per continuare : " + ANSI_RESET);
            try {
                continua = Integer.parseInt(tastiera.readLine());
            } catch (NumberFormatException e) {
                System.out.println(ANSI_RED + "Errore, inserisci un numero valido." + ANSI_RESET);
            } catch (IOException e) {
                System.out.println(ANSI_RED + "Errore durante la lettura." + ANSI_RESET);
            }
        }
    }

    public static int configurazioneiniziale(String[] nomeutente) {
        BufferedReader tastiera = new BufferedReader(new InputStreamReader(System.in));
        int scelta = 0;
        System.out.println(ANSI_YELLOW + "\n=======================================");
        System.out.println("        Configurazione INIZIALE");
        System.out.println("=======================================" + ANSI_RESET);
        cambianomeutente(nomeutente);
        while (scelta < 1 || scelta > 2) {
            System.out.println(ANSI_YELLOW + "Buongiorno! Queste sono le opzioni disponibili: " + ANSI_RESET);
            System.out.println(ANSI_RED + "\n1" + ANSI_CYAN + " - Creare un nuovo Inventario" + ANSI_RESET);
            System.out.println("        Crea un inventario vuoto in cui aggiungere prodotti.");
            System.out.println(ANSI_RED + "2" + ANSI_CYAN + " - Carica inventario da un file TXT" + ANSI_RESET);
            System.out.println("        Il file di inventario deve trovarsi nella stessa cartella dei file del programma");
            try {
                System.out.print(ANSI_GREEN + "\nOpzione: " + ANSI_RESET);
                scelta = Integer.parseInt(tastiera.readLine());
                if (scelta < 1 || scelta > 2) {
                    System.out.println(ANSI_RED + "Opzione non valida. Scegli un numero tra 1 e 2." + ANSI_RESET);
                }
            } catch (Exception e) {
                System.out.println(ANSI_RED + "Errore nell'inserimento della scelta. Riprova." + ANSI_RESET);
            }
        }
        return scelta;
    }

    public static int menu(String[] nomeutente) {
        BufferedReader tastiera = new BufferedReader(new InputStreamReader(System.in));
        int scelta = -1;
        System.out.println(ANSI_YELLOW + "\n=======================================");
        System.out.println("Benvenuto nell'inventario, " + nomeutente[0]);
        System.out.println("Opzioni disponibili: ");
        System.out.println("=======================================" + ANSI_RESET);
        while (scelta < 0 || scelta > 10) {
            System.out.println(ANSI_RED + "\n0" + ANSI_CYAN + " - Esci" + ANSI_RESET);
            System.out.println("        Esci dal programma");
            System.out.println(ANSI_RED + "1" + ANSI_CYAN + " - Aggiungi prodotti all'inventario" + ANSI_RESET);
            System.out.println("        Aggiungi nuovi prodotti nel tuo inventario.");
            System.out.println(ANSI_RED + "2" + ANSI_CYAN + " - Visualizza l'inventario" + ANSI_RESET);
            System.out.println("        Visualizza tutti i prodotti attualmente presenti nell'inventario.");
            System.out.println(ANSI_RED + "3" + ANSI_CYAN + " - Cambia nome utente" + ANSI_RESET);
            System.out.println("        Modifica il nome dell'utente.");
            System.out.println(ANSI_RED + "4" + ANSI_CYAN + " - Cercare prodotti" + ANSI_RESET);
            System.out.println("        Cerca un prodotto specifico nell'inventario.");
            System.out.println(ANSI_RED + "5" + ANSI_CYAN + " - Rimuovere prodotti" + ANSI_RESET);
            System.out.println("        Rimuovi uno o piu' prodotti dall'inventario.");
            System.out.println(ANSI_RED + "6" + ANSI_CYAN + " - Modifica prodotto" + ANSI_RESET);
            System.out.println("        Modifica le caratteristiche di un prodotto esistente.");
            System.out.println(ANSI_RED + "7" + ANSI_CYAN + " - Prezzo totale scorte" + ANSI_RESET);
            System.out.println("        Visualizza il valore complessivo delle scorte.");
            System.out.println(ANSI_RED + "8" + ANSI_CYAN + " - Quantita'  totale scorte" + ANSI_RESET);
            System.out.println("        Visualizza la quantita' totale di prodotti disponibili.");
            System.out.println(ANSI_RED + "9" + ANSI_CYAN + " - Salva inventario corrente in un file TXT" + ANSI_RESET);
            System.out.println("        Salva l'inventario attuale in un file di testo.");
            System.out.println(ANSI_RED + "10" + ANSI_CYAN + " - Ordinamenti (visualizza di piu')" + ANSI_RESET);
            System.out.println("        Ordina i prodotti in base a vari criteri.");
            try {
                System.out.print(ANSI_GREEN + "\nScelta: " + ANSI_RESET);
                scelta = Integer.parseInt(tastiera.readLine());
                if (scelta < 0 || scelta > 10) {
                    System.out.println(ANSI_RED + "Opzione non valida. Scegli un numero tra 0 e 10." + ANSI_RESET);
                }
            } catch (Exception e) {
                System.out.println(ANSI_RED + "Errore nell'inserimento della scelta. Riprova." + ANSI_RESET);
            }
        }
        if (scelta == 10) {
            int ordinamento = -1;
            while (ordinamento < 11 || ordinamento > 15) {
                System.out.println(ANSI_RED + "\n11" + ANSI_CYAN + " - Prezzo maggiore" + ANSI_RESET);
                System.out.println("        Ordina i prodotti dal prezzo maggiore al minore.");
                System.out.println(ANSI_RED + "12" + ANSI_CYAN + " - Prezzo minore" + ANSI_RESET);
                System.out.println("        Ordina i prodotti dal prezzo minore al maggiore.");
                System.out.println(ANSI_RED + "13" + ANSI_CYAN + " - Quantita maggiore" + ANSI_RESET);
                System.out.println("        Ordina i prodotti per quantita  disponibile (dal maggiore al minore).");
                System.out.println(ANSI_RED + "14" + ANSI_CYAN + " - Quantita  minore" + ANSI_RESET);
                System.out.println("        Ordina i prodotti per quantita  disponibile (dal minore al maggiore).");
                System.out.println(ANSI_RED + "15" + ANSI_CYAN + " - Indietro" + ANSI_RESET);
                System.out.println("        Torna indietro");
                try {
                    System.out.print(ANSI_GREEN + "\nScegli un'opzione di ordinamento: " + ANSI_RESET);
                    ordinamento = Integer.parseInt(tastiera.readLine());
                    if (ordinamento < 11 || ordinamento > 15) {
                        System.out.println(ANSI_RED + "Opzione non valida. Scegli un numero tra 11 e 15." + ANSI_RESET);
                    }
                } catch (Exception e) {
                    System.out.println(ANSI_RED + "Errore nell'inserimento dell'ordinamento. Riprova." + ANSI_RESET);
                }
            }
            return ordinamento;
        }
        return scelta;
    }

    public static void cambianomeutente(String[] nomeutente) {
        BufferedReader tastiera = new BufferedReader(new InputStreamReader(System.in));
        System.out.print(ANSI_GREEN + "Ciao, che nome per l'utente vuoi inserire? " + ANSI_RESET);
        try {
            String nuovoNome = tastiera.readLine().trim();
            if (!nuovoNome.isEmpty()) {
                nomeutente[0] = nuovoNome;
            } else {
                System.out.println(ANSI_RED + "Nome non valido, rimarra quello precedente." + ANSI_RESET);
            }
        } catch (IOException e) {
            System.out.println(ANSI_RED + "Errore durante la lettura del nome." + ANSI_RESET);
        }
    }

    public static int rimuoviprodotti(Inventario[] inventario, int casella) {
        for (int i = 0; i < casella; i++) {
            inventario[i].visualizza(i);
        }
        System.out.print(ANSI_GREEN + "\nChe casella vuoi eliminare? " + ANSI_RESET);
        BufferedReader tastiera = new BufferedReader(new InputStreamReader(System.in));
        int casellaelimina = -1;
        try {
            casellaelimina = (Integer.parseInt(tastiera.readLine())) - 1;
            if (casellaelimina < 0 || casellaelimina >= casella) {
                System.out.println(ANSI_RED + "Casella non trovata" + ANSI_RESET);
                return casella;
            }
        } catch (NumberFormatException e) {
            System.out.println(ANSI_RED + "Errore, inserisci un numero valido per la quantita ." + ANSI_RESET);
        } catch (IOException e) {
            System.out.println(ANSI_RED + "Errore durante la lettura della quantita ." + ANSI_RESET);
        }
        for (int i = casellaelimina; i < casella - 1; i++) {
            inventario[i] = inventario[i + 1];
        }
        inventario[casella - 1] = null;
        casella--;
        System.out.println(ANSI_GREEN + "Inventario aggiornato: " + ANSI_RESET);
        for (int i = 0; i < casella; i++) {
            inventario[i].visualizza(i);
        }
        return casella;
    }

    public static void modificaprodotti(Inventario[] inventario, int casella) {
        int scelta1 = 0;
        int scelta2 = 0;
        BufferedReader tastiera = new BufferedReader(new InputStreamReader(System.in));
        System.out.println(ANSI_GREEN + "L'inventario prima della modifica " + ANSI_RESET);
        for (int i = 0; i < casella; i++) {
            inventario[i].visualizza(i);
        }
        System.out.print(ANSI_GREEN + "\nChe casella vuoi modificare? " + ANSI_RESET);
        try {
            scelta1 = Integer.parseInt(tastiera.readLine()) - 1;
        } catch (NumberFormatException e) {
            System.out.println(ANSI_RED + "Errore, inserisci un numero valido." + ANSI_RESET);
        } catch (IOException e) {
            System.out.println(ANSI_RED + "Errore durante la lettura." + ANSI_RESET);
        }
        if (scelta1 >= 0 && scelta1 < casella && inventario[scelta1] != null) {
            int esci = 0;
            while (esci == 0) {
                System.out.println(ANSI_YELLOW + "\nOpzioni Disponibili:  " + ANSI_RESET);
                System.out.println(ANSI_RED + "1" + ANSI_CYAN + " - Nome" + ANSI_RESET);
                System.out.println(ANSI_RED + "2" + ANSI_CYAN + " - Prezzo" + ANSI_RESET);
                System.out.println(ANSI_RED + "3" + ANSI_CYAN + " - Quantita" + ANSI_RESET);
                System.out.println(ANSI_RED + "4" + ANSI_CYAN + " - Descrizione" + ANSI_RESET);
                System.out.println(ANSI_RED + "5" + ANSI_CYAN + " - Esci" + ANSI_RESET);
                System.out.print(ANSI_GREEN + "Che parametro vuoi cambiare? " + ANSI_RESET);
                try {
                    scelta2 = Integer.parseInt(tastiera.readLine());
                } catch (NumberFormatException e) {
                    System.out.println(ANSI_RED + "Errore, inserisci un numero valido." + ANSI_RESET);
                } catch (IOException e) {
                    System.out.println(ANSI_RED + "Errore durante la lettura." + ANSI_RESET);
                }
                switch (scelta2) {
                    case 1:
                        System.out.print(ANSI_GREEN + "Inserisci il nuovo parametro per il nome : " + ANSI_RESET);
                        try {
                            String cambianome = "nomebase";
                            cambianome = tastiera.readLine();
                            inventario[scelta1].setnome(cambianome);
                        } catch (NumberFormatException e) {
                            System.out.println(ANSI_RED + "Errore, inserisci un nome valido." + ANSI_RESET);
                        } catch (IOException e) {
                            System.out.println(ANSI_RED + "Errore durante la lettura" + ANSI_RESET);
                        }
                        System.out.println(ANSI_CYAN + "\nL'inventario dopo la modifica: " + ANSI_RESET);
                        inventario[scelta1].visualizza(scelta1);
                        break;
                    case 2:
                        System.out.print(ANSI_GREEN + "Inserisci il nuovo parametro per il prezzo : " + ANSI_RESET);
                        try {
                            double cambiaprezzo = 0.0;
                            cambiaprezzo = Double.parseDouble(tastiera.readLine());
                            inventario[scelta1].setprezzo(cambiaprezzo);
                        } catch (NumberFormatException e) {
                            System.out.println(ANSI_RED + "Errore, inserisci un prezzo valido." + ANSI_RESET);
                        } catch (IOException e) {
                            System.out.println(ANSI_RED + "Errore durante la lettura" + ANSI_RESET);
                        }
                        System.out.println(ANSI_CYAN + "\nL'inventario dopo la modifica: " + ANSI_RESET);
                        inventario[scelta1].visualizza(scelta1);
                        break;
                    case 3:
                        System.out.print(ANSI_GREEN + "Inserisci il nuovo parametro per la quantita : " + ANSI_RESET);
                        try {
                            int cambiaquantita = 0;
                            cambiaquantita = Integer.parseInt(tastiera.readLine());
                            inventario[scelta1].setquantita(cambiaquantita);
                        } catch (NumberFormatException e) {
                            System.out.println(ANSI_RED + "Errore, inserisci una quantita valido." + ANSI_RESET);
                        } catch (IOException e) {
                            System.out.println(ANSI_RED + "Errore durante la lettura." + ANSI_RESET);
                        }
                        System.out.println(ANSI_CYAN + "\nL'inventario dopo la modifica: " + ANSI_RESET);
                        inventario[scelta1].visualizza(scelta1);
                        break;
                    case 4:
                        System.out.print(ANSI_GREEN + "Inserisci il nuovo parametro per la descrizione : " + ANSI_RESET);
                        try {
                            String cambiadescrizione = "";
                            cambiadescrizione = tastiera.readLine();
                            inventario[scelta1].setdescrizione(cambiadescrizione);
                        } catch (NumberFormatException e) {
                            System.out.println(ANSI_RED + "Errore, inserisci una descrizione valida." + ANSI_RESET);
                        } catch (IOException e) {
                            System.out.println(ANSI_RED + "Errore durante la lettura" + ANSI_RESET);
                        }
                        System.out.println(ANSI_CYAN + "\nL'inventario dopo la modifica: " + ANSI_RESET);
                        inventario[scelta1].visualizza(scelta1);
                        break;
                    case 5:
                        esci = 1;
                        break;
                    default:
                        System.out.println(ANSI_RED + "Inserisci un numero valido" + ANSI_RESET);
                        break;
                }
            }
        }
    }

    public static void cercaprodotti(Inventario[] inventario, int casella) {
        System.out.println(ANSI_YELLOW + "Opzioni Disponibili:  " + ANSI_RESET);
        System.out.println(ANSI_RED + "1" + ANSI_CYAN + " - Nome" + ANSI_RESET);
        System.out.println(ANSI_RED + "2" + ANSI_CYAN + " - Prezzo" + ANSI_RESET);
        System.out.println(ANSI_RED + "3" + ANSI_CYAN + " - Quantita" + ANSI_RESET);
        System.out.println(ANSI_RED + "4" + ANSI_CYAN + " - Esci" + ANSI_RESET);
        System.out.print(ANSI_GREEN + "Inserisci il numero in base a cio' che vuoi cercare : " + ANSI_RESET);
        BufferedReader tastiera = new BufferedReader(new InputStreamReader(System.in));
        int scelta = 0;
        boolean trovato = false;
        try {
            scelta = Integer.parseInt(tastiera.readLine());
        } catch (NumberFormatException e) {
            System.out.println(ANSI_RED + "Errore, inserisci un numero valido ." + ANSI_RESET);
        } catch (IOException e) {
            System.out.println(ANSI_RED + "Errore durante la lettura." + ANSI_RESET);
        }
        switch (scelta) {
            case 1:
                System.out.print(ANSI_GREEN + "Inserisci il nome da cercare : " + ANSI_RESET);
                String cercanome = "";
                try {
                    cercanome = tastiera.readLine();
                } catch (NumberFormatException e) {
                    System.out.println(ANSI_RED + "Errore, inserisci un nome valido." + ANSI_RESET);
                } catch (IOException e) {
                    System.out.println(ANSI_RED + "Errore durante la lettura del nome." + ANSI_RESET);
                }
                for (int i = 0; i < casella; i++) {
                    if (inventario[i] != null && cercanome.equals(inventario[i].getnome())) {
                        System.out.println(ANSI_CYAN + "Il nome " + cercanome + " e' stato trovato alla posizione " + (i + 1) + " dell'inventario " + ANSI_RESET);
                        inventario[i].visualizza(i);
                        trovato = true;
                    }
                }
                if (!trovato) {
                    System.out.println(ANSI_CYAN + "Il nome " + cercanome + " non e' stato trovato nell'inventario " + ANSI_RESET);
                }
                break;
            case 2:
                System.out.print(ANSI_GREEN + "Inserisci il prezzo da cercare : " + ANSI_RESET);
                double cercaprezzo = 0;
                try {
                    cercaprezzo = Double.parseDouble(tastiera.readLine());
                } catch (NumberFormatException e) {
                    System.out.println(ANSI_RED + "Errore, inserisci un numero valido per il prezzp ." + ANSI_RESET);
                } catch (IOException e) {
                    System.out.println(ANSI_RED + "Errore durante la lettura del prezzo ." + ANSI_RESET);
                }
                for (int i = 0; i < casella; i++) {
                    if (inventario[i] != null && cercaprezzo == inventario[i].getprezzo()) {
                        System.out.println(ANSI_CYAN + "Il prezzo " + cercaprezzo + " e' stato trovato alla posizione " + (i + 1) + " dell'inventario " + ANSI_RESET);
                        inventario[i].visualizza(i);
                        trovato = true;
                    }
                }
                if (!trovato) {
                    System.out.println(ANSI_CYAN + "Il prezzo " + cercaprezzo + " non e' stato trovato nell'inventario " + ANSI_RESET);
                }
                break;
            case 3:
                int cercaquantita = 0;
                System.out.print(ANSI_GREEN + "Inserisci la quantita da cercare : " + ANSI_RESET);
                try {
                    cercaquantita = Integer.parseInt(tastiera.readLine());
                } catch (NumberFormatException e) {
                    System.out.println(ANSI_RED + "Errore, inserisci un numero valido per la quantita ." + ANSI_RESET);
                } catch (IOException e) {
                    System.out.println(ANSI_RED + "Errore durante la lettura della quantita ." + ANSI_RESET);
                }
                for (int i = 0; i < casella; i++) {
                    if (inventario[i] != null && cercaquantita == inventario[i].getquantita()) {
                        System.out.println(ANSI_CYAN + "La quantita " + cercaquantita + " e' stato trovato alla posizione " + (i + 1) + " dell'inventario " + ANSI_RESET);
                        inventario[i].visualizza(i);
                        trovato = true;
                    }
                }
                if (!trovato) {
                    System.out.println(ANSI_CYAN + "La quantita " + cercaquantita + " non e' stato trovato nell'inventario " + ANSI_RESET);
                }
                break;
            case 4:
                break;
            default:
                System.out.println(ANSI_RED + "Inserisci un numero valido" + ANSI_RESET);
                break;
        }
    }

    public static double prezzototale(Inventario[] inventario, int casella) {
        double prezzototale = 0;
        for (int i = 0; i < casella; i++) {
            int quantita = inventario[i].getquantita();
            prezzototale = prezzototale + (inventario[i].getprezzo() * quantita);
        }
        return prezzototale;
    }

    public static void quantitatotale(Inventario[] inventario, int casella) {
        int quantitatotale = 0;
        for (int i = 0; i < casella; i++) {
            quantitatotale = quantitatotale + inventario[i].getquantita();
            System.out.println(ANSI_GREEN + "La quantita di : " + ANSI_CYAN + inventario[i].getnome() + ANSI_GREEN + " e' pari a " + ANSI_CYAN + inventario[i].getquantita() + ANSI_RESET);
        }
        System.out.println(ANSI_GREEN + "La quantita totale dei prodotti nell'inventario e' pari a " + ANSI_CYAN + quantitatotale + ANSI_RESET);
    }

    public static void ordinaprezzomaggiore(Inventario[] inventario, int casella) {
        System.out.println(ANSI_CYAN + "L'inventario ordinato secondo il prezzo in ordine decrescente :" + ANSI_RESET);
        Arrays.sort(inventario, 0, casella, new Comparator<Inventario>() {
            public int compare(Inventario p1, Inventario p2) {
                return Double.compare(p2.getprezzo(), p1.getprezzo());
            }
        });
        for (int i = 0; i < casella; i++) {
            inventario[i].visualizza(i);
        }
    }

    public static void ordinaprezzominore(Inventario[] inventario, int casella) {
        System.out.println(ANSI_CYAN + "L'inventario ordinato secondo il prezzo in ordine crescente :" + ANSI_RESET);
        Arrays.sort(inventario, 0, casella, new Comparator<Inventario>() {
            public int compare(Inventario p1, Inventario p2) {
                return Double.compare(p1.getprezzo(), p2.getprezzo());
            }
        });
        for (int i = 0; i < casella; i++) {
            inventario[i].visualizza(i);
        }
    }

    public static void ordinaquantitamaggiore(Inventario[] inventario, int casella) {
        System.out.println(ANSI_CYAN + "L'inventario ordinato secondo la quantita in ordine decrescente :" + ANSI_RESET);
        Arrays.sort(inventario, 0, casella, new Comparator<Inventario>() {
            public int compare(Inventario p1, Inventario p2) {
                return Double.compare(p2.getquantita(), p1.getquantita());
            }
        });
        for (int i = 0; i < casella; i++) {
            inventario[i].visualizza(i);
        }
    }

    public static void ordinaquantitaminore(Inventario[] inventario, int casella) {
        System.out.println(ANSI_CYAN + "L'inventario ordinato secondo la quantita in ordine crescente :" + ANSI_RESET);
        Arrays.sort(inventario, 0, casella, new Comparator<Inventario>() {
            public int compare(Inventario p1, Inventario p2) {
                return Double.compare(p1.getquantita(), p2.getquantita());
            }
        });
        for (int i = 0; i < casella; i++) {
            inventario[i].visualizza(i);
        }
    }
}