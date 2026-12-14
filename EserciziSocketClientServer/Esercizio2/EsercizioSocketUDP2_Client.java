package socketUDP_SequenzaCollatz;

import java.io.*;
import java.net.*;

/*
CISERA FEDERICO 5DIT 04/05/2026 
La sequenza di Collatz (o congettura 3n+1) parte da un intero positivo n 
e applica ripetutamente la regola: 
	- se n è pari si divide per 2, 
	- se è dispari si calcola 3n+1. 
La congettura afferma che la sequenza raggiunge sempre il valore 1. 

Scrivere un'applicazione client/server UDP in cui: 
Il client: 
• Legge da standard input un intero positivo n> 1 (stringa non vuota) 
• Verifica che il token sia uno solo e non vuoto; in caso contrario visualizza un errore
• Invia n al server e visualizza la risposta ricevuta
*/ 

public class Client1 {
	public static void main(String[] args) throws Exception {
		//Dichiarazioni
		InetAddress ip = InetAddress.getByName("localhost");
		int porta = 9999;
		
		if(args.length!=1) {
			System.out.println("DEVI INSERIRE SOLO UN PARAMETRO");
		} else {
			
			//Prendo il numero dall'args e verifico che sia un numero
			String msg = args[0];
			int num = Integer.parseInt(msg);
			System.out.println("Il client invia: " +num);
			
			//Creo il socket e invio il messaggio
			DatagramSocket socket = new DatagramSocket();
			socket.send(new DatagramPacket(msg.getBytes(), msg.length(), ip, porta));
			
			//Creo il buffer
			byte[] buf = new byte[256];
			DatagramPacket risposta = new DatagramPacket(buf, buf.length);
			
			//Aspetto la risposta
			socket.setSoTimeout(3000);
			socket.receive(risposta);
			System.out.println("Il client riceve: " + new String(risposta.getData(), 0, risposta.getLength()));
			
			//Chiudo la connessione
			socket.close();
		}
	}
}
