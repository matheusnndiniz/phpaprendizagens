<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Switch case</title>
</head>

<body>
<?php
// switch.php
	echo "Vamos testar vários tipos de variáveis!";
	for ($num = 0; $num < 5; $num++) {
		switch ($num) {
			case 0: // compara o valor 0 com a variável $num
				$tipo = 1000;
				print "<br> Nosso tipo agora é o número $tipo";
			break;

			case 1:
				$tipo = "R$100,01";
				print "<br> Nosso tipo agora é o valor $tipo";
				break;

			case 2:
				$tipo = "azul";
				print "<br> Nosso tipo agora é a cor $tipo";
			break;

			case 3:
				$tipo = 10 + 15;
				print "<br> Nosso tipo agora é a soma de 10 + 15, que é igual a $tipo";
			break;

			case 4:
				$tipo = array(1 => "RJ", 2 => "SP", 3 => "MG");
				$valor = 1;
				print "<br> Nosso tipo agora é um array com os estados de:";
				/* O while é para ler o array
				enquanto o valor for menor ou igual ao tamanho
				do array imprime ...*/
				while ($valor <= sizeof($tipo)) {
					print " $tipo[$valor];";
					$valor++;
				}
			break;
		}
	}
?>
</body>
</html>