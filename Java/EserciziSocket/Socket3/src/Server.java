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

import java.io.BufferedReader;
import java.io.InputStreamReader;
import java.io.PrintWriter;
import java.net.ServerSocket;
import java.net.Socket;

public class Server {
    public static void main(String[] args) {
        try {
            //Dichiarazioni
            ServerSocket ss= new ServerSocket(9999);
            String res;
            String str;

            while(true) {
                Socket s = ss.accept();
                BufferedReader buffer = new BufferedReader(new InputStreamReader(s.getInputStream()));
                PrintWriter out = new PrintWriter(s.getOutputStream(), true);

                //Prendo la stringa dal buffer e la invio al client
                str = buffer.readLine();
                res=convertiSecondi(str);

                //Invia al client la risposta
                out.println(res);
                s.close();
            }
        } catch (Exception e) {
            e.printStackTrace();
        }
    }

    private static String convertiSecondi(String str) {
        int anni; int mesi; int giorni;
        try {
            anni=Integer.parseInt(str.split(" ")[0]);
            mesi=Integer.parseInt(str.split(" ")[1]);
            giorni=Integer.parseInt(str.split(" ")[2]);
        } catch (Exception e) {
            return "Errore nel formato";
        }
        long totaleGiorni = giorni + (mesi*30L) + (anni*360L);
        long secondi=totaleGiorni*24*60*60;
        return "I secondi totali sono: " +secondi;
    }
}