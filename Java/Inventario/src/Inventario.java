import java.io.*;
import java.io.BufferedWriter;      //utilizzato per scrivere il file txt per salvare
import java.io.FileWriter;          //utilizzato per scrivere il file txt per salvare
import java.io.FileReader;          //utilizzato per leggere il file txt per caricare

class Inventario
{
    private String nome;
    private int quantita;
    private double prezzo;
    private String descrizione;
    final static String ANSI_RESET = "\u001B[0m";
    final static String ANSI_RED = "\u001B[31m";        // usato per il colore rosso
    final static String ANSI_CYAN = "\u001B[36m";       // usato per il colore blu chiaro
    final static String ANSI_GREEN = "\u001B[32m";      // usato per il colore verde
    final static String ANSI_YELLOW = "\u001B[33m";     // usato per il colore giallo

    public void inseriscidati() {
        BufferedReader tastiera = new BufferedReader(new InputStreamReader(System.in));
        System.out.println(ANSI_YELLOW + "=======================================");
        System.out.println("        INSERIMENTO DATI PRODOTTO");
        System.out.println("=======================================" + ANSI_RESET);
        System.out.print(ANSI_GREEN + "Nome del prodotto: " + ANSI_RESET);
        try {
            nome = tastiera.readLine();
        } catch (IOException e) {
            System.out.println(ANSI_RED + "Errore durante la lettura del nome del prodotto." + ANSI_RESET);
        }
        boolean Quantitagiusto = true;
        while (Quantitagiusto) {
            System.out.print(ANSI_GREEN + "Quanti? : " + ANSI_RESET);
            try {
                quantita = Integer.parseInt(tastiera.readLine());
                if (quantita > 0) {
                    Quantitagiusto = false;
                } else {
                    System.out.println(ANSI_RED + "La quantita deve essere maggiore di 0." + ANSI_RESET);
                }
            } catch (NumberFormatException e) {
                System.out.println(ANSI_RED + "Errore, inserisci un numero valido per la quantita ." + ANSI_RESET);
            } catch (IOException e) {
                System.out.println(ANSI_RED + "Errore durante la lettura della quantita ." + ANSI_RESET);
            }
        }
        boolean Prezzogiusto = true;
        while (Prezzogiusto) {
            System.out.print(ANSI_GREEN + "Costo? : " + ANSI_RESET);
            try {
                prezzo = Double.parseDouble(tastiera.readLine());
                if (prezzo > 0) {
                    Prezzogiusto = false;
                } else {
                    System.out.println(ANSI_RED + "Il prezzo deve essere maggiore di 0." + ANSI_RESET);
                }
            } catch (NumberFormatException e) {
                System.out.println(ANSI_RED + "Errore, inserisci un numero valido per il prezzo ." + ANSI_RESET);
            } catch (IOException e) {
                System.out.println(ANSI_RED + "Errore durante la lettura del prezzo." + ANSI_RESET);
            }
        }
        System.out.print(ANSI_GREEN + "Vuoi inserire una descrizione? Digita " + ANSI_CYAN + "1 : " + ANSI_RESET);
        try {
            int scelta = Integer.parseInt(tastiera.readLine());
            if (scelta == 1) {
                System.out.print(ANSI_GREEN + "Descrizione? : " + ANSI_RESET);
                try {
                    descrizione = tastiera.readLine();
                } catch (IOException e) {
                    System.out.println(ANSI_RED + "Errore durante la lettura della descrizione." + ANSI_RESET);
                }
            }
        } catch (IOException e) {
            System.out.println(ANSI_RED + "Errore durante la lettura" + ANSI_RESET);
        } catch (NumberFormatException e) {
            System.out.println(ANSI_RED + "Errore, inserisci un numero valido" + ANSI_RESET);
        }
    }

    public void visualizza(int i) {
        if (nome != null && !nome.isEmpty()) {
            System.out.println(ANSI_YELLOW + "=======================================");
            System.out.println("                CASELLA " + (i + 1));
            System.out.println("=======================================" + ANSI_RESET);
            System.out.println(ANSI_CYAN + "Il nome : " + ANSI_RESET + nome);
        }
        if (quantita != 0) {
            System.out.println(ANSI_CYAN + "Quantita  : " + ANSI_RESET + quantita);
        }
        if (prezzo != 0) {
            System.out.println(ANSI_CYAN + "Costo : " + ANSI_RESET + prezzo + " euro");
        }
        if (descrizione != null && !descrizione.isEmpty()) {
            System.out.println(ANSI_CYAN + "Descrizione : " + ANSI_RESET + descrizione);
        }
    }

    public String getnome() {
        return nome;
    }
    public void setnome(String nome) {
        this.nome=nome;
    }
    public double getprezzo() {
        return prezzo;
    }
    public void setprezzo(double prezzo) {
        this.prezzo=prezzo;
    }
    public int getquantita() {
        return quantita;
    }
    public void setquantita(int quantita) {
        this.quantita=quantita;
    }
    public String getdescrizione() {
        return descrizione;
    }
    public void setdescrizione(String descrizione) {
        this.descrizione=descrizione;
    }

    public void salvainventario(Inventario[] inventario) {
        int indice=1;
        try(BufferedWriter scrivi = new BufferedWriter(new FileWriter("Inventario.txt"))) {
            for(Inventario prodotto:inventario)
            {
                if(prodotto!=null)
                {
                    scrivi.write("Indice " +indice + "\n");
                    scrivi.write("Nome : " +prodotto.getnome() + "\n");
                    scrivi.write("Quantita : " +prodotto.getquantita() + "\n");
                    scrivi.write("Prezzo : " +prodotto.getprezzo() + "\n");
                    if(prodotto.getdescrizione() != null && !prodotto.getdescrizione().isEmpty())
                    {
                        scrivi.write("Descrizione : " +prodotto.getdescrizione() + "\n\n");
                    }
                    else
                    {
                        scrivi.write("Descrizione : " +"Nessuna descrizione\n\n");
                    }
                    indice++;
                }
            }
        } catch(IOException e) {
            System.out.println(ANSI_RED+ "Errore durante il salvataggio dell'inventario: " +ANSI_RESET + e.getMessage());
        }
    }
    public static int caricainventario(Inventario[] inventario, int casella) {
        try(BufferedReader leggi = new BufferedReader(new FileReader("Inventario.txt"))) {
            String riga;
            int i = 0;
            while ((riga = leggi.readLine()) != null) {
                if (riga.startsWith("Indice")) {
                    int indice = Integer.parseInt(riga.split(" ")[1]);
                    String nome = leggi.readLine().split(":")[1].trim();
                    int quantita = Integer.parseInt(leggi.readLine().split(":")[1].trim());
                    double prezzo = Double.parseDouble(leggi.readLine().split(":")[1].trim());
                    String descrizione = leggi.readLine().split(":")[1].trim();
                    if (descrizione.equals("Nessuna descrizione")) {
                        descrizione = null;
                    }
                    if (i < inventario.length) {
                        inventario[i] = new Inventario();
                        inventario[i].setnome(nome);
                        inventario[i].setquantita(quantita);
                        inventario[i].setprezzo(prezzo);
                        inventario[i].setdescrizione(descrizione);
                        i++;
                        casella++;
                    } else {
                        System.out.println(ANSI_RED + "Errore: l'inventario e' pieno." + ANSI_RESET);
                    }
                }
            }
        }
        catch(IOException | NumberFormatException e) {
            System.out.println(ANSI_RED+ "Errore durante il caricamento dell'inventario: "+ANSI_RESET + e.getMessage());
            System.out.println(ANSI_CYAN+ "Il sistema carichera un nuovo inventario da zero" +ANSI_RESET);
        }
        return casella;
    }
}