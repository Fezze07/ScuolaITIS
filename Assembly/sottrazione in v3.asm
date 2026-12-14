;Cisera Federico
;Scrivere un programma in assembly che assegnati i valori a due vettori di 5 interi V1 e V2 (assegnazione diretta dei valori di due byte ) 
;e dichiarato un vettore V3 di 5 elementi di due byte, inizializzato a 0, permetta di fare la sottrazione degli elementi di V1 e V2 che occupano la stessa posizione, 
;salvando il risultato nella stessa posizione nel vettore V3. Se nella sottrazione viene superato il range deve essere valorizzato il registro bx con FFFF e 
;azzerati tutti gli elementi di V3.  

name "base.asm"
data segment 
;area in cui dichiarare le variabili globali
v1 dw 7,4,2,0,7
v2 dw 6,1,4,8,5
v3 dw 5 dup(0)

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
      mov si,0
      mov di,0
      
      sottrazione:
      mov bx,v1[si]
      mov cx,v2[si]
      sub bx,cx
      jc errore
      mov v3[si],bx
      add si,2
      cmp si,dim
      ja fine
      jmp sottrazione
      
      errore:
      mov bx,0FFFFh
      mov si,0
      
      azzerrov3:
      mov v3[si],0
      add si,2
      cmp si,dim
      ja fine
      jmp azzerrov3    
        
        
    ;FINE DEL PROGRAMMA
    ;terminazione del programma
    fine:

        mov ah, 4ch
        int 21h
end start
ends        