;Cisera Federico
; Scrivere un programma in assembly che assegnati i valori a due vettori di 5 interi V1 e V2
;(assegnazione  diretta dei valori di elementi di un byte) e a una variabile COMPLETATO con valore  0, 
;permetta di valorizzare un vettore V3 ottenuto come trascrizione dei valori dei due vettori precedenti 
;che sono numeri pari e di ordinarlo in  modo crescente. Al termine la variabile COMPLETATO dovrà assumere il valore 1. 

name "base.asm"
data segment 
;area in cui dichiarare le variabili globali
v1 db 7,4,2,0,7
v2 db 6,1,4,8,5
v3 db 10 dup(0)

dim dw 5
dim2 dw 10
COMPLETATO db 0
    
    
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
      
      avanzov1:
        mov bh,v1[si]
        mov bl,bh
        add si,1
        cmp si,dim
        ja reset1
        jmp pariv1   
       
      pariv1:
        sub bh,2
        jz aggiungov3parte1
        js avanzov1
        jmp pariv1
      
      reset1:
        mov bx,0
        mov si,0
        
      avanzov2:
        mov bh,v2[si]
        mov bl,bh
        add si,1
        cmp si,dim
        ja reset2 
        jmp pariv2   
       
      pariv2:
        sub bh,2
        jz aggiungov3parte2
        js avanzov2
        jmp pariv2  
        
      aggiungov3parte1:
        mov v3[di],bl
        add di,1
        jmp avanzov1 
          
      aggiungov3parte2:
        mov v3[di],bl 
        add di,1
        jmp avanzov2  
      
      reset2:
        mov bx,0
        mov si,0
        
      ordinov3:
        mov bh,v3[si]
        add si,1
        cmp si,di
        jae fine
        cmp bh,v3[si]
        ja scambiov3
        jmp ordinov3
        
      scambiov3:
        mov bl,v3[si]
        mov v3[si],bh
        sub si,1
        mov v3[si],bl
        mov si,0
        jmp ordinov3
       
        
        
    ;FINE DEL PROGRAMMA
    ;terminazione del programma
    fine:
        mov COMPLETATO,1
        mov ah, 4ch
        int 21h
end start
ends        