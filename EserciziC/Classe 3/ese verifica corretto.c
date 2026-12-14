//CISERA FEDERICO 3DIT CORRETTO

/*Scrivi un programma che ordini un vettore di dieci elementi.
Per giungere a questo obiettivo dichiara le seguenti funzioni:
? veciaVet() che permette di inserire i valori ((facoltativo) e
che avverta l’utente quando ha riempito tutto il vettore (si
può fare anche con un system(“PAUSE”);
? seleSortVet() che permette di ordinare i valori vet dal più
piccolo al più grande;
? e infine, seCiSonoDoppioniVet() che consente di visualizzare
con un messaggio se ci sono o meno numeri duplicati.*/

#include <stdio.h>
#include <stdlib.h>

void veciaVet(int, int*);			//permette di inserire i valori
void selesortVet(int, int*); 			//permette di ordinare i valori vet dal più piccolo al più grande
void seCiSonoDoppioniVet(int, int*);    //visualizzare con un messaggio se ci sono o meno numeri duplicati
void stampavet(int, int*);				//permette di stampare il vettore
void scambio(int*, int, int);  				//permette di scambiare la posizione di due celle nel vettore

int main()
{
	int n=10, vet[10];
	veciaVet(n, vet );
	selesortVet(n, vet);
	printf("Il vettore ordinato e' ");
	stampavet(n, vet);
	seCiSonoDoppioniVet(n, vet);
}

void veciaVet(int a, int vet[])
{
	int i;
	printf("Inserisci dieci valori per il vettore \n");			
	for(i=0; i<a; i++)												//facciamo inserire i valori
	{
		printf("Numero: ");
		scanf("%d",&vet[i]);
		if(i==a-1)
		{
			printf("Hai inserito tutti i numeri \n");
		}
	}	
}

void selesortVet(int a, int vet[])
{
	int i, j;
	for(i=0; i<a-1; i++)
	{
		int posmin = i;
		for(j=i+1; j<a; j++){
			if(vet[j]<vet[posmin]){
				posmin = j;
			}
		}
		if(i != posmin){
			scambio(vet,i,posmin);
		}
	}
}

void scambio(int* a, int i, int j)
{
    int t;
	t=a[i];
	a[i]=a[j];
    a[j]=t;
}

void stampavet(int a, int vet[])
{
	int i;
	for (i=0; i<a; i++)							//stampiamo il vettore
	{
		printf("%d ", vet[i]);
	}
	printf("\n");
}

void seCiSonoDoppioniVet(int a, int vet[])
{
	int i, contadoppioni=0;
	for(i=0; i<a-1; i++)
	{
	    if(vet[i]==vet[i+1])
		{
			contadoppioni++;
		}										//verifichiamo se ci sono dei doppioni
	
	}
	printf("Nel vettore ci sono %d doppioni \n", contadoppioni);
}
