#include <ctype.h>
#include <stdio.h>
#include <string.h>

void convertiMinuscolo(char *stringa) {
     int i;
    for (i = 0; stringa[i]; i++) {
        stringa[i] = tolower(stringa[i]);
    }
}

int main() {
    char a[10], b[10], c[10], d[10], e[10], f[10], g[30];
    int contavere = 0, contafalse = 0;

    printf("Ciao GiuliaGiulietta, sei pronta a iniziare questa serie di domande?? (Scrivi si amore)\n");
    scanf("%s", a);
    convertiMinuscolo(a);

    if (strcmp(a, "si") == 0) {
        printf("Beh normale, senno non saresti qua :)\n");
    } else {
        printf("Guarda te se dovevo fidanzarmi con una cosi AHAHAHAHAHAH\n");
        printf("Ora cogliona lo fai lo stesso :)\n");
    }

    printf("Prima domanda: Con chi eri quando ci siamo visti per la primissima volta in assoluto? \n");
    scanf("%s", b);
    convertiMinuscolo(b);

    if (strcmp(b, "alex") == 0) {
        contavere++;
        printf("Bravissima, o forse no, visto che eri con un alt... lasciamo stare senno inizio a bestemmiare \n");
    } else {
        contafalse++;
        printf("Bravissima ti sei gia dimenticata di lui!!! (risposta sbagliata comunque AHHAHA)\n");
    }

    printf("Seconda domanda, completa la frase: Piacere, sono Linda, la mamma di .....\n");
    scanf("%s", c);
    convertiMinuscolo(c);

    if (strcmp(c, "federico") == 0) {
        contavere++;
        printf("D'altronde come poter dimenticare le famosissime parole della signora Linda \n");
    } else {
        contafalse++;
        printf("Ma ce la fai?? Per me puoi anche non parlarmi piu\n");
    }

    printf("Terza domanda, molto difficile, chi e' il supereroe preferito di Francio? \n");
    scanf("%s", d);
    convertiMinuscolo(d);

    if (strcmp(d, "spiderman") == 0) {
        contavere++;
        printf("E pure il mio, infatti voglio quel pigiama tipo subito!!! \n");
    } else {
        contafalse++;
        printf("Hai un'altro tentativo dai (è rosso vecchia)\n");
        scanf("%s", d);
        convertiMinuscolo(d);
        if (strcmp(d, "spiderman") == 0) {
            contavere++;
            printf("E pure il mio, infatti voglio quel pigiama tipo subito!!! \n");
        } else {
            contafalse++;
            printf("Non ce la fai proprio eh...\n");
        }
    }

    printf("Quarta domanda, qual'e il mio cantante preferito (nome e cognome senza spazio, senno non mi viene AHAHHAHAHA) \n");
    scanf("%s", e);
    convertiMinuscolo(e);

    if (strcmp(e, "brunomars") == 0) {
        contavere++;
        printf("Wow, sei veramente molto attenta a quello che dico, sei una ragazza ottima \n");
    } else {
        contafalse++;
        printf("Magari non te l'avevo detto tante volte, ma pensavo lo sapessi soccola\n");
    }

    printf("Quinta domanda, dove abbiamo fatto la nostra prima foto assieme \n");
    scanf("%s", f);
    convertiMinuscolo(f);

    if (strcmp(f, "sagra") == 0) {
        contavere++;
        printf("Ma come hai fatto a ricordarti alla foto delle scarpe della sagra, tu sei assurda \n");
    } else {
        contafalse++;
        printf("In effetti era una domanda trabocchetto, la foto era quella delle scarpe alla sagra\n");
    }

    printf("Ultimissima domanda, quindi preparati\n");
    printf("Qual e' la capitale del Madagascar? \n");
    scanf("%s", g);
    convertiMinuscolo(g);

    if (strcmp(g, "antananarivo") == 0) {
        contavere++;
        printf("No, non puo essere, hai cercato o hai sbirciato furba! \n");
    } else {
        printf("AHAHAHHAHAHAHAH impossibile vero? La risposta era Antananarivo\n");
        printf("Domanda di scorta: come si chiama il tuo parente che è il mio preferito?\n");
        scanf("%s", g);
        convertiMinuscolo(g);

        if (strcmp(g, "vincenzo") == 0) {
            contavere++;
            printf("L'amore mioooooooooo \n");
        } else {
            contafalse++;
            printf("Ma come, mi sbagli su Vincenzo, male male\n");

        }
    }

    printf("Siamo giunti alla fine del quiz, le tue risposte corrette sono state %d, mentre quelle sbagliate %d\n", contavere, contafalse);
    printf("Vuoi scoprire cosa in relazione alle tue risposte? ");
    scanf("%s", a);
    convertiMinuscolo(a);

    if (strcmp(a, "si") == 0) {
        if (contavere == 0) {
            printf("Sei una frana completa, non mi conosci per nulla, perchè mi stai parlando?");
        }

        if (contavere == 1) {
            printf("Scometto che l'unica giusta è quella della capitale del Madagascar vero?");
        }

        if (contavere == 2) {
            printf("Sei sicura che ci conosciamo da un anno?");
        }

        if (contavere == 3) {
            printf("Ti sei persa qualcosa di me, meglio che ti faccia ripassare nel modo che conosciamo meglio noi due");
        }

        if (contavere == 4 || contavere == 5) {
            printf("Sicuramente mi sarai caduta su delle cazzate no? Ricordati che riprovarci per la seconda volta porta sempre frutti");
        }

        if(contavere==6)
        {
            printf("Sei la ragazza perfetta, tutti ti vorrebbero, ma solo io posso averti");
        }
        
    }
    else 
    {
        printf("Sei inutile\n");
    }
    return 0;
}

