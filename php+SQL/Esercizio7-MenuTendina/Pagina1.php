<!DOCTYPE html>
<html>
	<head>
		<title>Menu a Tendina</title>
	</head>
	
	<body>
		<form name="option" action="Pagina2.php" method="post">
			
			<!-- MENU A TENDINA --->
			<label for="auto">Inserisci il modello </label>
			<select name="auto" id="auto">
				<!-- -1 di default -->
				<option value="-1"> --SCEGLI-- </option>
				<option value="0"> FIAT </option>
				<option value="1"> BMW </option>
				<option value="2"> FERRARI </option>
			</select>
			
			<!-- CHECKBOX CON ARRAY --->
			<div>
				<input type="checkbox" name="elemento[]" id="mele" value="mele"/>
				<label for="mele">MELE</label>
			</div>
			<div>
				<input type="checkbox" name="elemento[]" id="banane" value="banane"/>
				<label for="banane">BANANE</label>
			</div>	
			<div>
				<input type="checkbox" name="elemento[]" id="pere" value="pere"/>
				<label for="pere">PERE</label>
			</div>		
			
			<input type="submit" name="invia" value="Invia"/>
		</form>
	</body>
</html>