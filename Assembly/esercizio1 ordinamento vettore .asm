;Cisera Federico
;esercizio1
;ordinare un vettore con le varianti: elementi di 2 B, elementi di un B, ordine crescente ordine decrescente 

name "ordina vettore.asm"
data segment                                            
;area in cui dichiarare le variabili globali                  

v1 dw 7,5,1,-3,8,3,-9,-4,-5,4                 ;2b   crescente
v2 db 7,5,1,-3,8,3,-9,-4,-5,4                 ;1b   decrescente
 
dim1 equ 20 
dim2 equ 10    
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
       
       ordinamentocrescentev1:
        mov bx,v1[si]
        add si,2
        cmp bx,v1[si]
        jg scambio1
        cmp si,dim1                                      ;ordinamento crescente v1 (2b)
        jae reset1
        jmp ordinamentocrescentev1
        
       scambio1:
        mov cx,v1[si]
        mov v1[si],bx
        sub si,2
        mov v1[si],cx
        mov si,0
        jmp ordinamentocrescentev1
      
      reset1:   
        mov bx,0
        mov cx,0  
        mov si,0  
       
      ordinamentodecrescentev2:
        mov bh,v2[si]
        add si,1
        cmp bh,v2[si]
        jl scambio2
        cmp si,dim2                                      ;ordinamento decrescente v2 (1b)
        jae fine
        jmp ordinamentodecrescentev2
        
      scambio2:
        mov bl,v2[si]
        mov v2[si],bh
        sub si,1
        mov v2[si],bl
        mov si,0
        jmp ordinamentodecrescentev2  
        
                     
    ;FINE DEL PROGRAMMA
    ;terminazione del programma
    fine:
        mov ah, 4ch
        int 21h
end start
ends        