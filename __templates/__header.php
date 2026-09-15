<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Photogram</title>

    <!-- Bootstrap -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Dynamic page CSS -->
    <?php

    $page = basename($_SERVER['PHP_SELF'], ".php");

    $css_file = $_SERVER['DOCUMENT_ROOT']
        . "/photogram/assets/css/"
        . $page
        . ".css";

    if (file_exists($css_file)) {
    ?>

        <link
            href="/photogram/assets/css/<?= $page ?>.css"
            rel="stylesheet">

    <?php
    }

    ?>

</head>

<body>