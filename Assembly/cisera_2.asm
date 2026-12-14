;Cisera Federico 3DIT 29/02/2024
;esercizio 2 verifica 
; struttura base del programma

name base "cisera_2"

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
       
       mov bx,14
       
       add bx,0
       jz errore
       sub bx,1
       jz errore      ;controllo se sia 0 o 1
       add bx,1
       
       add ax,2 ;mi serve per incrementare ogni volta il numero divisiore
       
       verifica:
        sub bx,1
        jz numeroprimo  ;capisco se il numero e uno 
        add bx,1 
        jmp calcolo
        
       calcolo:
        sub bx,ax
        jz numerononprimo
        jmp verifica
         
       
       numeroprimo:
        mov ax,1
        jmp fine
        
       numerononprimo:
        mov ax,0
        jmp fine
        
       errore:
        mov cx,0FFFFh
   
     

    ; FINE DELLE MIE ISTRUZIONE
   
    ; terminazione del programma
    fine:
    mov ah, 4Ch
    int 21h


end start
ends