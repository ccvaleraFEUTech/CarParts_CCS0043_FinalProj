<?php
// include/header.php
// CCS0043 - Application Development and Emerging Technologies (Lab)
//
// This follows the same pattern taught in Module 4: the calling page sets
// $title (and $groupName) BEFORE including this file, and this file uses
// those variables to build the <head>. This keeps the <head>, Bootstrap
// links, and custom CSS in one place instead of repeating them on every page.
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">

    <title><?= $title; ?></title>
</head>
<body>
