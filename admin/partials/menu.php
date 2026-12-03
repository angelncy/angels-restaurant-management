
<?php
include('../config/constants.php');
include('login-check.php');

$current_page = basename($_SERVER['PHP_SELF']);

$home_pages = [
    'index.php',
    'category-food.php'
];

$admin_pages = [
    'manage-admin.php',
    'add-admin.php',
    'update-admin.php',
    'update-password.php'
];

$category_pages = [
    'manage-category.php',
    'add-category.php',
    'update-category.php'
];

$food_pages = [
    'manage-food.php',
    'add-food.php',
    'update-food.php'
];

$search_pages = [
    'search-food.php',
    'search-food-result.php',
    'search-food-results.php'
];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Angel's Restaurant | Admin Panel</title>

    <link rel="stylesheet"
      href="<?php echo SITEURL; ?>css/admin.css?v=<?php echo filemtime(__DIR__ . '/../../css/admin.css'); ?>">

    <link rel="preconnect"
          href="https://fonts.googleapis.com">

    <link rel="preconnect"
          href="https://fonts.gstatic.com"
          crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap"
          rel="stylesheet">
</head>

<body>

<header class="site-header">

    <div class="site-header-inner">

        <!-- Restaurant Branding -->

        <a href="index.php" class="restaurant-brand">

            <span class="brand-icon">

                <svg xmlns="http://www.w3.org/2000/svg"
                     width="28"
                     height="28"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.5"
                     stroke-linecap="round"
                     stroke-linejoin="round"
                     aria-hidden="true">

                    <circle cx="12" cy="12" r="5"/>
                    <circle cx="12" cy="12" r="3.5"/>

                    <path d="M3 3v5a2 2 0 0 0 4 0V3"/>
                    <path d="M5 3v18"/>

                    <path d="M21 3c-3 2-3 6-3 9h3"/>
                    <path d="M21 3v18"/>

                </svg>

            </span>

            <span class="brand-name">

                Angel's <span>Restaurant</span>

                <small>RESTAURANT MANAGEMENT</small>

            </span>

        </a>

        <!-- Navigation -->

        <nav class="site-nav">

            <a href="index.php"
               class="<?php echo in_array($current_page, $home_pages) ? 'active' : ''; ?>">
                Home
            </a>

            <a href="manage-admin.php"
               class="<?php echo in_array($current_page, $admin_pages) ? 'active' : ''; ?>">
                Admin
            </a>

            <a href="manage-category.php"
               class="<?php echo in_array($current_page, $category_pages) ? 'active' : ''; ?>">
                Category
            </a>

            <a href="manage-food.php"
               class="<?php echo in_array($current_page, $food_pages) ? 'active' : ''; ?>">
                Food
            </a>

            <a href="search-food.php"
               class="<?php echo in_array($current_page, $search_pages) ? 'active' : ''; ?>">
                Search
            </a>

            <a href="logout.php" class="nav-logout">

                <svg xmlns="http://www.w3.org/2000/svg"
                     width="16"
                     height="16"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.8"
                     stroke-linecap="round"
                     stroke-linejoin="round"
                     aria-hidden="true">

                    <path d="M10 17l5-5-5-5"/>
                    <path d="M15 12H3"/>
                    <path d="M14 3h5a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-5"/>

                </svg>

                Logout

            </a>

        </nav>

    </div>

</header>
