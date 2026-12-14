/*
CISERA FEDERICO 4DIT
Imposta un registro di una classe in cui dati nomi e cognomi di alcuni alunni, segnare se essi sono presenti o no
Agli alunni presenti, assegnare anche il voto della verifica. Calcolare la media del voto della verifica
 */

public class Main {
    public static void main(String[] args) {
        Registro registro = new Registro();
        Alunno a1 = new Alunno("Federico" ,"Cisera");    registro.aggiungiAlunno(a1);
        Alunno a2 = new Alunno("Nohayla" ,"Sabiry");    registro.aggiungiAlunno(a2);
        Alunno a3 = new Alunno("Denis" ,"Obrija");    registro.aggiungiAlunno(a3);
        Alunno a4 = new Alunno("Matteo" ,"Bottari");    registro.aggiungiAlunno(a4);
        Alunno a5 = new Alunno("Gianluca" ,"Calligaris");    registro.aggiungiAlunno(a5);
        registro.stampaClasse();
        registro.appello();
        System.out.println("La media dei voti della verifica è pari a : " +registro.getMediaVoti());
    }
}