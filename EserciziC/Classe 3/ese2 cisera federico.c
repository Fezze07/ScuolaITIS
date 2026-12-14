// PARTE DUE
// Voglio ordinare un vettore dal valore più piccolo
// al più grande 
#include <stdio.h>

void printVett(int* , int);
void ordinaVettore(int* , int);

int main ()
{
	int serie[] = {15, 3, 5, 3, 11, 5, 15, 5, 15, 11};
	printVett(serie, 10);
	printf("\n\n");
	ordinaVettore(serie, 10);
	return 0;
}

void ordinaVettore(int* cencio, int n) // Posso dichiarare var. con gli stessi nomi?
{
	int i, j, t;
	for(i=0; i<n-1; i++)    	// questo for mi porta il valore più grande nella cella 
	{							// più a destra.
		for(j=0; j<n-1; j++)	// 
								// 
		{						// 
			if(cencio[j]>cencio[j+1]) 
			{
				t=cencio[j]; cencio[j]=cencio[j+1]; cencio[j+1]=t;
			}
			printVett(cencio, n);
		}
		printf("confronto la cella numero: %d con le altre\n", i);
		printf("\n");
		printVett(cencio, 10);
	}
	printf("\n\n");
	printVett(cencio, 10);
}

void printVett(int* cencio, int n)
{
	int i;
     for(i=0;i<n;i++)
	{
		printf("%d  ", cencio[i]);
	}
	printf("\n");
}
