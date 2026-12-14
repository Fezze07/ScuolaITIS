public class Prezzi {

    public int getPrezzo(String tipo) {
        return switch (tipo) {
            case "auto" -> 40;
            case "moto" -> 30;
            case "camion" -> 50;
            case "corriera" -> 60;
            default -> 0;
        };
    }

    //"Custodia Parcheggio", "Albergo", "Accesso a disabili", "Bagni", "Area Picnic", "Pieno di Benzina/Gasolio/Metano"
    public int getPrezzoOpzioni(int opzione) {
        return switch (opzione) {
            case 1, 3, 5 -> 5;
            case 2 -> 30;
            case 4 -> 1;
            case 6 -> 50;
            default -> 0;
        };
    }
}
