/*
CISERA FEDERICO 4DIT
Imposta un registro di una classe in cui dati nomi e cognomi di alcuni alunni, segnare se essi sono presenti o no
Agli alunni presenti, assegnare anche il voto della verifica. Calcolare la media del voto della verifica
 */

import java.io.BufferedReader;
import java.io.IOException;
import java.io.InputStreamReader;
import java.util.Vector;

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

class Registro {
    Vector <Alunno> registro = new Vector<>();
    BufferedReader tastiera = new BufferedReader(new InputStreamReader(System.in));
    public void aggiungiAlunno(Alunno alunno) {
        registro.add(alunno);
    }

    public void stampaClasse() {
        System.out.println("---------------------------------------");
        System.out.println("La classe è composta da : ");
        Alunno a;
        for(int i=0; i<registro.size(); i++) {
            a=registro.elementAt(i);
            System.out.print("Alunno " +(i+1) +": " ); a.stampaAlunno(); System.out.println();
        }
        System.out.println("---------------------------------------");
    }
    public void appello() {
        System.out.println("APPELLO -(P)/(A)- con voto per i presenti -(1-10)-");
        Alunno a;
        boolean presenza=true;   String presenzaTastiera="";
        double voto=0.0;
        for(int i=0; i<registro.size(); i++) {
            int controllo=1;
            while(controllo==1) {
                a = registro.elementAt(i);
                a.stampaAlunno();
                System.out.print(" -> Presente? : ");
                try {
                    presenzaTastiera = tastiera.readLine();
                } catch (IOException e) {
                    System.out.println("Errore nell'inserimento della presenza");
                }
                if (presenzaTastiera.toUpperCase().equals("P")) {
                    presenza = true;
                    int controllo2=0;
                    while(controllo2==0) {
                        try {
                            System.out.print(" -> Voto? : ");
                            voto = Double.parseDouble(tastiera.readLine());
                            controllo2=1;
                        } catch (IOException e) {
                            System.out.println("Errore nell'inserimento del voto");
                        } catch (NumberFormatException e) {
                            System.out.println("Errore nel formato del voto");
                        }
                    }
                    a.setVoto(voto);
                    controllo = 0;
                } else {
                    if (presenzaTastiera.toUpperCase().equals("A")) {
                        presenza = false;
                        controllo = 0;
                    } else {
                        System.out.println("ERRORE -> Inserisci una lettera valida");
                        controllo = 1;
                    }
                }
                a.setPresente(presenza);
            }
        }
        System.out.println("---------------------------------------");
    }

    public double getMediaVoti() {
        double media=0.0;
        int contaPresenti=0;
        Alunno a;
        for(int i=0; i< registro.size(); i++) {
            a=registro.elementAt(i);
            if(a.getPresente()) {
                media=media+a.getVoto();
                contaPresenti++;
            }
        }
        media=media/contaPresenti;
        return media;
    }
}

class Alunno {
    private String nome;
    private String cognome;
    private double voto;
    private boolean presente;
    public Alunno(String nome,String cognome) {
        this.nome=nome;
        this.cognome=cognome;
        this.voto=0.0;
        this.presente=false;
    }

    public void setVoto(double voto) {
        this.voto=voto;
    }
    public double getVoto() {
        return voto;
    }
    public void setPresente(boolean presente) {
        this.presente=presente;
    }
    public boolean getPresente() {
        return presente;
    }
    public void stampaAlunno() {
        System.out.print(nome +" "+cognome);
    }
}

