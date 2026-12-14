/*
CISERA FEDERICO 5DIT - 08/03/2026
Scrivere una applicazione client/server in cui:
Il client:
   o Legge un numero intero da standard input
   o Invia al processo server il numero n.
   o Visualizza la risposta del processo server
Il server:
   o Visualizza il numero ricevuto dal processo client
   o Verifica se il numero n non è primo.
   o Invia al processo client “numero primo” o “i divisori del numero n sono:n1,…, nn”.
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
            int n;

            //Prendi numero
            System.out.print("Inserisci il numero da tastiera : ");
            n=Integer.parseInt(tastiera.readLine());

            //Invio al server e aspetto la risposta
            out.println(n);
            res=buffer.readLine();
            System.out.println("Il server ha risposto: " +res);

            s.close();
        } catch (Exception e) {
            e.printStackTrace();
        }
    }
}