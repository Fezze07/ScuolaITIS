;Cisera Federico
;esercizio4
;trovare un valore salvato in una variabile all'interno di un vettore con numeri consegno e ripetere con numeri senza segno , con dimensioni 1 B e 2B

name "divisori.asm"
data segment                                            
;area in cui dichiarare le variabili globali                  

v1 dw 16 DUP(0)   

var dw 16 
dim equ 32 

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
       
       mov bx,var
       mov dx,var
       
       ciclo:
        sub bx,ax
        js reset
        jz divisore
        cmp ax,dx
        jna ciclo
        jmp fine
       
      reset:
        mov bx,var
        add ax,1
        cmp ax,var
        ja fine
        jmp ciclo
         
      divisore:
        mov v1[si],ax
        add si,2
        jmp reset  
                      
    ;FINE DEL PROGRAMMA
    ;terminazione del programma
    fine:
        mov ah, 4ch
        int 21h
end start
ends        