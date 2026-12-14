/*
Bubble Sort Con Sentinella
CISERA FEDERICO 4DIT
*/
#include <stdio.h>
#include <stdlib.h>
#include <stdbool.h> 

void Riempivet(int vet[], int n);
void BubbleSortSentinella(int vet[], int n);

int main()
{
    int n,i;
    printf("Inserisci la dimensione del vettore ");
    scanf("%d", &n);
    int vet[n];
    Riempivet(vet, n);
    BubbleSortSentinella(vet, n);
    printf("Vettore ordinato: ");
    for (i=0; i<n; i++) 
    {
        printf("%d ", vet[i]);
    }
    return 0;
}

void BubbleSortSentinella(int vet[], int n) 
{
    int i, y, t;
    bool verifica=true; 
    while(verifica) 
    {
        verifica=false;
        for(i=0; i<n-1; i++) 
        {
            if(vet[i]>vet[i+1]) 
            {
                t=vet[i];
                vet[i]=vet[i+1];
                vet[i+1]=t;
                verifica=true; 
            }
        }
        n--; 
    }
}

void Riempivet(int vet[], int n)
{
    int i;
    for(i=0; i<n; i++)
    {
        printf("Inserisci un numero ");
        scanf("%d", &vet[i]);
    }
}
 