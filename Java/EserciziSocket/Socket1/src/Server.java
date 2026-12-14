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

public class Server {
    public static void main(String[] args) {
        try {
            //Dichiarazioni
            ServerSocket ss = new ServerSocket(9999);
            String res;
            int n;

            while(true) {
                Socket s = ss.accept();
                BufferedReader buffer = new BufferedReader(new InputStreamReader(s.getInputStream()));
                PrintWriter out = new PrintWriter(s.getOutputStream(), true);

                //Prendi numero dal client ed effettua le operazioni
                String input = buffer.readLine();

                if (input!= null) {
                    //Verifico il numero
                    n = Integer.parseInt(input);
                    res=verificaPrimo(n);

                    //Invio al client la risposta
                    out.println(res);
                    s.close();
                }
            }
        } catch (Exception e) {
            e.printStackTrace();
        }
    }

    public static String verificaPrimo(int n) {
        boolean primo=false;
        String res="I divisori di " +n+ " sono: ";
        for(int i=2; i<n; i++) {
            if((n%i)==0) {
                primo=true;
                res+=i+ " ";
            }
        }
        if(!primo) return "Il numero è primo";
        return res;
    }
}