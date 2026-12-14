;Cisera Federico 3DIT 29/02/2024
;esercizio 1 verifica 
; struttura base del programma

name base "cisera_1"

data segment
ends

stack segment
ends

extra segment
ends

code segment
start:  
    ; INIZIO DELLE MIE ISTRUZIONI  
       mov ax,0
       mov bx,0
       mov cx,0
       mov dx,0  ;inizializzo i registri
       
       mov ax,15
       mov bx,8  ;do due numeri ai registri
       
       add ax,0
       jz errore
       add bx,0
       jz errore  ;controllo sui numeri - evito che siano zero
       
       divisione:
        add cx,1
        sub ax,bx          ;uso la divisione 
        js negativo
        jz fine  
        jmp verifica
          
      verifica: 
        sub ax,1
        jz resto
        add ax,1
        jmp divisione
      
      resto:
        add dx,1                  ;calcolo il resto
        add ax,0
        jz fine
        jmp divisione
      
      negativo:
        sub cx,1
        add ax,bx
        add dx,ax
        jmp fine
              
       errore:
        mov dx,0FFFFh
   
     

    ; FINE DELLE MIE ISTRUZIONE
   
    ; terminazione del programma
    fine:
    mov ah, 4Ch
    int 21h


end start
ends