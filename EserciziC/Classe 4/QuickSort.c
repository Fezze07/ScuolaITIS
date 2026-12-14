/*
Quick Sort
CISERA FEDERICO 4DIT
*/

#include <stdio.h>
#include <stdlib.h>

void QuickSort(int vet[],int sx,int dx);
int Partizione(int vet[],int sx,int dx);
void Scambia(int vet[],int i,int j);
void Riempivet(int vet[],int n);

int main()
{
    int n;
    printf("Inserisci la dimensione del vettore: ");
    scanf("%d",&n);
    int vet[n];
    Riempivet(vet,n);
    printf("\n");
    printf("Vettore prima del QuickSort:\n");
    for(int i=0;i<n;i++) 
    {
        printf("%d ",vet[i]);
    }
    printf("\n");
    QuickSort(vet,0,n-1);
    printf("Vettore dopo il QuickSort:\n");
    for(int i=0;i<n;i++) 
    {
        printf("%d ",vet[i]);
    }
    printf("\n");
    return 0;
}

void Riempivet(int vet[],int n)
{
    for(int i=0;i<n;i++) 
    {
        printf("Inserisci l'elemento %d: ",i+1);
        scanf("%d",&vet[i]);
    }
}

void QuickSort(int vet[],int sx,int dx)
{
    if(sx<dx) 
    {
        int i_pivot=Partizione(vet,sx,dx);
        QuickSort(vet,sx,i_pivot-1);
        QuickSort(vet,i_pivot+1,dx);
    }
}

int Partizione(int vet[],int sx,int dx)
{
    int pivot=vet[sx];
    int i=sx;
    int i_pivot;
    for(int j=sx+1;j<=dx;j++) 
    {
        if(vet[j]<=pivot) 
        {
            i++;
            Scambia(vet,i,j);
        }
    }
    i_pivot=i;
    Scambia(vet,sx,i_pivot);
    return i_pivot;
}

void Scambia(int vet[],int i,int j)
{
    int t=vet[i];
    vet[i]=vet[j];
    vet[j]=t;
}