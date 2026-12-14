;Cisera Federico
;esercizio5
;trovare un valore salvato in una variabile all'interno di un vettore con numeri consegno e ripetere con numeri senza segno , con dimensioni 1 B e 2B

name "ricerca numero.asm"
data segment                                            
;area in cui dichiarare le variabili globali                  

v1 dw 1,-9,5,6,-8,-4,7,8,3,6                                               ;numeri con segno e 2b
v2 db 1,15,6,5,16,7,11,5,6                                               ;numeri senza segno e 1b

posval dw 10 DUP(0)
posval2 db 20 DUP(0)    

var dw 5
var2 db 6 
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
       
       mov dx,var
       
       ricercav1:
        add ax,1
        mov bx,v1[si] 
        add si,2
        cmp bx,dx
        je trovatov1
        cmp si,dim1
        ja reset1
        jmp ricercav1
        
      trovatov1:
        sub si,2
        mov posval[di],ax
        add di,2  
        add si,2
        jmp ricercav1
      
      reset1: 
        mov ax,0 
        mov bx,0
        mov cx,0
        mov dx,0 
        mov dh,var2 
        mov si,0 
        mov di,0
        
      ricercav2:
        add al,1
        mov bl,v2[si] 
        add si,1
        cmp bl,dh
        je trovatov2
        cmp si,dim2
        ja fine
        jmp ricercav2
        
      trovatov2:
        sub si,1
        mov posval2[di],al
        add di,1  
        add si,1
        jmp ricercav2
                        
    ;FINE DEL PROGRAMMA
    ;terminazione del programma
    fine:
        mov ah, 4ch
        int 21h
end start
ends        