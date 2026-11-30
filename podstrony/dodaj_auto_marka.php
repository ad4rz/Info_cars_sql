<html>
	<head>
		<meta charset="utf-8"/>
		<title>Samochody</title>
		<link rel="stylesheet" href="../style/styl1.css">
		<?php
			$con = mysqli_connect('127.0.0.1','root','','auto');
		?>
	</head>
	<body>
		<section id="baner">
			<h1>BAZA SAMOCHODÓW</h1>
		</section>		
		<section id="menu">
			<div id="opcje">
				<button class="button-80"><a href="dodaj_auto_koncern.php">Dodaj koncern</a></button>
				<button class="button-80"><a href="dodaj_auto_marka.php">Dodaj marke</a></button>
				<button class="button-80"><a href="dodaj_auto_platforma.php">Dodaj platforme</a></button>
				<button class="button-80"><a href="dodaj_auto_silnik.php">Dodaj silnik</a></button><br>
				<button class="button-80"><a href="dodaj_auto_auto.php">Dodaj auto</a></button><BR><BR>
				<button class="button-80"><a href="../index.php">Znajdź auto</a></button>
			</div>
			<BR><BR><BR><BR><BR><BR><BR><BR>
		</section>
		<section id="glowna">					
					<form action="dodaj_auto_marka.php" method="POST">
						<div class="formularz">
							Koncern:<BR>
							<select name="koncern">
							<?php
							$zap2 = mysqli_query($con, "SELECT nazwa, id_koncern FROM `koncern`;");
							$zap22 = mysqli_query($con, "SELECT count(nazwa) FROM `koncern`;");
							$odp22 = mysqli_fetch_array($zap22);
							echo "<option value=\"\">Wybierz koncern</option>";
								for($i=0; $i < $odp22[0]; $i++)
								{
									$odp2 = mysqli_fetch_array($zap2);
									echo"<option value=\"$odp2[1]\">$odp2[0]</option>";
								}
							?>
							</select><BR><BR>
							Nazwa:<BR><input type="text" name="nazwa"/><br><br>
							Klasa:<BR>
							<select name="klasa">
							<?php
							$zap7 = mysqli_query($con, "SELECT rodzaj, id_klasa FROM klasa;");
							$zap77= mysqli_query($con, "SELECT count(rodzaj) FROM klasa;");
							$odp77 = mysqli_fetch_array($zap77);
							echo "<option value=\"\">Wybierz klase</option>";
								for($i=0; $i < $odp77[0]; $i++)
								{
									$odp7 = mysqli_fetch_array($zap7);
									echo"<option value=\"$odp7[1]\">$odp7[0]</option>";
								}
							?>
							</select><BR><BR>
							
							Siedziba:<BR><input type="text" name="siedziba"/><br><br>
						</div>
<!--Skrzynia biegów!-->
						<input class="button-80" type="submit"/><br>
					</form>
					<?php
					error_reporting(0);
					$koncern = $_POST["koncern"];
					$nazwa = $_POST["nazwa"];
					$klasa = $_POST["klasa"];
					$siedziba = $_POST["siedziba"];
					if(empty($_POST["nazwa"]) && empty($_POST["siedziba"]))
					{
						echo "Marka którą chcesz dodać już jest? To kliknij \"DALEJ\"<BR>";
						echo "<button class=\"button-80\"><a href=\"dodaj_auto_platforma.php\">DALEJ</a></button><BR><BR>";
					}
					else
					{
						$zap2 = mysqli_query($con, "INSERT INTO `marka` (`id_marka`, `id_koncern`, `nazwa`, `id_klasa`, `siedziba`) VALUES (NULL, \"$koncern\", \"$nazwa\", \"$klasa\", \"$siedziba\");");
					}
					
					echo "<table>";
						$zap3 = mysqli_query($con, "SELECT ko.Nazwa, ma.nazwa, kl.rodzaj, ma.siedziba 
													FROM marka ma, koncern ko, klasa kl
													WHERE ma.id_koncern=ko.id_koncern and ma.id_klasa=kl.id_klasa 
													ORDER BY `ma`.`nazwa` ASC;");
						echo "<tr><th>Koncern</th><th>Marka</th><th>Klasa</th><th>Siedziba</th></tr>";
						while($odp1 = mysqli_fetch_array($zap3))
						{
							echo "<tr>";
								echo "<td>$odp1[0]</td>";
								echo "<td>$odp1[1]</td>";
								echo "<td>$odp1[2]</td>";
								echo "<td>$odp1[3]</td>";
							echo "</tr>";					
						}
					echo "</table>";
					?>
		</section>
		<section id="stopka">
		</section>
		<?php
			mysqli_close($con);
		?>
	</body>
</html>
