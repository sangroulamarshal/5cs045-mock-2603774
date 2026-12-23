<?php
	require "connect.php";

	$book_title = '';
	$book_pages = '';

	$exam_books = $pdo -> query("SELECT * FROM exam_books");

	if ($_SERVER['REQUEST_METHOD'] === "POST") {
		
		$add_books = $pdo -> prepare("INSERT INTO exam_books(title, pages) VALUES(:title, :pages);");

		$book_title = $_POST['book_title'];
		$book_pages = $_POST['book_pages'];
		
		$add_books -> execute(['title'=>$book_title, 'pages'=>$book_pages]);

		header("Location:index.php");
		exit();
	}
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Exam Books</title>
	<link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
	<h1>Exam Books</h1>


	<!-- Form -->

	<form method="post">

		<input name="book_title" value="<?=htmlspecialchars($book_title)?>">
		<input name="book_pages" value="<?=htmlspecialchars($book_pages)?>">
		<button type="submit">Add</button>

	</form>


	<!-- Cards -->
	<div class="container">
		<?php foreach ($exam_books as $ebooks) { ?>
			<div class="card">
    			<h4>Title: <?=htmlspecialchars($ebooks['title'])?></h4>
    			<p>Pages: <?=htmlspecialchars($ebooks['pages'])?></p>
    		</div>
		<?php } ?>
	</div>
</body>
</html>