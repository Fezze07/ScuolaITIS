public class GestioneOutput {
    public static final String RESET = "\u001B[0m";
    public static final String ROSSO = "\u001B[31m";
    public static final String VERDE = "\u001B[38;5;35m";
    public static final String VERDE_ACQUA = "\u001B[38;5;49m";
    public static final String AZZURRO_CHIARO = "\u001B[38;5;117m";
    public static final String VIOLA = "\u001B[38;5;141m";

    public void stampaErrore(String messaggio) {
        System.out.println(ROSSO + messaggio + RESET);
    }

    public void stampaSuccesso(String messaggio) {
        for (int i = 0; i < messaggio.length(); i++) {
            char carattere = messaggio.charAt(i);
            if (Character.isDigit(carattere)) {
                System.out.print(VIOLA + carattere + RESET);
            } else {
                System.out.print(VERDE + carattere + RESET);
            }
        }
        System.out.println();
    }

    public void stampaMessaggi(String messaggio) {
        for (int i = 0; i < messaggio.length(); i++) {
            char carattere = messaggio.charAt(i);
            if (Character.isDigit(carattere)) {
                System.out.print(VIOLA + carattere + RESET);
            } else {
                System.out.print(AZZURRO_CHIARO + carattere + RESET);
            }
        }
    }

    public void stampaPosto(Posto posto) {
        if (posto != null) {
            String formato = String.format("%-25s %-20s %-20s %-10s",
                    "Nome: " + posto.getNome() + " " + posto.getCognome(),
                    "Targa: " + posto.getTarga(),
                    "Veicolo: " + posto.getTipo(),
                    "Costo: " + posto.getCosto() + "€"
            );
            System.out.println(AZZURRO_CHIARO + formato + RESET);
        }
    }


    public void stampaTitolo(String titolo) {
        titolo = titolo.toUpperCase();
        String bordo = "=".repeat(titolo.length() + 16);
        String spazi = " ".repeat((bordo.length() - titolo.length()) / 2);
        System.out.println(VERDE_ACQUA + "\n" + bordo);
        System.out.println(spazi + titolo + spazi);
        System.out.println(bordo + RESET);
    }

}