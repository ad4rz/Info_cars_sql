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
<!--Przycisk!-->
				<button class="button-80"><a href="dodaj_auto_koncern.php">Dodaj koncern</a></button>
				<button class="button-80"><a href="dodaj_auto_marka.php">Dodaj marke</a></button>
				<button class="button-80"><a href="dodaj_auto_platforma.php">Dodaj platforme</a></button>
				<button class="button-80"><a href="dodaj_auto_silnik.php">Dodaj silnik</a></button><br>
				<button class="button-80"><a href="dodaj_auto_auto.php">Dodaj auto</a></button><br><br>
				<button class="button-80"><a href="../index.php">Znajdź auto</a></button>
			</div>
			<BR><BR><BR><BR><BR><BR><BR><BR>
		</section>
		<section id="glowna">
<!--Formularze!-->		
					<form action="dodaj_auto_auto.php" method="POST">
						<div class="formularz">
<!--Marka!-->
							Marka:<BR>
							<select name="marka">
							<?php
							$zap2 = mysqli_query($con, "SELECT nazwa, id_marka FROM `marka`;");
							$zap22 = mysqli_query($con, "SELECT count(nazwa) FROM `marka`;");
							$odp22 = mysqli_fetch_array($zap22);
							echo "<option value=\"\">Wybierz marke</option>";
								for($i=0; $i < $odp22[0]; $i++)
								{
									$odp2 = mysqli_fetch_array($zap2);
									echo"<option value=\"$odp2[1]\">$odp2[0]</option>";
								}
							?>
							</select><BR><BR>
<!--Model!-->
							Model:<BR><input type="text" name="model"/><BR><BR>
<!--Segment!-->
							Segment:<BR>
							<select name="segment">
							<?php
							$zap3 = mysqli_query($con, "SELECT rodzaj, id_segment FROM segment;");
							$zap33 = mysqli_query($con, "SELECT count(rodzaj) FROM `segment`;");
							$odp33 = mysqli_fetch_array($zap33);
							echo "<option value=\"\">Wybierz segment</option>";
								for($i=0; $i < $odp33[0]; $i++)
								{
									$odp3 = mysqli_fetch_array($zap3);
									echo"<option value=\"$odp3[1]\">$odp3[0]</option>";
								}
							?>
							</select><BR><BR>
<!--Silnik!-->
							Silnik:<BR><BR>
							<select name="silnik">
							<?php
							$zap4 = mysqli_query($con, "SELECT si.kod, si.pojemnosc, si.moc_km, pa.rodzaj, si.id_silnik 
														FROM silnik si, paliwo pa
														WHERE si.id_paliwo=pa.id_paliwo;");
							$zap44 = mysqli_query($con, "SELECT count(kod) FROM silnik;");
							$odp44 = mysqli_fetch_array($zap44);
							echo "<option value=\"\">Wybierz silnik</option>";
								for($i=0; $i < $odp44[0]; $i++)
								{
									$odp4 = mysqli_fetch_array($zap4);
									echo"<option value=\"$odp4[4]\">$odp4[0] $odp4[1] cm<sup>3</sup> $odp4[2] km</option>";
								}
							?>
							</select><BR><BR>
<!--Skrzynia biegów!-->
							Skrzynia biegów:<BR>
							<select name="skrzynia">
							<?php
							$zap5 = mysqli_query($con, "SELECT rodzaj, id_skrzynia_biegow FROM skrzynia_biegow;");
							$zap55 = mysqli_query($con, "SELECT count(rodzaj) FROM skrzynia_biegow;");
							$odp55 = mysqli_fetch_array($zap55);
							echo "<option value=\"\">Wybierz skrzynię biegów</option>";
								for($i=0; $i < $odp55[0]; $i++)
								{
									$odp5 = mysqli_fetch_array($zap5);
									echo"<option value=\"$odp5[1]\">$odp5[0]</option>";
								}
							?>
							</select><BR><BR>
<!--Platforma!-->
							Platforma:<BR>
							<select name="platforma">
							<?php
							$zap6 = mysqli_query($con, "SELECT nazwa, id_platforma FROM platforma;");
							$zap66 = mysqli_query($con, "SELECT count(nazwa) FROM platforma;");
							$odp66 = mysqli_fetch_array($zap66);
							echo "<option value=\"\">Wybierz platforme</option>";
								for($i=0; $i < $odp66[0]; $i++)
								{
									$odp6 = mysqli_fetch_array($zap6);
									echo"<option value=\"$odp6[1]\">$odp6[0]</option>";
								}
							?>
							</select><BR><BR>
<!--Klasa!-->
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
<!--Rocznik!-->
							Rocznik:<BR><input type="number" name="rocznik"/><BR><BR>
							<input class="button-80" type="submit"/>
						</div>
					</form>
					<?php
					error_reporting(0);
						$marka = $_POST["marka"];
						$model = $_POST["model"];
						$segment = $_POST["segment"];
						$silnik = $_POST["silnik"];
						$skrzynia= $_POST["skrzynia"];
						$platforma= $_POST["platforma"];
						$klasa= $_POST["klasa"];
						$rocznik= $_POST["rocznik"];
						echo " marka $marka<BR>";
						echo "model $model<BR>";
						echo "segment $segment<BR>";
						echo "silnik $silnik<BR>";
						echo "skrzynia $skrzynia<BR>";
						echo "platforma $platforma<BR>";
						echo "Klasa $klasa<BR>";
						echo " rocznik $rocznik<BR>";
						$zap8 = mysqli_query($con, "INSERT INTO `model` (`id_model`, `id_marka`, `nazwa`, `id_segment`, `id_silnik`, `id_skrzynia`, `id_platforma`, `id_klasa`, `rocznik`) VALUES (NULL, \"$marka\", \"$model\", \"$segment\", \"$silnik\", \"$skrzynia\", \"$platforma\", \"$klasa\", \"$rocznik\");");
						echo "<table>";
							$zap1 = mysqli_query($con, "SELECT mo.id_model, ma.nazwa, mo.nazwa, se.rodzaj, si.pojemnosc, si.moc_km, pa.rodzaj, sb.rodzaj, pl.nazwa, kl.rodzaj, mo.rocznik 
														FROM model mo, marka ma, segment se, silnik si, skrzynia_biegow sb, platforma pl, klasa kl, paliwo pa
														WHERE mo.id_marka=ma.id_marka AND mo.id_segment=se.id_segment AND mo.id_silnik=si.id_silnik AND mo.id_skrzynia=sb.id_skrzynia_biegow AND mo.id_platforma=pl.id_platforma AND mo.id_klasa=kl.id_klasa and si.id_paliwo=pa.id_paliwo ORDER BY mo.id_marka");
//Nagłowki kolumn
							echo "<tr><th>Marka</th><th>Model</th><th>Segment</th><th>Pojemność silnika</th><th>Moc</th><th>Rodzaj paliwa</th><th>Skrzynia biegów</th><th>platforma</th><th>Klasa</th><th>Rocznik</th></tr>";
							while($odp1 = mysqli_fetch_array($zap1))
							{
//komórki
								echo "<tr>";
									echo "<td>$odp1[1]</td>";
									echo "<td>$odp1[2]</td>";
									echo "<td>$odp1[3]</td>";
									echo "<td>$odp1[4] cm<sup>3</sup></td>";
									echo "<td>$odp1[5] km</td>";
									echo "<td>$odp1[6]</td>";
									echo "<td>$odp1[7]</td>";
									echo "<td>$odp1[8]</td>";
									echo "<td>$odp1[9]</td>";
									echo "<td>$odp1[10]</td>";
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
