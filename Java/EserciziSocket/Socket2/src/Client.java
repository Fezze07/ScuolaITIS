/*
  Cisera Federico 5DIT - 08/03/2026
  Scrivere una applicazione client/server in cui:
  Il client:
   o Legge una stringa da standard input che deve avere la seguente sintassi:
   ▪ “user password numero”
   o Invia al processo server la stringa dopo averne verificato il formato.
   o Visualizza la risposta del processo server
  Il server:
   o Visualizza la stringa ricevuta dal processo client
   o Ricava dalla stringa: user, password e verifica l’esistenza dell’utente e della password in
   una struttura dati opportuna e valorizzata (array o matrice)
   o Invia al processo client un msg di errato login se i dati delle credenziali non corrispondono,
   altrimenti invia al processo client un msg di avvenuto login insieme alla conversione
   binaria del numero.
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

            //Prendi in input la stringa e manda al server
            System.out.print("Inserisci una string con il seguente formato (user password numero): ");
            str = tastiera.readLine();
            out.println(str);

            //Aspetto la risposta
            res = buffer.readLine();
            System.out.println("Il server ha risposto con: " + res);
            s.close();

        } catch (Exception e) {
            e.printStackTrace();
        }
    }
}