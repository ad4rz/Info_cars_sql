<html>
	<head>
		<meta charset="utf-8"/>
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<title>Samochody</title>
		<link rel="stylesheet" href="style/styl1.css">
		<?php
			$con = mysqli_connect('127.0.0.1','root','','auto');
		?>
	</head>
	<body>
		<section id="baner">
			<h1>BAZA SAMOCHODÓW</h1>
		</section>		
		<section id="menu">
<!--MARKA POJAZDU!-->
		<form action="index.php" method="POST">
			<div class="marka">
			Marka<BR>
				<select name="marka">
							<?php
							$zap8 = mysqli_query($con, "SELECT nazwa FROM marka;");
							$zap88 = mysqli_query($con, "SELECT count(nazwa) FROM marka;");
							$odp88 = mysqli_fetch_array($zap88);
							echo "<option value=\"\">Wszystkie</option>";
								for($i=0; $i < $odp88[0]; $i++)
								{
									$odp8 = mysqli_fetch_array($zap8);
									echo"<option value=\"$odp8[0]\">$odp8[0]</option>";
								}
							?>
				</select>
			</div>
<!--Segment!-->
			<div class="segment">
			Segment<BR>
				<select name="segment">
							<?php
							$zap3 = mysqli_query($con, "SELECT rodzaj, id_segment FROM segment;");
							$zap33 = mysqli_query($con, "SELECT count(rodzaj) FROM `segment`;");
							$odp33 = mysqli_fetch_array($zap33);
							echo "<option value=\"\">Wszystkie</option>";
								for($i=0; $i < $odp33[0]; $i++)
								{
									$odp3 = mysqli_fetch_array($zap3);
									echo"<option value=\"$odp3[0]\">$odp3[0]</option>";
								}
							?>
				</select>
			</div>
<!--Skrzynia biegów!-->
				<div class="skrzynia">
					Skrzynia biegów:<BR>
							<select name="skrzynia">
							<?php
							$zap5 = mysqli_query($con, "SELECT rodzaj, id_skrzynia_biegow FROM skrzynia_biegow;");
							$zap55 = mysqli_query($con, "SELECT count(rodzaj) FROM skrzynia_biegow;");
							$odp55 = mysqli_fetch_array($zap55);
							echo "<option value=\"\">Wszystkie</option>";
								for($i=0; $i < $odp55[0]; $i++)
								{
									$odp5 = mysqli_fetch_array($zap5);
									echo"<option value=\"$odp5[1]\">$odp5[0]</option>";
								}
							?>
							</select>
				</div>
				<div class="paliwo">
				Rodzaj paliwa:<BR>
							<select name="paliwo">
							<?php
							$zap7 = mysqli_query($con, "SELECT rodzaj, id_paliwo FROM paliwo;");
							$zap77= mysqli_query($con, "SELECT count(rodzaj) FROM Paliwo;");
							$odp77 = mysqli_fetch_array($zap77);
							echo "<option value=\"\">Wszystkie</option>";
								for($i=0; $i < $odp77[0]; $i++)
								{
									$odp7 = mysqli_fetch_array($zap7);
									echo"<option value=\"$odp7[1]\">$odp7[0]</option>";
								}
							?>
							</select>
				</div>
<!--Pojemność!-->
				<div class="pojemnosc">
				Pojemność silnika<br>
					Od:<input type="number" name="poj1" /><br>
					Do:<input type="number" name="poj2" />
				</div>
<!--Produkcja!-->
				<div class="produkcja">
				Okres produkcji<br>
					Od:<input type="number" name="rok1"/><br>
					Do:<input type="number" name="rok2"/>
				</div>
<!--Sortowanie!-->
				<div class="sortuj">
					Sortuj po:<BR>
							<select name="sortuj">
								<option value="Domyślnie">Domyślnie</option>
								<option value="ma.nazwa ASC">Nazwa rosnąco</option>
								<option value="ma.nazwa DESC">Nazwa malejąco</option>
								<option value="si.moc_km ASC">Moc rosnąco</option>
								<option value="si.moc_km DESC">Moc malejąco</option>
							</select><BR><BR><BR><BR>
				</div>
<!--Przycisk wyślij!-->
				<BR><input type="submit" class="button-80" onclick="klik()"/>
			</form>
			<BR><BR><BR>
			<div id="opcje">
				<button class="button-80"><a href="podstrony/dodaj_auto_koncern.php">Dodaj koncern</a></button>
				<button class="button-80"><a href="podstrony/dodaj_auto_marka.php">Dodaj marke</a></button>
				<button class="button-80"><a href="podstrony/dodaj_auto_platforma.php">Dodaj platforme</a></button>
				<button class="button-80"><a href="podstrony/dodaj_auto_silnik.php">Dodaj silnik</a></button><br>
				<button class="button-80"><a href="podstrony/dodaj_auto_auto.php">Dodaj auto</a></button>
			</div>
		</section>
		<section id="glowna">
			<table>
<!--KOD PHP KOD PHP KOD PHP KOD PHP!-->
				<?php
					error_reporting(0);
//marka pojazdu
					if(empty($_POST["marka"]))
					{
						$marka = "";
						$blad1 = "Uzupełnij pole";
					}
					else
					{
						$marka = $_POST["marka"];
						$marka = " and ma.nazwa=\"$marka\"";
					}
//nadwozie			
					$segment = $_POST["segment"];
					if($segment == "Kompakt" || $segment == "Sedan" || $segment == "Kombi"|| $segment == "Minivan" || $segment == "SUV" || $segment == "Coupe" || $segment == "Kabriolet")
					{
						echo $segment;
						$nadwozie = " and se.rodzaj = \"$segment\"";
					}

//skrzynia biegów
					$skrzyniaa= $_POST["skrzynia"];
					if($_POST["skrzynia"] == "1" || $_POST["skrzynia"] == "2")
					{
						$skrzynia = " and sb.id_skrzynia_biegow = \"$skrzyniaa\"";
					}
//pojemnosc
					$poj1 = $_POST["poj1"];
					$poj2 = $_POST["poj2"];
					if($poj1 < $poj2)
					{
						if($_POST["poj1"] != false && $_POST["poj2"] != false)
						{	
							$pojemnosc = "and si.pojemnosc between \"$poj1\" and \"$poj2\"";
						}
					}
					if($_POST["poj1"] != false)
					{
						$pojemnosc = "and si.pojemnosc > \"$poj1\"";
					}
					if($_POST["poj2"] != false)
					{
						$pojemnosc = "and si.pojemnosc < \"$poj2\"";
					}
					echo $pojemnosc;
//rocznik
					$rok1 = $_POST["rok1"];
					$rok2 = $_POST["rok2"];
					if($rok1 < $rok2)
					{
						if($_POST["rok1"] != false && $_POST["rok2"] != false)
						{
							$rok1-1;
							$rok2+1;
							$rocznik = "and  mo.rocznik between \"$rok1\" and \"$rok2\"";
						}
					}
					if($_POST["rok1"] != false)
					{
						$rocznik = "and  mo.rocznik >= \"$rok1\"";
					}
					if($_POST["rok2"] != false)
					{
						$rocznik= "and  mo.rocznik <= \"$rok2\"";
					}
					if($_POST["rok1"] != false && $_POST["rok2"] != false)
					{
						if($_POST["rok2"] == $_POST["rok2"])
						{
							$rocznik= "and  mo.rocznik = \"$rok2\"";
						}
					}
					$paliwo = $_POST["paliwo"];
					if($paliwo == "1" || $paliwo == "2" || $paliwo == "3" || $paliwo == "4")
					{
					$rpaliwo = " and pa.id_paliwo = \"$paliwo\"";
					}
					$sort = $_POST["sortuj"];
					if($sort == true)
					{
					$sortuj =  "ORDER BY $sort";
					}
					if($sort == "Domyślnie")
					{
						$sortuj =  "";
					}
					echo "Twoje filtry to: (marka: $marka),(Segment: $nadwozie), (Skrzynia biegów: %skrzynia), (Paliwo: $rpaliwo), (Rocznik: $rocznik)<BR>Sortujesz według: $sort";
					$zap1 = mysqli_query($con, "SELECT mo.id_model, ma.nazwa, mo.nazwa, se.rodzaj, si.pojemnosc, si.moc_km, pa.rodzaj, sb.rodzaj, pl.nazwa, kl.rodzaj, mo.rocznik 
														FROM model mo, marka ma, segment se, silnik si, skrzynia_biegow sb, platforma pl, klasa kl, paliwo pa
														WHERE mo.id_marka=ma.id_marka AND mo.id_segment=se.id_segment AND mo.id_silnik=si.id_silnik AND mo.id_skrzynia=sb.id_skrzynia_biegow AND mo.id_platforma=pl.id_platforma AND mo.id_klasa=kl.id_klasa and si.id_paliwo=pa.id_paliwo 
														$marka $nadwozie $skrzynia $rpaliwo $pojemnosc $rocznik
														$sortuj");
//Nagłowki kolumn
							echo "<tr><th>Marka</th><th>Model</th><th>Segment</th><th>Pojemność silnika</th><th>Moc</th><th>Rodzaj paliwa</th><th>Skrzynia biegów</th><th>platforma</th><th>Klasa</th><th>Rocznik</th></tr>";
							while($odp1 = mysqli_fetch_array($zap1))
							{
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
				?>
			</table>
		</section>
		<section id="stopka">
		</section>
		<?php
			mysqli_close($con);
		?>
	</body>
</html>
