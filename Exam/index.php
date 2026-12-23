<?php
	require __DIR__ . '/connect.php';

	

	try{
		$sql = "INSERT INTO exam_pets (petName, species)
			VALUES ('?', '?')";
		$stmt->bind_param("sss", $firstname, $species);

	} catch (PDOException $e){
		echo $e->getMessage();
	}

	$stmt -> execute();
	$stmt = $pdo->query('SELECT * FROM exam_pets ORDER BY petID');
	$pets = $stmt->fetchAll();
	
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>My First Website</title>
  <link rel="stylesheet" href="styles.css" type="text/css">
</head>
<body> 
<h1> Showcase your pets!!! </h1>

<form method="post">
    <p>Name: <input type="text" name="name"
        value="<?= htmlspecialchars($name) ?>"></p>
    <p>Species: <input type="text" name="species"
        value="<?= htmlspecialchars($species) ?>"></p>
    <button type="submit">Add</button>
</form>

<div class="card">


<?php foreach ($pets as $row): ?>

    <?= htmlspecialchars($row['petName']) ?></td>
    <?= htmlspecialchars($row['species']) ?></td>

<?php endforeach; ?>


</div>

</body>




