<html>
<head>
<meta charset="UTF-8">
<title>Exemplo If</title>
</head>
<body>
<?php
	$a = 1;
	$b = 2;
	$c = 3;
	
	if ($a > $b)
	{
		echo "A é maior que B.";
	}
	elseif ($a > $c)
	{
		echo "A é maior que C.";
	}
	else
	{
		echo "A é menor que B e C.";
	}
		
?>
</body>
<html>