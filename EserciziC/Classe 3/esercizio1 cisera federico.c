/*
Cisera Federico 4DIT 24/10/2024
Scrivi una funzione che calcoli il MCD tra due numeri con la ricorsione.
*/

#include <stdio.h>

int mcd(int, int);

int main()
{
	int n1, n2, a=1;
	do
	{
    	printf("Inserisci due numeri, di cui poi il programma troverC  l'mcd\n");
    	printf("Il primo numero deve essere il maggiore!\n");
    	scanf("%d", &n1);
    	scanf("%d", &n2);
    	if(n1<n2)
    	{
    		int t=n1;                        //controllo del maggiore sia su n1
    		n1=n2;
    		n2=t;
    	}
    	printf("L'MCD tra il numero %d e il numero %d e' %d\n", n1, n2, mcd(n1,n2));
    	printf("Vuoi ripetere l'esercizio? premi 1 ");
    	scanf("%d", &a);
	}while(a==1);                   //aggiunta la possibilita di ripetere l'esercizio
	return 0;
}

int mcd(int n1, int n2)
{
	int resto;
	resto=n1%n2;                    //calcolo il resto con n1 modulo n2
	if(resto==0)
	{
		return n2;
	} else {
		n1=n2;                      //in caso scambio le variabili spostando il resto in n2
		n2=resto;
		return mcd(n1,n2);          //uso la ricorsione
	}
}