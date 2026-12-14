/*
Cisera Federico 4dit
Scrivi un programma in C che prenda parametri numerici da riga di comando:Se viene passato 1 parametro:
Il processo padre calcola il fattoriale del numero e lo stampa.
Se vengono passati 2 parametri:
Il primo processo figlio calcola il coefficiente binomiale ("n su k") con i due parametri n e k e lo stampa. Formula:
C(n,k)=n!/(nbk)!k!
Se vengono passati 3 parametri:
Il secondo processo figlio calcola la somma delle combinazioni per ogni coppia (n, k) tale che n e k sono i parametri ricevuti.
Se vengono passati piC9 di 3 parametri:
Il terzo processo figlio calcola e stampa la somma dei fattoriali di tutti i parametri ricevuti.
Distinguere i processi che stanno operando con getpid e getppid
*/

#include <stdio.h>
#include <stdlib.h>
#include <string.h>
#include <unistd.h>
#include <sys/wait.h>

int fattoriale(int); 

int main(int argc, char* argv[])
{
	if(argc<2)
	{
		printf("Errore nell'inserimento dei parametri\n");
	}
	else
	{
		for(int i=0; i<3; i++)
		{
			int pid=fork();
			//figli
			if(pid<0)
		    {
			    printf("Errore nell'allocazione del pid\n");
			    exit(1);
		    }
			if(argc==2)
			{
			    printf("Sono il padre, il mio pid è %d, il mio padre é %d\n", getpid(), getppid());
				int n=atoi(argv[1]);
				printf("Il fattoriale del numero %d è : ", n);
				n=fattoriale(n);
				printf("%d \n", n);
				exit(0);
			}
			if(argc==3)
			{
				printf("Sono il figlio %d, il mio pid è %d, il mio padre é %d\n", i+1, getpid(), getppid());
			    int n1=atoi(argv[1]);
			    int n2=atoi(argv[2]);
			    int c;
			    printf("Il coefficente binomiale del numero %d su %d è : ", n1, n2);
			    
			    printf("%d \n", c);
			    exit(0);
			}
			if(argc==4)
			{
				printf("Sono il figlio %d, il mio pid è %d, il mio padre é %d\n", i+1, getpid(), getppid());
			    int n1=atoi(argv[1]);
			    int n2=atoi(argv[2]);
			    int somma=0;
			    printf("La somma delle combinazioni fra %d e %d è : ", n1, n2);
			    printf("%d \n", somma);
			    exit(0);
			}
			if(argc>3)
			{
				printf("Sono il figlio %d, il mio pid è %d, il mio padre é %d\n", i+1, getpid(), getppid());
				int somma=0;
				for(int i=0; i<argc; i++)
				{
				   somma=somma+fattoriale(argv[i]);
				}
				printf("La somma di tutti i fattoriali dei %d parametri è : ",argc ,somma);
				exit(0);
			}
		}
		return 0;
	}
}

int fattoriale(int n)
{
	if(n==0)
	{
		return 1;
	}
	n=n*fattoriale(n-1);
}