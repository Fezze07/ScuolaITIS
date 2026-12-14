/*
Cisera Federico 4DIT 24/10/2024
Scrivi una funzione utilizzando o una struttura iterativa e/o ricorsiva per calcolare 
la somma degli elementi pari di un array.
*/

#include <stdio.h>

int sommapari(int*, int);
void completavet(int*, int);

int main()
{
	int somma, n, a=1;
	do
	{
    	printf("Inserisci la lunghezza del vettore\n");
    	scanf("%d", &n);
    	int vet[n];
    	completavet(vet, n);
    	somma=sommapari(vet,n);
    	printf("La somma dei %d elementi dell'array è %d\n", n, somma);
    	printf("Vuoi ripetere l'esercizio? premi 1 ");
    	scanf("%d", &a);
	}while(a==1);                   //aggiunta la possibilita di ripetere l'esercizio
	return 0;
}

void completavet(int vet[], int n)
{
    printf("Completa il vettore\n");
    for(int i=0; i<n; i++)
    {
        scanf("%d", &vet[i]);
    }
}

int sommapari(int vet[], int n)
{
    int somma=0;
	for(int i=0; i<n; i++)
	{
	    if(vet[i]%2==0)
	    {
	        somma=somma+vet[i];
	    }
	}
	return somma;
}