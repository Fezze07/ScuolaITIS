<!-- 
Cisera Federico 5DIT 29/10/2025

Menu da Login
L'utente, dopo aver fatto correttamente il login (nome Utente e password salvati nel file Utenti.php)
deve vedere un menu di piatti e prezzi (presente nel file menu.txt) e deve poter inserire la quantita
poi, in base a quello che si sceglie bisogna calcolare il totale e stampare lo scontrino.
Lo scontrino deve essere nel file scontrino.txt e segnare <Nome Utente> ha preso : con totale

Pagina 1 - Login
-->

<!DOCTYPE html>
<html>
	<head>
		<title>Login</title>
	</head>
	<body>
		<?php
			if(isSet($_REQUEST["err"])) {
				$err=$_REQUEST["err"];
				switch($err) {
					case 1:
						echo "<h1>COD 1 = Errore di Login</h1>";
						break;
					case 2:
						echo "<h1>COD 2 = Errore di Accesso</h1>";
						break;
					case 3:
						echo "<h1>COD 3 = Livello Utente Invalido</h1>";
						break;	
					default: 
						echo "<h1>Errore Inatteso</h1>";
						break;
				}
			}
		?>
		<h1>Login</h1>
		<p>Nomi Utenti= Federico - Admin , Claretta - Cliente // Password=Password</p>
		
		<p>
			<form name="formLogin" action="Pagina2.php" method="post">
				<div>
					<label for="nomeUtente">Nome Utente</label>
					<input type="text" name="nomeUtente" id="nomeUtente" placeholder="Inserisci il nome utente" required/>
				</div>
				<div>
					<label for="password">Password</label>
					<input type="password" name="password" id="password" placeholder="Inserisci la password" required/>
				</div>
				
				<input type="submit" name="invia" value="Invia"/>
			</form>
		</p>
	</body>
</html>