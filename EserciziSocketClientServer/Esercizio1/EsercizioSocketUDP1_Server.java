package SocketUDP;

import java.net.*;

//Implemento Runnable per poter lanciare più istanze
public class Server implements Runnable {
	private DatagramSocket socket;
	
	//Costruttore con la porta
	public Server(int porta) throws Exception {
		socket= new DatagramSocket(porta);
	}
	
	//Ogni volta si ripete
	public void run() {
		while (true) {
			try {
				//Serve per salvare il messaggio inviato dal client
				byte[] buf = new byte[256];
				
				//Il contenitore del messaggio
				DatagramPacket pkt = new DatagramPacket(buf, buf.length);
				socket.receive(pkt);
				
				//Ricevo il messaggio passato al server
				String msg = new String(pkt.getData(), 0, pkt.getLength());
				System.out.print("Il server ha ricevuto: " +msg);
				
				//Creo la risposta e invio il messaggio
				byte[] risposta = ("Risposta: " +msg).getBytes();
				socket.send(new DatagramPacket(risposta, risposta.length, pkt.getAddress(), pkt.getPort()));
				
			} catch(Exception e) {
				e.printStackTrace();
			}
		}
	}
	
	public static void main(String[] args) throws Exception {
		int porta = 9999;
		new Thread(new Server(porta)).start();
	}
}
