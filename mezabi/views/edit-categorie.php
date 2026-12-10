<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Mezabi - Edit category</title>
    <link rel="stylesheet" href="/mezabi/static/css/mezabi.css">
</head>
<body>

<h1>Mezabi</h1>

<a href="/mezabi">Catégories</a> > Edition catégorie

<h2>Catégorie <?php echo $categorie ?></h2>

<?php if ($message != null)  { ?>
<p style="color: darkgreen"><?php echo $message ?></p>
<?php } ?>

<form action="index.php" method="post">
    <input type="hidden" name="controller" value="EditCategorie">
    <input type="hidden" name="edition" value="true">
    <input type="hidden" name="code_categorie" value="<?php echo $codeCategorie ?>">
    <input name="categorie" type="text" placeholder="Désignation" value="<?php echo $categorie ?>">
    <input type="submit" value="OK">
</form>

</body>
</html>