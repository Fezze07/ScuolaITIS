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

import java.io.BufferedReader;
import java.io.InputStreamReader;
import java.io.PrintWriter;
import java.net.ServerSocket;
import java.net.Socket;
import java.util.ArrayList;

public class Server {
    private static ArrayList<User> listaUtenti = new ArrayList<>();

    public static void main(String[] args) {
        try {
            //Dichiarazioni
            ServerSocket ss = new ServerSocket(9999);
            String res;
            String str;

            //Crea gli utenti nel server
            User a = new User("a", "a", 1); listaUtenti.add(a);
            User b = new User("b", "b", 2); listaUtenti.add(b);
            User c = new User("c", "c", 3); listaUtenti.add(c);
            User d = new User("d", "d", 4); listaUtenti.add(d);

            while(true) {
                Socket s = ss.accept();
                BufferedReader buffer = new BufferedReader(new InputStreamReader(s.getInputStream()));
                PrintWriter out = new PrintWriter(s.getOutputStream(), true);

                //Analizzo la stringa e la mando al client
                str = buffer.readLine();
                res=verificaLogin(str);
                out.println(res);
                s.close();
            }

        } catch (Exception e) {
            e.printStackTrace();
        }
    }

    private static String verificaLogin(String str) {
        String res = "Le credenziali non corrispondono"; String user; String password; int numero;

        //Prendo parametri e verifico il formato
        try {
            user = str.split(" ")[0];
            password = str.split(" ")[1];
            numero = Integer.parseInt(str.split(" ")[2]);
        } catch (Exception e) {
            return "Errore nel formato";
        }

        //Verifico che esistano
        for(User u : listaUtenti) {
            if((u.user.equals(user)) && (u.password.equals(password)) && (u.numero==numero)) {
                String numeroBinario=convertiBinario(numero);
                res="Login avvenuto correttamente, il tuo numero è: " +numeroBinario;
                break;
            }
        }
        return res;
    }

    private static String convertiBinario(int n) {
        String bin="";
        if(n==0) return "0";
        while (n!=0) {
            int resto= n%2;
            n=n/2;
            bin=resto+bin;
        }
        return bin;
    }
}