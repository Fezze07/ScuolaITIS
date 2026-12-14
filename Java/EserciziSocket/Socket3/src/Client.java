/*
Cisera Federico 5DIT - 08/03/2026
Scrivere una applicazione client/server in cui:
   Il client:
   o Legge una stringa da standard input che deve avere la seguente sintassi:
   ▪ “anni, mesi, giorni” (es: “1 2 10”)
   o Invia al processo server la stringa.
   o Visualizza la risposta del processo server
   Il server:
   o Visualizza la stringa ricevuta dal processo client
   o Ricava dalla stringa: anni, mesi, giorni e converte tutto in giorni (es:1*360+2*30+10)
   o Invia al processo client i secondi totali.
 */
import java.io.*;
import java.net.*;

public class Client {
    public static void main(String[] args) {
        try {
            //Dichiarazioni
            BufferedReader tastiera = new BufferedReader(new InputStreamReader(System.in));
            Socket s = new Socket("localhost", 9999);
            BufferedReader buffer = new BufferedReader(new InputStreamReader(s.getInputStream()));
            PrintWriter out = new PrintWriter(s.getOutputStream(), true);
            String res;
            String str;

            //Prendo la stringa da input e la invio al server
            System.out.print("Inserisci la stringa nel formato (anni, mesi, giorni): ");
            str= tastiera.readLine();
            out.println(str);

            //Aspetto la risposta dal server
            res= buffer.readLine();
            System.out.println("Il server ha risposto con: " +res);
            s.close();
        } catch (Exception e) {
            e.printStackTrace();
        }
    }
}