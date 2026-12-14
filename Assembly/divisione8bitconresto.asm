;Cisera Federico
;divisione di due numeri senza segno(0;65535), con divisione in cx 
;senza resto
name "divisione.asm"
data segment 
    ;area in cui dichiarare le variabili globali
ends  
stack segment
ends
extra segment
ends 
code segment
start:
    ;ISTRUZIONI DEL PROGRAMMA
     mov ax,5 
     mov bx,4
     mov cx,0 
     mov dx,0 
     
     add ax,0  ;verifico se ax e'a 0
     jz zeroa
     
     add bx,0
     jz errore
     
     ;inizio divisione 
     divisione:                                                  
        sub ax,bx 
        jc resto 
        jz resto0
        add cx,1  
        jmp divisione
    
     resto:
        mov dx,ax
        add dx,bx    
        jmp fine 
        
     resto0:
        add cx,1
        mov dx,0
        jmp fine       
        
     zeroa:                                                  
        add bx,0
        jz errore 
        mov cx,ax
        jmp fine
         
     
     errore:
        mov dx,0ffffh                        
    
   
    ;FINE DEL PROGRAMMA
    ;terminazione del programma
    fine:
        mov ah, 4ch
        int 21h
end start
ends        