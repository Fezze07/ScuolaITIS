package socketUDP_SequenzaCollatz;

import java.net.*;
import java.io.*;
import java.util.*;

/*
CISERA FEDERICO 5DIT 04/05/2026 
La sequenza di Collatz (o congettura 3n+1) parte da un intero positivo n 
e applica ripetutamente la regola: 
	- se n è pari si divide per 2, 
	- se è dispari si calcola 3n+1. 
La congettura afferma che la sequenza raggiunge sempre il valore 1. 

Il server: 
• Visualizza il valore ricevuto dal client 
• Calcola la sequenza di Collatz a partire da n usando un ciclo:
 	- se il valore corrente è pari applica n←n/2, 
 	- altrimenti n← 3 x n + 1; 
 	- il ciclo termina quando n = 1. 
 	- Raccogliere tutti i valori (incluso il valore iniziale e il valore finale 1)
 	 	in una stringa separata da spazi 
• Conta il numero di passi (iterazioni del ciclo) 
• Invia al client: "Collatz (N): seq Passi: p" 
	dove seq è la sequenza completa e P il numero di passi 
 */

public class Server1 implements Runnable {
	
	private DatagramSocket socket;
	public Server1(int porta) throws Exception {
		socket = new DatagramSocket(porta);
	}
	
	public void run() {
		while(true) {
			try {
				
				//Creo il buffer per prendere la risposta
				byte[] buffer = new byte[256];
				DatagramPacket pkt = new DatagramPacket(buffer, buffer.length);
				
				//Ricevo la risposta
				socket.receive(pkt);
				int num = Integer.parseInt(new String(pkt.getData(), 0, pkt.getLength()));
				System.out.println("Il server riceve: " +num);
				
				//Creo la risposta e la invio al client
				String risposta = creaSequenzaCollatz(num);
				byte[] bufferRisposta = ("Risposta: " +risposta).getBytes();
				
				System.out.println("Il server invia: " +risposta);
				socket.send(new DatagramPacket(bufferRisposta, bufferRisposta.length, pkt.getAddress(), pkt.getPort() ));
				
			} catch (Exception e) {
				e.printStackTrace();
			}
		}
	}
	
	private String creaSequenzaCollatz(int num) {
		int passi=0;
		ArrayList<Integer> lista = new ArrayList<>();
		
		while(num!=1) {
			//Se è pari, applico n←n/2
			if((num%2)==0) {
				num/=2;
			} 
			//se è dispari, applico n← 3xn +1;
			else {
				num=(3*num)+1;
			}
			lista.add(num);
			passi++;
		}
		
		//Creo la risposta
		String risposta = "Collatz "; 
		for(int i=0; i<lista.size(); i++) {
			risposta = risposta.concat(lista.get(i)+ " ");
		}
		risposta = risposta.concat(": seq Passi: "+passi);
		return risposta;
	}

	public static void main(String[] args) throws Exception {
		int porta=9999;
		new Thread(new Server1(porta)).start();;
	}
}
