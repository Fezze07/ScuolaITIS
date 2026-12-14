;Cisera Federico 3DIT 29/02/2024
;esercizio 3 verifica 
; struttura base del programma

name base "cisera_3"

data segment
ends

stack segment
ends

extra segment
ends

code segment
start:  
    ; INIZIO DELLE MIE ISTRUZIONI  
       mov ax,0
       mov bx,0
       mov cx,0
       mov dx,0  ;inizializzo i registri
       
       mov cx,-3
       mov dx,-4  ;do due valori 
       
       add cx,0
       js verificasecondo
       add dx,0              ;verifico se sono negativi o no
       js mezzomezzo
       jmp fullpositivo
       
       verificasecondo:
        add dx,0             
        js fullnegativo
        jmp mezzomezzo
       
       fullnegativo:
        mov bx,1
        jmp sommaneg 
    
       fullpositivo:
        mov bx,2         ;do un valore in base ai segni
        jmp somma
        
       mezzomezzo:
        mov bx,3  
        jmp somma
        
       somma:
        add cx,1
        sub dx,1      ;faccio la somma a passi di uno per i positivi
        jz prefine
        jc errore
        jmp somma
       
       sommaneg:
        sub cx,-1
        sub dx,-1          ;faccio la somma a passi di uno per i negativi  (IN QUESTO CASO MENO UNO)
        jz prefine
        jc errore
        jmp sommaneg
          
       errore:
        mov bx,0FFFFh
   
       prefine:        ;eseguo questo passaggio non necessario per essere piu sicuro nei calcoli 
        mov ax,cx      ;e cambiare il registro solo alla fine (avrei potuto lavorare diretttamente con ax)
        

    ; FINE DELLE MIE ISTRUZIONE
   
    ; terminazione del programma
    fine:
    mov ah, 4Ch
    int 21h


end start
ends