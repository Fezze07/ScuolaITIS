// parte 3.
// dichiaro una funzione che sposti gli zeri 
// per avere un vettore senza elementi ripetuti

#include <stdio.h>

void printVett(int *, int);
void vettoreSenzaRipetizioni(int *, int);
int vettoreSenzaZeri(int *, int);

int main ()
{
	int serie[] = {15, 3, 5, 3, 11, 5, 15, 5, 15, 11};
	printVett(serie, 10);
	printf("\n\n");
	vettoreSenzaRipetizioni(serie, 10);
	vettoreSenzaZeri(serie, 10);
	printf("\n\n");
	printVett(serie, 10);
	return 0;
}
void vettoreSenzaRipetizioni(int *cencio, int n)
{
	int i, j;
	for( i=0; i<n ; i++)    // questo for mi serve a fare un confronto tra il primo elemento 
	{					// con tutti quelli successivi gestiti del for interno
		for( j=0; j<n ; j++)	// man mano che passo alle celle successive col primo for
			{						// il numero di confronti diminuisce
			if(cencio[i]==cencio[j]) cencio[j]=0;
			printVett(cencio, 10);
		}
		printf("confronto la cella numero: %d con le altre a partire dall'ultima\n", i);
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


int vettoreSenzaZeri(int *cencio, int n)
{
	int i, j, c=0;
	for(j=0; j<n-2; j++)		// commenta questa funzione
	{
		for(i=0; i<n-2; i++)	// commenta questa funzione
		{
			if(cencio[i+1]==0) 	// commenta questa funzione
			{
				cencio[i+1]=cencio[i+2]; 	// commenta questa funzione
				cencio[i+2]=0;				// commenta questa funzione
			}
		}
		printVett(cencio,10);
	}
	for(i=0; i<n; i++)
	{
		if(cencio[i]!=0)			// Non ho usato la funzione stampa	
		{							// avrei potuto farlo all'interno dell' if.
			printf("\ni valori sono %d ", cencio[i]);
			c++;	
		}
	}
	return n-c;
}

