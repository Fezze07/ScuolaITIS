;Cisera Federico
;Scrivere un programma in assembly che preso in input un vettore di 6 numeri senza segno, VETTORE  (assegnazione diretta dei valori all’array di elementi di un byte), 
;permetta di valorizzare il vettore  PRIMO di 6 elementi di un byte inizializzati a 0, ottenuto dal primo, copiando solo gli elementi che  sono un numero primo. 

name "base.asm"
data segment 
;area in cui dichiarare le variabili globali
v1 db 2,4,5,12,17,3,4
PRIMO db 6 dup(0)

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
      mov cx,2
      mov dx,0
      mov si,0
      mov di,0
      
     calcoloprimo:
     mov bh,v1[si] 
     mov bl,bh
     add si,1
     cmp si,dim
     ja fine
     cmp bh,2
     je calcoloprimo
     jmp sottrazione   
        
     sottrazione:
     cmp cl,bl
     je numeroprimo
     sub bh,cl
     jz reset
     js aumento
     jmp sottrazione
     
     aumento:
     mov bh,bl
     add cl,1 
     jmp sottrazione
     
     numeroprimo:
     mov PRIMO[di],bl
     add di,1
     jmp reset
     
     reset:
     mov cx,2
     mov bx,0
     jmp calcoloprimo
        
    ;FINE DEL PROGRAMMA
    ;terminazione del programma
    fine:

        mov ah, 4ch
        int 21h
end start
ends        