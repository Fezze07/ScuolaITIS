/*
Scrivi un programma che prenda una serie di stringhe come argomenti e individui 
quale sia la parola più lunga. Se ci sono più parole della stessa lunghezza massima, il programma deve indicarle tutte.
Cisera Federico 4DIT
*/

#include <stdio.h>
#include <stdlib.h>
#include <string.h>

int main(int argc, char* argv[])
{
    if(argc<=1)
    {
        printf("Nessuna parola fornita come argomento.\n");
        return 0;
    }
    int max=strlen(argv[1]);
    int conta=0;
    for(int i=2; i<argc; i++)
    {
       if(strlen(argv[i])>max)
       {
          max=strlen(argv[i]);
          conta++;
       } 
    }
    printf("Il massimo di caratteri è %d\n", max);
    if(conta>1)
    {           
        printf("Le parole sono : ");
    }else
    {
        printf("La parola è : ");
    }
        
    for(int i=1; i<argc-1; i++)
    {
       if(strlen(argv[i])==max)
       {
           printf("%s ", argv[i]); 
       } 
    }
    return 0;
}