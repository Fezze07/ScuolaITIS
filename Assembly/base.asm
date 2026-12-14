;Cisera Federico
;esercizio1

name "prova.asm"
data segment                                            
;area in cui dichiarare le variabili globali                  

v1 dw 7,5,1,-3,8    
v2 dw 3,-6,9,2,10   
  

dim equ 10 
dim2 equ 20
    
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
       
       
                      
    ;FINE DEL PROGRAMMA
    ;terminazione del programma
    fine:
        mov ah, 4ch
        int 21h
end start
ends        