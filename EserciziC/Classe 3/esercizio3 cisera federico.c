/*
Cisera Federico 4DIT 24/10/2024
Scrivi una funzione per ordinare in senso decrescente più vettori interi. Calcolare la media e la differenza
numerica tra essa ed il valore della cella centrale. Infine stabilire se ci sono valori ripetuti, quali e quanti.
*/

#include <stdio.h>

void bubblesort(int*, int);
void completavet(int*, int);
void stampavet(int*, int);

int main()
{
	int somma, n, a=1;
	do
	{
    	printf("Inserisci la lunghezza del vettore\n");
    	scanf("%d", &n);
    	int vet[n];
    	completavet(vet, n);
    	printf("il vettore NON ordinato di %d elementi è \n", n);       //stampa il vettore non ordinato
    	stampavet(vet, n);
    	bubblesort(vet, n);
    	printf("il vettore ordinato di %d elementi è \n", n);           //stampa il vettore ordinato
    	stampavet(vet, n);
    	printf("Vuoi ripetere l'esercizio? premi 1 ");
    	scanf("%d", &a);
	}while(a==1);                   //aggiunta la possibilita di ripetere l'esercizio
	return 0;
}

void bubblesort(int vet[], int n)                //ho usato come algoritmo di ordinamento il bubblesort
{
    int t;
    for(int x=0; x<n-1; x++)
    {
        for(int y=0; y<n-1; y++)
        {
            if(vet[y]<vet[y+1])
            {
                t=vet[y];                       //questi sono i passaggi per riordinare il vettore
                vet[y]=vet[y+1];
                vet[y+1]=t;
            }
        }
    }
}

void completavet(int vet[], int n)
{
    printf("Completa il vettore\n");            //mi serve per completare il vettore
    for(int i=0; i<n; i++)
    {
        scanf("%d", &vet[i]);
    }
}

void stampavet(int vet[], int n)                //mi serve per stampare il vettore
{
    for(int i=0; i<n; i++)
    {
        printf("%d ", vet[i]);
    }
    printf("\n");
}