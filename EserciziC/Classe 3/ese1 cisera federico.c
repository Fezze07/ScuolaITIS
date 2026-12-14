#include <stdio.h>

void printVet(int*); 	// Questa funzione la posso usare come trace table
					     // La trace mi serve per verificare l'andamento delle var.
					     // E se entro o meno all'interno di una iterazione
					     // e quindi, se ho settato in maniera corretta la condizione
					     // di una iterazione o di una selezione
int main ()
{
	int serie[] = {15, 3, 5, 3, 11, 5, 15, 5, 15, 11};
     printVet(serie);
	printf("\n\n");
	return 0;
}


void printVet(int* serie)
{
	int i, n=10;
     for(i=0;i<n;i++)
	{
		printf("%d",serie[i]);
	}
	printf("\n");
}
