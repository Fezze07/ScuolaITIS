package SocketUDP;

/*
CISERA FEDERICO 5DIT - 09/05/2026
Il client:
	- Legge da standard input una stringa con la sintassi: "user password testo k modalita"
		dove k è lo shift (intero positivo) e modalita vale 0 per cifrare oppure 1 per decifrare (es: "alice pass42 CIAO 3 0")
	- Verifica che il formato sia corretto (cinque token non vuoti) e che modalita sia 0 o 1;
		in caso contrario visualizza un errore e non invia nulla
	- Invia la stringa al server e visualizza la risposta ricevuta
 */

import java.net.*;
import java.io.*;

public class EsercizioSocketUPD3_Client {
    public static void main(String[] args) throws Exception {

        //Dichiarazioni
        InetAddress ip = InetAddress.getByName("localhost");
        int porta = 9999;

        //Verifico il numero degli argomenti
        if(args.length != 5) {
            System.out.println("Devi usare il formato (user password testo k (intero) modalita (0-1))");
        } else {

            //Prendo gli argomenti
            String user = args[0];
            String password = args[1];
            String testo = args[2];
            int k = Integer.parseInt(args[3]);
            int modalita = Integer.parseInt(args[4]);

            if(modalita != 0 && modalita != 1) {
                System.out.println("Modalita deve essere: (0-1))");
            } else {

                //Compongo il messaggio
                String msg = user+" "+password+" "+testo+" "+k+" "+modalita;
                System.out.println("Il client invia: "+msg);

                //Creo il socket e invio il messaggio
                DatagramSocket socket = new DatagramSocket();
                socket.send(new DatagramPacket(msg.getBytes(), msg.length(), ip, porta));

                //Creo il buffer per ricevere la risposta
                byte[] bufferRisposta = new byte[256];
                DatagramPacket risposta = new DatagramPacket(bufferRisposta, bufferRisposta.length);

                //Aspetto e ricevo il messaggio
                socket.setSoTimeout(3000);
                socket.receive(risposta);
                System.out.println("Il client riceve: " + new String(risposta.getData(), 0, risposta.getLength()));

                //Chiudo la connessione
                socket.close();
            }
        }
    }
}