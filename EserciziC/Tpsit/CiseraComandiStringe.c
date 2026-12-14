/*Date due stringhe come parametri, stampare quale precede alfabeticamente l' altra tra le due (usa strcmp),
stampare le dimensione delle stringhe (strlen), stampare la concatenazione tra le due (strcat).
ES: INPUT scuola tpsit OUTPUT scuola C( alfabeticamente precedente a tpsit
scuola->6 tpsit->5
scuolatpsit
CISERA FEDERICO 4DIT
*/

#include <stdio.h>
#include <stdlib.h>
#include <string.h>

int main(int argc, char* argv[])
{
	if(argc==3)
	{
		int lenstr1=strlen(argv[1]);
		int lenstr2=strlen(argv[2]);
		char concatenazione[lenstr1+lenstr2+1];
		if(strcmp(argv[1], argv[2])<0)
		{
			printf("%s e' alfabeticamente precedente a %s\n", argv[1], argv[2]);
		}
		else if(strcmp(argv[1], argv[2]) > 0)
		{
			printf("%s e' alfabeticamente precedente a %s\n", argv[2], argv[1]);
		}
		else
		{
			printf("%s e %s sono uguali alfabeticamente\n", argv[1], argv[2]);
		}
		if(lenstr1>lenstr2)
		{
			printf("%s->%d, %s->%d \n", argv[1], lenstr1, argv[2], lenstr2);
			strcpy(concatenazione, argv[1]);
			strcat(concatenazione, argv[2]);
			printf("%s", concatenazione);
		}else
		{
			printf("%s->%d, %s->%d \n", argv[2], lenstr2, argv[1], lenstr1);
			strcpy(concatenazione, argv[2]);
			strcat(concatenazione, argv[1]);
			printf("%s", concatenazione);
		}
	}else
	{
		printf("Hai inserito un numero di parametri erratto\n");
	}
	return 0;
}

