import java.io.BufferedReader;
import java.io.IOException;
import java.io.InputStreamReader;

public class GestioneInput {
    private final BufferedReader tastiera = new BufferedReader(new InputStreamReader(System.in));
    GestioneOutput output = new GestioneOutput();

    public String leggiStringa(String testo) {
        String input = "";
        while (input.isEmpty()) {
            output.stampaMessaggi(testo);
            try {
                input = tastiera.readLine();
            } catch (IOException e) {
                output.stampaErrore("Errore durante la lettura.");
            }
        }
        return input;
    }

    public String leggiTipo(String testo) {
        String input;
        while (true) {
            output.stampaMessaggi(testo);
            try {
                input = tastiera.readLine();
                if (input.equalsIgnoreCase("auto") || input.equalsIgnoreCase("moto") || input.equalsIgnoreCase("camion") || input.equalsIgnoreCase("corriera")) {
                    break;
                } else {
                    output.stampaErrore("Errore, ci possono essere solo auto, moto, camion e corriere!");
                }
            } catch (IOException e) {
                output.stampaErrore("Errore durante la lettura.");
            }
        }
        return input;
    }

    public String leggiTarga(String testo) {
        String input;
        while (true) {
            output.stampaMessaggi(testo);
            try {
                input = tastiera.readLine();
                if (input != null) {
                    input = input.toUpperCase();
                    if (input.length() == 7 &&
                            Character.isLetter(input.charAt(0)) && Character.isLetter(input.charAt(1)) &&
                            Character.isDigit(input.charAt(2)) && Character.isDigit(input.charAt(3)) && Character.isDigit(input.charAt(4)) &&
                            Character.isLetter(input.charAt(5)) && Character.isLetter(input.charAt(6))) {
                        break;
                    } else {
                        output.stampaErrore("Errore, la targa deve avere il formato AA111AA");
                    }
                }
            } catch (IOException e) {
                output.stampaErrore("Errore durante la lettura.");
            }
        }
        return input;
    }

    public int leggiInt(String testo) {
        int numero = -1;
        while (numero == -1) {
            output.stampaMessaggi(testo);
            try {
                numero = Integer.parseInt(tastiera.readLine());
            } catch (NumberFormatException e) {
                output.stampaErrore("Errore, inserisci un numero valido.");
            } catch (IOException e) {
                output.stampaErrore("Errore durante la lettura.");
            }
        }
        return numero;
    }
    public int leggiIntPositivo(String testo) {
        int numero;
        do {
            numero = leggiInt(testo);
            if (numero <= 0) output.stampaErrore("Il numero deve essere maggiore di 0.");
        } while (numero <= 0);
        return numero;
    }

}

