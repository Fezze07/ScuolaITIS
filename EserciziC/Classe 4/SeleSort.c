/*
Sele Sort
CISERA FEDERICO 4DIT
*/
#include <stdio.h>
#include <stdlib.h>

void Riempivet(int vet[], int n);
void SeleSort(int vet[], int n);

int main()
{
    int n,i;
    printf("Inserisci la dimensione del vettore ");
    scanf("%d", &n);
    int vet[n];
    Riempivet(vet, n);
    SeleSort(vet, n);
    printf("Vettore ordinato: ");
    for (i=0; i<n; i++) 
    {
        printf("%d ", vet[i]);
    }
    return 0;
}

void SeleSort(int vet[], int n) 
{
    int i,y,t,i_min;
    for(i=0; i<n; i++)
    {
        i_min=i;
        for(y=i+1; y<n; y++)
        {
            if(vet[y]<vet[i_min])
            {
                i_min=y;
            }
        }
        t=vet[i_min];
        vet[i_min]=vet[i];
        vet[i]=t;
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
