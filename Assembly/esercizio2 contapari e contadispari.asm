;Cisera Federico
;esercizio2
;contare in variabil1 CONTAPARI e CONTADISPARI, il numero di numeri pari o dispari di vettore di valori senza segno (elementi di un e due B) 

name "contapari e contadispari.asm"
data segment                                            
;area in cui dichiarare le variabili globali                  

v1 dw 7,5,1,3,8,3,9,4,5,4                 
                 
CONTAPARI dw 0 
CONTADISPARI dw 0 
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
       
       mov ax,0
       mov bx,0
       mov cx,0
       mov dx,0
       mov si,0  
       
       ciclo:
        cmp si,dim
        ja fine
        mov bx,v1[si]
        jmp calcoloresto
       
       calcoloresto:
        sub bx,2
        js dispari
        jz pari 
        jmp calcoloresto
       
       dispari:
        add CONTADISPARI,1
        add si,2
        jmp ciclo
       
       pari:
        add CONTAPARI,1
        add si,2
        jmp ciclo 
                      
    ;FINE DEL PROGRAMMA
    ;terminazione del programma
    fine:
        mov ah, 4ch
        int 21h
end start
ends        