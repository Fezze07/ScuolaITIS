<!-- 
Cisera Federico 5DIT 22/10/2025
Verifica di Informatica 
--->

<?php
	if(!isSet($_REQUEST["nomeUtente"])) {
		//Se non ha nome utente, redirecto a Cisera1
		header("location: Cisera1.php?err=2");
		die();	
	} else {
		//Prendi parametri
		$nomeUtente=$_REQUEST["nomeUtente"];
		$saldo=$_REQUEST["saldo"];
		$importo=$_REQUEST["importo"];
		$azione=$_REQUEST["azione"];
		$negativo=$_REQUEST["negativo"];
		
		//Controllo
		switch($azione) {
			
			//Togli dal Saldo
			case "togli":
				if($importo>$saldo) {
					/*Credito Insufficiente - Gestione
					Ogni volta che entra in Cisera4 con un credito negativo aumenta il valore di negativo
					Se negativo==2 vuol dire che l'utente non ha effettutato la ricarica del credito
					e quindi do errore.*/
					$negativo=$negativo+1;
					$saldo=$saldo-$importo;
					//Controllo sulla variabile Negativo
					if($negativo==1) {
						//Do avviso la prima volta
						header("location: Cisera3.php?err=3&nomeUtente=$nomeUtente&saldo=$saldo&negativo=$negativo");
					} else {
						if($negativo>1) {
							//Se non aumenta il credito mando in Errore a Cisera1
							header("location: Cisera1.php?err=4");
						}
					}
					
					die();
					
				} else {
					//Operazione Giusta
					$saldo=$saldo-$importo;
					header("location: Cisera3.php?nomeUtente=$nomeUtente&saldo=$saldo&importo=$importo&azione=$azione");
					die();
				}
				break;
				
			//Aggiungi al Saldo	
			case "aggiungi":
				$saldo=$saldo+$importo;
				header("location: Cisera3.php?nomeUtente=$nomeUtente&saldo=$saldo&importo=$importo&azione=$azione");
				die();
				break;
				
			default: 
				//Mandiamo su Errore Inatteso in caso
				header("location: Cisera1.php?err=100");
				die();
				break;
		}
		
	}
?>