/*
Cisera Federico 4DIT
leggi una sequenza di 30 numeri di valore compreso tra 1 e 100 tutti diversi tra loro.
si vuole partizionare il vettore in base ad un numero inserito (pivot),
cio� scelto opportunamente un numero nel vettore si devono
disporre i rimanenti in modo che alla sua sinistra risultino presenti
solo numeri a lui inferiori ed alla sua destra quelli a lui superiore.
naturalmente non si deve fare l'ordine del vettore.
*/

#include <stdio.h>
#include <time.h>
#include <stdlib.h>

void riempicasuale(int*, int);
void stampavet(int*,int);
int pivot(int*, int);
void partizione(int*, int, int);

int main()
{
    int n=30, a=1;
    do
    {
        int vet[n];
        int pivot1;
        riempicasuale(vet,n);
        printf("Il vettore casuale e' \n");
        stampavet(vet,n);
        pivot1=pivot(vet,n);
        partizione(vet,n,pivot1);
        printf("Il vettore riordinato e' \n");
        stampavet(vet,n);
        printf("Vuoi ripetere l'esercizio? premi 1 ");
        scanf("%d", &a);
    } while(a==1);
    return 0;
}

void riempicasuale(int vet[], int n)
{
    int i;
    srand(time(NULL));
    for(i=0; i<n; i++)
    {
        vet[i]=(rand()%100)+1;
    }
}

void stampavet(int vet[], int n)
{
    int i;
    for(i=0; i<n; i++)
    {
        printf("%d ", vet[i]);
    }
    printf("\n");
}

int pivot(int vet[], int n)
{
    int i,y=0;
    int pivot, contauguali=0;
    int posizionepivot[n];
    printf("Inserisci il numero che funzionera da centro \n");
    scanf("%d", &pivot);
    for(i=0; i<n; i++)
    {
        if(pivot==vet[i])
        {
            contauguali++;
            posizionepivot[y]=i;
            y++;
        }
    }
    if(contauguali>1)
    {
        printf("il programma ha riscontrato %d numeri uguali, specifica quale\n", contauguali);
        printf("Puoi scegliere fra:\n");
        for(i=0; i<n; i++)
        {
            if(vet[i]==pivot)
            {
                printf("il numero %d alla posizione %d \n", vet[i], i);
            }
        }
        int ris;
        scanf("%d", &ris);
        posizionepivot[0]=ris;
    }
    return posizionepivot[0];
}

void partizione(int vet[], int n, int pivot)
{
    int i,c=0, y=0;
    if(pivot==0)
    {
        printf("Hai scelto come pivot il primo numero, il programma non ha riordinato \n");
    }
    else
    {
        if(pivot==n)
        {
            printf("Hai scelto come pivot l'ultimo numero, il programma non ha riordinato \n");
        }
        else
        {
            int numsinistra[n];
            int numdestra[n];
            int contamag=0, contamin=0;
            for(i=0; i<n; i++)
            {
                if(pivot!=i)
                {
                    if(vet[i]<vet[pivot])
                    {
                        numsinistra[c]=vet[i];
                        c++;
                        contamin++;
                    }
                    if(vet[i]>vet[pivot])
                    {

                        numdestra[y]=vet[i];
                        y++;
                        contamag++;
                    }
                }
            }
            y=0;
            for(i=0; i<contamin; i++)
            {
                vet[y]=numsinistra[i];
                y++;
            }
            vet[y]=vet[pivot];
            y++;
            for(i=0; i<contamag; i++)
            {
                vet[y]=numdestra[i];
                y++;
            }
        }
    }
}
    