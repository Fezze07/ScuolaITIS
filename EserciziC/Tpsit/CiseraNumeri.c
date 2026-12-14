/*Dati come input dei numeri interi, concatenare in una stringa (spaziando tra loro gli argomenti)
gli argomenti pari e in un' altra stringa gli argomenti dispari.
CISERA FEDERICO 4DIT
*/

#include <stdio.h>
#include <stdlib.h>
#include <string.h>

int main(int argc, char* argv[])
{
	char concatenazionepari[argc+argc]="";
	char concatenazionedispari[argc+argc]="";
	for(int i=1; i<argc-1; i++)
	{
	    int num=atoi(argv[i]);
	    if(num%2==0)  
        {
            strcat(concatenazionepari, argv[i]);
            strcat(concatenazionepari, " ");
        }
        else  
        {
            strcat(concatenazionedispari, argv[i]);
            strcat(concatenazionedispari, " ");
        }
	}
	printf("I numeri pari: %s\n", concatenazionepari);
    printf("I numeri dispari: %s\n", concatenazionedispari);
	return 0;
}
