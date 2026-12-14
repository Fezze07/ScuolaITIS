/*
Scrivi un programma che accetti una stringa come argomento e stampi la stringa sia in maiuscolo che in minuscolo.
Cisera Federico 4DIT
*/

#include <stdio.h>
#include <stdlib.h>
#include <string.h>

#include <ctype.h>

int main(int argc, char* argv[])
{
    if(argc<=1)
    {
        printf("Nessuna parola fornita come argomento.\n");
        return 0;
    }
    printf("Parole in maiuscolo: \n");
    for(int i=1; i<argc; i++)
    {
        for(int j=0; j<strlen(argv[i]); j++)
        {
            printf("%c", toupper(argv[i][j]));
        }
        printf(" ");
        
    }
    printf("\nParole in minuscolo: \n");
    for(int i=1; i<argc; i++)
    {
        for(int j=0; j<strlen(argv[i]); j++)
        {
            printf("%c", tolower(argv[i][j]));
        }
        printf(" ");
    }
    return 0;
}
