;Cisera Federico 3DIT 29/02/2024
;esercizio 4 verifica 
; struttura base del programma

name base "cisera_4"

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
       
       mov cx,3
       mov dx,-2  ;do due valori con segno 
       
       mov bx,cx ;mi serve come variabile per tenere il numero
                 ;DEVE AVERE IL VALORE DI CX
       add cx,0
       jz uguale0
       js verificasecondo    ;verifico i numeri
       jc errore
       add dx,0
       jz uguale0
       js scambiosegnodx
       jc errore
       jmp moltiplicazione
       
       verificasecondo:
        add dx,0                                   
        js scambiosegno2 
        jmp scambiosegnocx:
       
       uguale0:
        mov ax,0       ;necessario se un numero e uguale a 0
        jmp fine
       
       scambiosegnocx:
        mov ax,cx
        sub cx,cx
        sub cx,ax 
        jmp moltiplicazioneconscambio
       
       scambiosegnodx:
        mov ax,dx
        sub dx,dx               ;scambio segno ai numeri
        sub dx,ax 
        jmp moltiplicazioneconscambio  
       
       scambiosegno2:
        mov ax,cx
        sub cx,cx
        sub cx,ax
        mov ax,dx
        sub dx,dx               ;scambio segno ad entrambi
        sub dx,ax 
        jmp moltiplicazione
        
       moltiplicazione:
        add cx,bx
        sub dx,1                ;usata sia per entrambi positivi,sia per entrambi negativi
        jz prefine
        jmp moltiplicazione 
        
       moltiplicazioneconscambio:
        add cx,bx               ;eseguo la moltiplicazione con numeri positivi, poi cambiando il segno 
        sub dx,1                ;a operazione eseguita
        jz scambiosegno
        jmp moltiplicazioneconscambio
         
       scambiosegno:
        mov ax,cx
        sub cx,cx       ;scambio il risultato di moltiplicazioneconscambio
        sub cx,ax
        jmp prefine 
             
       errore:
        mov bx,0FFFFh
        jmp fine  
       
       prefine:
        mov ax,cx   ;anche qui mi serve per lo stesso motivo di 
        jmp fine    ;praticita e lavorare con registri che gia usavo senza cambiare
        
    ; FINE DELLE MIE ISTRUZIONE
   
    ; terminazione del programma
    fine:
    mov ah, 4Ch
    int 21h


end start
ends