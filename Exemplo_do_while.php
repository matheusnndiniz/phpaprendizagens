<html>
<head>
<meta charset="UTF-8">
<title>Exemplo do while</title>
</head>
<body>
<?php
$c = 0;

do
{
	echo "Número ".++$c."<br>";
} while ($c < 10);
?>
</body>
</html>