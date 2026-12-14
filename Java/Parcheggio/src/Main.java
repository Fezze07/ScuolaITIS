/*
Progetta un'app che simuli il funzionamento di un parcheggio.
Metti la possibilità di prenotare e disdire un posto.
Il posto deve essere denominato da targa (es. AA111AA), nome e cognome del cliente e indicare il tipo del veicolo (auto-camion-corriera-moto).
Inoltre, aggiungi la possibilità di modificare l'ordine del parcheggio, di stampare i posti vuoti e occupati, di specificare la data del parcheggio
di ordinare in ordine alfabetico i posti (es. 1=AA101AA 2=AA101AB 3=AA103AB) e di calcolare il prezzo del parcheggio e lo restituisca una volta prenotato.
Aggiungi anche delle opzioni al parcheggio; il tipo (al coperto, non custodito, scoperto, con accesso per disabili),
la possibilità di pagare dei supplementi (albergo vicino, il pranzo, etc) e ovviamente aumenta il prezzo in base a quali opzioni si sceglie.
CISERA FEDERICO 4DIT
 */

public class Main {
    public static void main(String[] args) {
        Parcheggio parcheggio = new Parcheggio();
        GestioneOutput output = new GestioneOutput();
        Menu menu = new Menu();

        boolean esci = true;
        while (esci) {
            int a = menu.menuPrincipale();
            switch (a) {
                case 1:
                    parcheggio.prenotaPosto();
                    break;
                case 2:
                    parcheggio.cancellaPosto();
                    break;
                case 3:
                    parcheggio.stampaParcheggio();
                    break;
                case 4:
                    parcheggio.calcolaPosti(1);
                    break;
                case 5:
                    parcheggio.calcolaPosti(2);
                    break;
                case 6:
                    parcheggio.guadagnoTotale();
                    break;
                case 7:
                    parcheggio.modificaPosto();
                    break;
                case 8:
                    parcheggio.ordina(1);
                    break;
                case 9:
                    parcheggio.ordina(2);
                    break;
                case 10:
                    parcheggio.ordina(3);
                    break;
                case 11:
                    parcheggio.gestioneDati(1);
                    break;
                case 12:
                    parcheggio.gestioneDati(2);
                    break;
                case 13:
                    output.stampaSuccesso("Grazie per aver usato il programma!");
                    esci = false;
                    break;
            }
        }
    }
}
