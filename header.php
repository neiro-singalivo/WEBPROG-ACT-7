<?php
$pageTitle = $pageTitle ?? 'Lazpada';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($pageTitle) ?></title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="Styling.css">
  <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@500&display=swap" rel="stylesheet">
  <link rel="icon" type="image/jpeg" href="images/logo.jpeg">
</head>
<body  class="d-flex flex-column min-vh-100">
<main class="flex-grow-1">
<nav class="navbar sticky-top navbar-bg">
  <div class="container d-flex align-items-center justify-content-start gap-2">
    <img src="images/logo.jpeg" alt="Logo" width="60" height="60" class="d-inline-block align-text-top rounded-circle object-fit-cover">
    <a class="navbar-brand shopee-brand m-0 title-styling" href="index.php">Lazpada</a>
    <form class="d-flex" role="search">
        <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search"/>
        <button class="btn search-button" type="submit" >Search</button>
      </form>
  </div>
</nav>    