// Parte 4 
// In questo esercizio il vettore non e' assegnato 
// con dei valori diversi da zero,
// ma caricato con valori assegnati dall'utente.
// Completare questo esercizio senza usare il codice 
// degli esercizi precedenti.
#include <stdio.h>
//#include <stdlib.h>
//#include <stdlib.h>
void printVett(......);
void vettoreSenzaRipetizioni(......);
void vettoreSenzaZeri(.......);
void uploadVett(......);
int main ()
{
	int serie[...], c;
	printVett(.......);
	printf("\n\n");
	
	vettoreSenzaRipetizioni(.....);
	c=vettoreSenzaZeri(......);
	printf("\n\n");
	printVett(...... 10-c);
	return 0;
}
void vettoreSenzaRipetizioni(int *cencio, int n)
{
	int i, j;
	for( .. ; .. ; ..)    // questo for mi serve a fare un confronto tra il primo elemento 
	{					// con tutti quelli successivi gestiti del for interno
		for( .. ; .. ; .. )	// man mano che passo alle celle successive col primo for
			{						// il numero di confronti diminuisce
			if(..............) ......;
			.......(cencio, ....);
		}
		printf("confronto la cella numero: %d con le altre a partire dall'ultima\n", i);
		printf("\n");
		.......(......, 10);
	}
	printf("\n\n");
	printVett(cencio, 10);
}

void printVett(int* cencio, int n)
{
	for(int i=0;i<n;i++)
	{
		printf("%d  ", cencio[i]);
	}
	printf("\n");
}

void vettoreSenzaZeri(int *cencio, int n)
{
	int i, j, c=0;
	for(..................)
	{
		for(..................)
		{
			if(............) 
			{
				......=cencio[....];
				cencio[....]=...;
			}
		}
		printVett(cencio,10);
	}
	
	for(i=0; i<n; i++)
	{
		if(....[i]!=0) 		// commenta questa istruzione
		{
			printf("\ni valori sono %d ", ....);
			...c++;	
		}
	}
	return n-c;
}

... uploadVet(...)
{
	for(.....)
	{
		.....;
		.....;
	}
}
