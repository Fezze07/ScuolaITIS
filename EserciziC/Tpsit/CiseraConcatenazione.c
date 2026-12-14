/*Scrivi un programma che concatena tutti gli argomenti in un'unica stringa e la stampa, aggiungi uno spazio tra ogni argomento, tranne che nell' ultimo argomento.
 Usa come destinazione un array definito precedentemente di una dimensione abbastanza grande (1000 celle).
Es: INPUT scuola tpsit voto insufficiente OUTPUT scuola tpsit voto insufficiente
(la stampa C( fatta usando la sola variabile in cui sono presenti gli argomenti concatenati spaziati tra loro).
CISERA FEDERICO 4DIT
*/

#include <stdio.h>
#include <stdlib.h>
#include <string.h>

int main(int argc, char* argv[])
{
	char concatenazione[1000]="";
	for(int i=1; i<argc-1; i++)
	{
		strcat(concatenazione, argv[i]);
		if(i!=argc-1)
		{
			strcat(concatenazione, " ");
		}
	}
	printf("%s",concatenazione);
	return 0;
}
