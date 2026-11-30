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
					<form action="dodaj_auto_koncern.php" method="POST">
						<div class="formularz">
							Nazwa:<BR><input type="text" name="nazwa"/><br><BR>
							Siedziba:<BR><input type="text" name="siedziba"/><BR><BR>
							<input class="button-80" type="submit"/>
						</div>
					</form>
					<?php
						error_reporting(0);
						$nazwa = $_POST["nazwa"];
						$siedziba = $_POST["siedziba"];
						if(empty($_POST["nazwa"]) && empty($_POST["siedziba"]))
						{
							echo "Koncern który chcesz dodać już jest? To kliknij \"DALEJ\"<BR>";
							echo "<button class=\"button-80\"><a href=\"dodaj_auto_marka.php\">DALEJ</a></button><BR><BR>";
						}
						else
						{
							$zap2 = mysqli_query($con, "INSERT INTO `koncern` (`id_koncern`, `Nazwa`, `Siedziba`) VALUES (NULL, \"$nazwa\", \"$siedziba\");");
						}
						
						echo "<table>";
							$zap1 = mysqli_query($con, "SELECT * FROM `koncern`");
							echo "<tr><th>Nazwa</th><th>Siedziba</th></tr>";
							while($odp1 = mysqli_fetch_array($zap1))
							{
								echo "<tr>";
									echo "<td>$odp1[1]</td>";
									echo "<td>$odp1[2]</td>";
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
