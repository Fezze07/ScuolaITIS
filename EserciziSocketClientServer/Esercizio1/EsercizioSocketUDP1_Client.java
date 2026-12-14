package SocketUDP;

import java.net.*;

public class Client {
	public static void main(String[] args) throws Exception {
		//Dichiarazioni
		InetAddress ip = InetAddress.getByName("localhost");
		int porta = 9999;
		
		for(int i=0; i<args.length; i++) {
			
			//Prendo i parametri dell'args
			String msg = args[i];
			System.out.println("Il client invia: " +msg);
			
			//Creo il socket 
			DatagramSocket socket = new DatagramSocket();
			socket.send(new DatagramPacket(msg.getBytes(), msg.length(), ip, porta));
			
			//Creo il buffer e il packet per ricevere la risposta del server
			byte[] buf = new byte[256];
			DatagramPacket risposta = new DatagramPacket(buf, buf.length);
			
			//Aspetto 3 secondi per la risposta
			socket.setSoTimeout(3000);
			socket.receive(risposta);
			System.out.print("Il server ha risposto con: " + new String(risposta.getData(), 0, risposta.getLength()));
			
			//Chiudo il socket ad ogni connessione
			socket.close();
		}
	}
}
