;Cisera Federico
;esercizio1

name "ordina e unisci due vettori.asm"
data segment                                                  ;in  senso crescente e decrescente
;area in cui dichiarare le variabili globali                  ;con segnol

v1 dw 7,5,1,-3,8    ;in senso crescente
v2 dw 3,-6,9,2,10   ;in senso crescente
v3 dw 10 DUP(0)     ;in senso decrescente
v4 dw 10 DUP(0)     ;in senso decrescente
v5 dw 20 DUP(0)     ;unico in senso crescente
v6 dw 20 DUP(0)     ;unico in senso decrescente   

dim equ 10 
dim2 equ 20
    
ends                                           ;prima decrescente, poi crescente, poi unisco i vettori, poi unisco di nuovo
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
        cmp si,dim
        jae reset
        cmp bx,v1[si]
        jl scambio
        jmp ordinamentocrescentev1
      
      scambio:
        mov cx,V1[si]
        sub si,2
        mov bx,V1[si]
        mov v1[si],cx
        add si,2   
        mov v1[si],bx 
        mov si,0
        jmp ordinamentocrescentev1
        
      reset:
        mov si,0                                             ;ordino i vettori in ordine crescente
        mov bx,0
        mov cx,0 
        
      ordinamentocrescentev2:
        mov bx,v2[si]
        add si,2
        cmp si,dim
        jae reset2
        cmp bx,v2[si]
        jl scambio2
        jmp ordinamentocrescentev2
      
      scambio2:
        mov cx,V2[si]
        sub si,2
        mov bx,V2[si]
        mov v2[si],cx
        add si,2   
        mov v2[si],bx 
        mov si,0
        jmp ordinamentocrescentev2 
        
      reset2:
        mov si,0 
        mov bx,0
        mov cx,0
      
      copiav1:
        mov bx,v1[si]
        mov v3[si],bx
        add si,2                                           ;copio i due vettori per ordinarli in senso decrescente
        cmp si,dim
        ja copiav2
        jmp copiav1 
        
       copiav2:
        mov bx,v2[di]
        mov v4[di],bx
        add di,2
        cmp di,dim
        ja resetdopocopia
        jmp copiav2
      
      resetdopocopia:
        mov si,0 
        mov bx,0
        mov cx,0
               
      ordinamentodecrescentev1:
        mov bx,v3[si]
        add si,2
        cmp si,dim
        jae reset3
        cmp bx,v3[si]
        jg scambio3
        jmp ordinamentodecrescentev1                          
      
      scambio3:
        mov cx,V3[si]
        sub si,2
        mov bx,V3[si]
        mov v3[si],cx
        add si,2   
        mov v3[si],bx 
        mov si,0                                                        ;ordino i vettori in ordine decrescente
        jmp ordinamentodecrescentev1 
      
      reset3:
        mov si,0 
        mov bx,0
        mov cx,0
        
      ordinamentodecrescentev2:
        mov bx,v4[si]
        add si,2
        cmp si,dim
        jae reset4
        cmp bx,v4[si]
        jg scambio4
        jmp ordinamentodecrescentev2                          
      
      scambio4:
        mov cx,V3[si]
        sub si,2
        mov bx,V4[si]
        mov v4[si],cx
        add si,2   
        mov v4[si],bx 
        mov si,0
        jmp ordinamentodecrescentev2 
      
      reset4:
        mov si,0 
        mov bx,0
        mov cx,0 
        
        mov di,10              ;per poter mettere il valore del secondo vettore a partire dalla cella numero 5
        
     uniscov1:
        mov bx,v1[si]
        mov cx,v2[si]
        mov v5[si],bx
        mov v5[di],cx
        add si,2                      ;unisco v1 e v2 in v5
        add di,2
        cmp di,dim2
        ja resetdopouniscov1
        jmp uniscov1
     
     resetdopouniscov1:
        mov si,0 
        mov bx,0
        mov cx,0 
        mov di,10
        
     uniscov2:
        mov bx,v3[si]
        mov cx,v4[si]
        mov v6[si],bx
        mov v6[di],cx                   ;unisco v3 e v3 in v6
        add si,2
        add di,2
        cmp di,dim2
        ja reset5
        jmp uniscov2         
    
    reset5:
        mov si,0                                            
        mov bx,0
        mov cx,0
        
    ordinov5crescente: 
        mov bx,v5[si]
        add si,2
        cmp si,dim2
        jae reset6
        cmp bx,v5[si]
        jg scambio5
        jmp ordinov5crescente
      
      scambio5:
        mov cx,V5[si]
        sub si,2
        mov bx,V5[si]
        mov v5[si],cx
        add si,2   
        mov v5[si],bx 
        mov si,0
        jmp ordinov5crescente
      
      reset6:
        mov si,0                                            
        mov bx,0
        mov cx,0  
      
      ordinov6decrescente:
        mov bx,v6[si]
        add si,2                                                    ;ordino i vettori in ordine decrescente
        cmp si,dim2
        jae fine
        cmp bx,v6[si]
        jg scambio6
        jmp ordinov6decrescente                          
      
      scambio6:
        mov cx,V6[si]
        sub si,2
        mov bx,V6[si]
        mov v6[si],cx
        add si,2   
        mov v6[si],bx 
        mov si,0                                                       
        jmp ordinov6decrescente      
                      
    ;FINE DEL PROGRAMMA
    ;terminazione del programma
    fine:
        mov ah, 4ch
        int 21h
end start
ends        