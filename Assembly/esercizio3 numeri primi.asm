;Cisera Federico
;esercizio3
; contare in variabil1 CONTAPRIMI e CONTANONP, il numero di numeri primi o non primi di vettore di valori senza segno (elementi di un e due B)

name "ordina e unisci due vettori.asm"
data segment                                            
;area in cui dichiarare le variabili globali                  

v1 dw 7,5,1,13,28,12,4,3,17,9   

CONTAPRIMI dw 0
CONTANONP dw 0  
dim equ 20 

ends                                           
stack segment
ends
extra segment
ends 
code segment
start:
    mov ax,data
    mov ds,ax

    ;ISTRUZIONI DEL PROGRAMMA
        ;verifiche  
       
       mov ax,2
       mov bx,0
       mov cx,0
       mov dx,0
       mov si,0  
       
      
       ciclo:
        cmp si,dim
        jae fine
        mov bx,v1[si]
        mov cx,bx
        
       controllo:
        sub bx,2
        js primo                    ;evito di controllare numeri quali 1 o 2
        jz nonprimo 
        add bx,2
        jmp calcoloprimo 
       
       calcoloprimo:
        sub bx,ax
        jz nonprimo
        js primo
        cmp bx,2
        jae calcoloprimo
        jmp reset
       
       reset:
        
        add ax,1
        mov bx,cx
        cmp ax,bx
        je primo
        
        jmp calcoloprimo
        
       primo:
        add CONTAPRIMI,1
        add si,2
        mov ax,2
        jmp ciclo
       
       nonprimo:
        add CONTANONP,1
        add si,2
        mov ax,2
        jmp ciclo
        
                      
    ;FINE DEL PROGRAMMA
    ;terminazione del programma
    fine:
        mov ah, 4ch
        int 21h
end start
ends        