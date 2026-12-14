package SocketUDP;

/*
CISERA FEDERICO 5DIT - 09/05/2026
Il server: 
	- Visualizza la stringa ricevuta dal client 
	- Verifica le credenziali confrontandole con una struttura dati opportunamente valorizzata 
		(almeno 3 utenti); se non corrispondono, invia "Errore: credenziali non valide" 
	- Se le credenziali sono corrette, applica il cifrario di Cesare al testo usando charAt: 
		per ogni carattere, se è una lettera (A-Z o a-z) sposta il suo codice di k posizioni in avanti nell'alfabeto (modalità 0) 
		o all'indietro (modalità 1) usando l'aritmetica modulare su 26;
		i caratteri non alfabetici rimangono invariati 
	- Invia al client: "Login effettuato. Risultato: 
 */


import java.net.*;

public class EsercizioSocketUPD3_Server implements Runnable {
    private DatagramSocket socket;

    public EsercizioSocketUPD3_Server (int porta) throws Exception {
        socket = new DatagramSocket(porta);
    }

    public void run () {
        while(true) {
            try {

                //Creo il buffer per ricevere i pacchetti
                byte[] bufferInput = new byte[256];

                //Ricevo i dati inviati al client
                DatagramPacket pkt = new DatagramPacket(bufferInput, bufferInput.length);
                socket.receive(pkt);

                //Processo i dati
                String msg = new String(pkt.getData(), 0, pkt.getLength());
                System.out.println("Il server riceve: " +msg);
                String risposta= verificaCredenziali(msg);

                //Creo il buffer per la risposta e invio il messaggio
                byte[] bufferRisposta = risposta.getBytes();
                socket.send(new DatagramPacket(bufferRisposta, bufferRisposta.length, pkt.getAddress(), pkt.getPort()));

                //Chiudo la connessione
                socket.close();

            } catch (Exception e) {
                e.printStackTrace();
            }
        }
    }

    private String verificaCredenziali(String msg) {
        return "ciao";
    }

    public static void main(String[] args) throws Exception {
        int porta = 9999;
        new Thread(new EsercizioSocketUPD3_Server(porta)).start();
    }
}
