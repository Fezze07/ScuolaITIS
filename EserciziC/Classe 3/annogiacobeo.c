/*Scrivi un programma che legge in input una data (dataOggi) e verifica se 
appartiene a un anno giacobeo (sapendo che un anno si dice giacobeo 
quando il 25 luglio cade di domenica).   Inoltre, il programma calcola 
quanti giorni “dista” il 25 luglio (cioè quanto dista la data Giacobea da dataOggi). */
#include <stdio.h>
#include <stdlib.h>

int dataDiOggiInParti();                //visualizza la data in un certo formato
void ilNumInGiornoDellaSettimana(int);  //visualizza la data in un certo formato
void ilNumInMese(int);					//visualizza la data in un certo formato
void determinaAnnoBisestile();			//serve per calcolare la distanza dei giorni
void annoGiacobeoPassato();				//determina se un anno e' Giacobeo
int distanzaDaDataDiOggi();				//calcola i numeri di giorni da una certa data
int meseCumulato(int);					//calcola i giorni trascorsi da gennaio 
										//al mese precedente a quello corrente		
//int annoCumulato(int);				//calcola i giorni trascorsi dall'anno inserito da input
										//all'anno corrente, cioe' quello odierno.

int main ()
{
 	int giorno, mese, anno, distanzaInGiorni;	//giornoDellaSettimana;
	giorno = dataDiOggiInParti();            	//ilNumInGiornoDellaSettimana(giorno);
	mese = dataDiOggiInParti();
	anno = dataDiOggiInParti();
	printf("La data di oggi e' %d", giorno);	//visualizza la data in un certo formato
	ilNumInGiornoDellaSettimana(giorno);		//visualizza la data in un certo formato
	ilNumInMese(mese);							//visualizza la data in un certo formato
	printf("%d ", anno);						//visualizza la data in un certo formato
	distanzaInGiorni = distanzaDaDataDiOggi();	//.....
	printf("\nSono passati %d giorni.", distanzaInGiorni);
	annoGiacobeoPassato();
	determinaAnnoBisestile();
 	
return 0;
}
int dataDiOggiInParti()
{
	int datoParzDelCalend;
	printf("inserisci parti della data\n\t");
	scanf("%d", &datoParzDelCalend);
	return datoParzDelCalend;
}

int distanzaDaDataDiOggi()
{
	int giorno, mese, anno;
	int giorniInMese=0;
	int giornoCorrente = dataDiOggiInParti();
	int meseCorrente = dataDiOggiInParti();
	int annoCorrente = dataDiOggiInParti();
	int meseX = meseCumulato(meseCorrente-1); //mi ritorna il numero di giorni cumulato
	if(meseCorrente!=mese) giorniInMese = meseX;
	printf("\nI giorni del mese precedente sono %d ", giorniInMese);
	return giornoCorrente+giorniInMese-1;
}
int meseCumulato(int mese)
{
	switch(mese)
 	{
 	  case 0:
 	  	return 0;
  	  break;
	  case 1:
 	  	return 31;
  	  break;
  	  case 2:
  	  	return 28+31;
  	  break;
  	  case 3:
  	  	return 31+59;
  	  break;
  	  case 4:
  	  	return 30+90;
  	  break;
  	  case 5:
  	  	return 31+120;
  	  break;
  	  case 6:
  	  	return 30+151;
  	  break;
  	  case 7:
  	  	return 31+181;
  	  break;
  	  case 8:
  	  	return 31+212;
  	  break;
  	  case 9:
  	  	return 30+243;
  	  break;
  	  case 10:
  	  	return 31+273;
  	  break;
  	  case 11:
  	  	return 30+304;
  	  break;
  	  case 12:
  	  	return 31+334;
  	  break;
	}
}*/
void annoGiacobeoPassato()
{
	int anno;
	int anno1=2021;
	printf("Inserisci anno da definire possibilmente giacobeo ");
	scanf("%d", &anno);
	for(anno1; anno1>0 && anno<anno1;)
	{
		anno1-=11;
		printf("\nL'anno %d e' giacobeo", anno1);
		if(anno>anno1) 
		{
			printf("\nL'anno %d non e' giacobeo", anno);
			break;
		}
		anno1-=6;
		printf("\nL'anno %d e' giacobeo", anno1);
		if(anno>anno1) 
		{
			printf("\nL'anno %d non e' giacobeo", anno);
			break;
		}
		anno1-=5;
		printf("\nL'anno %d e' giacobeo", anno1);
		if(anno>anno1) 
		{
			printf("\nL'anno %d non e' giacobeo", anno);
			break;
		}
		anno1-=6;
		printf("\nL'anno %d e' giacobeo", anno1);
		if(anno>anno1)
		{
			printf("\nL'anno %d non e' giacobeo", anno);
			break;
		}
		printf("\n");
	}
}
void ilNumInGiornoDellaSettimana(int giornoDellaSettimana)
{
	switch(giornoDellaSettimana)
 	{
 	  case 1:
 	  	printf("/lunedi'/");
  	  break;
  	  case 2:
  	  	printf("/martedi'/");
  	  break;
  	  case 3:
  	  	printf("/mercoledi'/");
  	  break;
  	  case 4:
  	  	printf("/giovedi'/");
  	  break;
  	  case 5:
  	  	printf("/venerdi'/");
  	  break;
  	  case 6:
  	  	printf("/sabato/");
  	  break;
  	  case 7:
  	  	printf("/domenica/");
  	  break;
	}
}
void ilNumInMese(int giornoMese)
{
	switch(giornoMese)
 	{
 	  case 1:
 	  	printf("Gennaio/");
  	  break;
  	  case 2:
  	  	printf("Febbraio/");
  	  break;
  	  case 3:
  	  	printf("Marzo/");
  	  break;
  	  case 4:
  	  	printf("Aprile/");
  	  break;
  	  case 5:
  	  	printf("Maggio/");
  	  break;
  	  case 6:
  	  	printf("Giugno/");
  	  break;
  	  case 7:
  	  	printf("Luglio/");
  	  break;
  	  case 8:
  	  	printf("Agosto/");
  	  break;
  	  case 9:
  	  	printf("Settembre/");
  	  break;
  	  case 10:
  	  	printf("Ottobre/");
  	  break;
  	  case 11:
  	  	printf("Novembre/");
  	  break;
  	  case 12:
  	  	printf("Dicembre/");
  	  break;
	}
}
void determinaAnnoBisestile()
{
	int annoChePuoEssereBisestile;
	printf("inserisci anno \n\t");
 	scanf("%d", &annoChePuoEssereBisestile);
 	printf("Digita zero se vuoi uscire \n\t");
 	do
	{
		printf("\ninserisci anno \n\t");
 		scanf("%d", &annoChePuoEssereBisestile);
		if(!(annoChePuoEssereBisestile%4) && annoChePuoEssereBisestile%100 || !(annoChePuoEssereBisestile%400))
 		printf("anno bisestile\n");
 		else
 		printf("anno non bisestile\n");
	}while(annoChePuoEssereBisestile!=0);
}
