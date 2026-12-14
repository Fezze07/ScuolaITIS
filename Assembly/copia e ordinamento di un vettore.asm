;Cisera Federico
;esercizio3
;Dati due vettori V1 e V2 di byte di dimensione DIM copiare V1 in V2 partendo dall'ultima posizione; 
;poi ordinare il vettore V2 in modo crescente e il V1 in ordine decrescente (ordinamento sequenziale o ingenuo: 
;consiste nel confrontare ogni elemento  con tutti gli  elementi che lo seguono e, 
;in ogni caso in cui l'ordine non sia rispettato, ;invertirli. 

name "copia e ordinamento di un vettore.asm"
data segment 
;area in cui dichiarare le variabili globali
V1 dw 7,1,3,2,8
V2 dw 5 dup(0)
dim dw 10   
    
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
       mov si,dim
       mov di,0
       
         
       copiovalori:  
       
        sub si,2
        cmp si,0
        js reset
        mov bx, V1[si]
        mov V2[di],bx  
        add di,2
        jmp copiovalori
       
       reset: 
        mov si,0 
       
       ordinamentoV1: 
      
        mov bx,V1[si]
        add si,2
        cmp si,dim
        jae reset2
        cmp bx,V1[si]
        jna scambio 
        cmp si,dim
        jae reset2
        jmp ordinamentoV1         ;in modo crescente
       
       scambio: 
       
        mov cx,V1[si]
        sub si,2
        mov bx,V1[si]
        mov V1[si],cx
        add si,2 
        mov V1[si],bx 
        mov si,0
        jmp ordinamentoV1
    
       reset2:
        mov si,0  
        
       ordinamentoV2: 
      
        mov bx,V2[si]
        add si,2 
        cmp si,dim
        jae fine
        cmp bx,V2[si]
        ja scambio2 
        cmp si,dim
        jae fine
        jmp ordinamentoV2         ;in modo crescente
       
       scambio2: 
       
        mov cx,V2[si]
        sub si,2
        mov bx,V2[si]
        mov V2[si],cx
        add si,2 
        mov V2[si],bx 
        mov si,0
        jmp ordinamentoV2
        
       
         
       
        
  
    ;FINE DEL PROGRAMMA
    ;terminazione del programma
    fine:
        mov ah, 4ch
        int 21h
end start
ends        