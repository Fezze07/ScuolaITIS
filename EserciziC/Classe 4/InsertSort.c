/*
Insert Sort
CISERA FEDERICO 4DIT
*/
#include <stdio.h>
#include <stdlib.h>

void insertsort(int vet[], int n);
void sposta(int vet[], int n, int dove);

int main()
{
    int n, i;
    printf("Inserisci la dimensione del vettore ");
    scanf("%d", &n);
    int vet[n];
    for(i=0; i<n; i++)
    {
       vet[i]=0;
    }
    insertsort(vet, n);
    printf("Vettore ordinato: ");
    for (i=0; i<n; i++) 
    {
        printf("%d ", vet[i]);
    }
    printf("\n");
    return 0;
}

void insertsort(int vet[], int n) 
{
    int i, nuovo, dove;
    for(i=0; i<n; i++)
    {
       printf("Inserisci il numero ");
       scanf("%d", &nuovo);
       dove=i;
       while(dove>0 && vet[dove-1]>nuovo)
       {
           dove--;
       }
       sposta(vet, i, dove);
       vet[dove]=nuovo;
    }
}

void sposta(int vet[], int n, int dove)
{
    int i;
    for(i=n; i>dove; i--)
    {
       vet[i]=vet[i-1];
    }
}