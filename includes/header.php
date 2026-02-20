<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - MS. Portfolio' : 'MS. Portfolio'; ?></title>
    <link rel="stylesheet" href="<?php echo (isset($root)) ? $root : './'; ?>css/style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="<?php echo (isset($root)) ? $root : './'; ?>css/pages.css?v=<?php echo time(); ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
