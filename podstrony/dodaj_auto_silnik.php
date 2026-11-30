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
					<form action="dodaj_auto_silnik.php" method="POST">
						<div id="formularz">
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
							Nazwa:<br><input type="text" name="nazwa"/><br><br>
							Pojemność:<br><input type="number" name="pojemnosc" min="1"/><br><br>
							Moc:<br><input type="number" name="moc" min="1"/><br><br>
							Rodzaj paliwa:<BR>
							<select name="paliwo">
							<?php
							$zap7 = mysqli_query($con, "SELECT rodzaj, id_paliwo FROM paliwo;");
							$zap77= mysqli_query($con, "SELECT count(rodzaj) FROM Paliwo;");
							$odp77 = mysqli_fetch_array($zap77);
							echo "<option value=\"\">Wybierz rodzaj paliwa</option>";
								for($i=0; $i < $odp77[0]; $i++)
								{
									$odp7 = mysqli_fetch_array($zap7);
									echo"<option value=\"$odp7[1]\">$odp7[0]</option>";
								}
							?>
							</select><BR><BR>
						</div>
						<input class="button-80" type="submit"/>
					</form>
					<?php
					error_reporting(0);
					$koncern = $_POST["koncern"];
					$nazwa = $_POST["nazwa"];
					$pojemnosc = $_POST["pojemnosc"];
					$moc = $_POST["moc"];
					$paliwo = $_POST["paliwo"];
					echo "$paliwo";
					if(empty($_POST["nazwa"]))
					{
						echo "Silnik który chcesz dodać już jest? To kliknij \"DALEJ\"<BR>";
						echo "<button class=\"button-80\"><a href=\"dodaj_auto_auto.php\">DALEJ</a></button><BR><BR>";
					}
					else
					{
						$zap2 = mysqli_query($con, "INSERT INTO `silnik` (`id_silnik`, `id_koncern`, `kod`, `pojemnosc`, `moc_km`, `id_paliwo`) VALUES (NULL, \"$koncern\", \"$nazwa\", \"$pojemnosc\", \"$moc\", \"$paliwo\");");
					}
					echo "<div id=\"form\"/>";
					echo "<table>";
						$zap1 = mysqli_query($con, "SELECT ko.Nazwa, si.kod, si.pojemnosc, si.moc_km, pa.rodzaj
													FROM silnik si, koncern ko, paliwo pa
													WHERE si.id_koncern=ko.id_koncern AND si.id_paliwo=pa.id_paliwo;");
					echo "<tr><th>Koncern</th><th>Kod silnika</th><th>Moc</th><th>Pojemność</th><th>Rodzaj paliwa</th></tr>";
						while($odp1 = mysqli_fetch_array($zap1))
						{
							echo "<tr>";
								echo "<td>$odp1[0]</td>";
								echo "<td>$odp1[1]</td>";
								echo "<td>$odp1[2] cm<sup>3</sup></td>";
								echo "<td>$odp1[3] km</td>";
								echo "<td>$odp1[4]</td>";
							echo "</tr>";					
						}
					echo "</table>";
					echo "</div>";
					?>
		</section>
		<section id="stopka">
		</section>
		<?php
			mysqli_close($con);
		?>
	</body>
</html>
