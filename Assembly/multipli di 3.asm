;Cisera Federico
;Scrivere un programma in assembly che preso in input un vettore di 6 numeri con segno, VETTORE  (assegnazione diretta dei valori all’array di elementi di un byte ), 
;permetta di valorizzare il vettore  MULTIPLI3 ottenuto dal primo, riportando gli elementi che sono multipli di 3.

name "base.asm"
data segment 
;area in cui dichiarare le variabili globali
v1 db 2,-4,5,-12,14,6,4
MULTIPLI3 db 6 dup(0)

dim dw 6

   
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
      mov di,0
      
      calcolomultiplo:
      mov bl,v1[si] 
      mov cl,bl
      add si,1
      cmp si,dim
      ja fine
      jmp sottrazione3 
      
      sottrazione3:
      sub bl,3
      jz multiplo
      js calcolomultiplo
      jmp sottrazione3
      
      multiplo:
      mov MULTIPLI3[di],cl
      add si,1
      jmp calcolomultiplo
        
    ;FINE DEL PROGRAMMA
    ;terminazione del programma
    fine:

        mov ah, 4ch
        int 21h
end start
ends        