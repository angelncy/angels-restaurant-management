<?php
ob_start();

include('../config/constants.php');

/** @var mysqli $conn */

// Process Login
if(isset($_POST['submit']))
{
    $username = trim($_POST['username'] ?? '');
    $password = md5($_POST['password'] ?? '');

    // Check administrator credentials
    $sql = "SELECT * FROM tbl_admin
            WHERE username = ?
            AND password = ?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "ss",
        $username,
        $password
    );

    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);

    $count = mysqli_stmt_num_rows($stmt);

    mysqli_stmt_close($stmt);

    if($count == 1)
    {
        session_regenerate_id(true);

        $_SESSION['login'] =
            "<div class='success'>
                Login Successful.
            </div>";

        $_SESSION['user'] = $username;

        header('location:'.SITEURL.'admin/');
        exit;
    }
    else
    {
        $_SESSION['login'] =
            "<div class='error'>
                Username or password did not match.
            </div>";

        header('location:'.SITEURL.'admin/login.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        Login | Angel's Restaurant
    </title>

    <!-- Google Fonts -->

    <link rel="preconnect"
          href="https://fonts.googleapis.com">

    <link rel="preconnect"
          href="https://fonts.gstatic.com"
          crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap"
          rel="stylesheet">

    <!-- Admin Stylesheet -->

    <link rel="stylesheet"
          href="<?php echo SITEURL; ?>css/admin.css?v=<?php echo filemtime(__DIR__ . '/../css/admin.css'); ?>">

</head>


<body class="restaurant-login-body">

    <main class="restaurant-login-layout">


        <!-- =================================
             LEFT BRANDING PANEL
        ================================== -->

        <section class="login-brand-panel">


            <!-- Restaurant Logo -->

            <div class="login-brand">

                <div class="login-brand-logo">

                    <svg width="30"
                         height="30"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.5"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                        <path d="M3 3v7a3 3 0 0 0 6 0V3"/>
                        <path d="M6 3v18"/>
                        <path d="M18 3c-3 3-4 7-4 10h5"/>
                        <path d="M19 3v18"/>

                    </svg>

                </div>

                <div class="login-brand-name">

                    <h2>
                        Angel's <span>Restaurant</span>
                    </h2>

                    <p>RESTAURANT MANAGEMENT</p>

                </div>

            </div>


            <!-- Restaurant Image -->

            <div class="login-brand-image"></div>


            <!-- Branding Content -->

            <div class="login-brand-content">

                <span class="login-brand-label">

                    GOOD FOOD, MADE WITH LOVE

                </span>

                <h1>

                    Exceptional dining starts
                    behind the scenes.

                </h1>

                <p>

                    Manage your restaurant, organize your
                    menu and keep everything running
                    beautifully.

                </p>

            </div>


            <!-- Branding Footer -->

            <div class="login-brand-footer">

                <p>
                    &copy; 2026 Angel's Restaurant.
                    All rights reserved.
                </p>

            </div>

        </section>



        <!-- =================================
             RIGHT LOGIN PANEL
        ================================== -->

        <section class="login-form-panel">

            <div class="login-form-container">


                <!-- Login Icon -->

                <div class="login-welcome-icon">

                    <svg width="27"
                         height="27"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.7"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                        <rect x="4"
                              y="10"
                              width="16"
                              height="11"
                              rx="3"/>

                        <path d="M8 10V7a4 4 0 0 1 8 0v3"/>

                        <circle cx="12" cy="15" r="1"/>

                        <path d="M12 16v2"/>

                    </svg>

                </div>


                <!-- Login Heading -->

                <div class="login-form-heading">

                    <span>

                        ADMINISTRATION PORTAL

                    </span>

                    <h1>Welcome back.</h1>

                    <p>

                        Sign in to access your restaurant
                        management dashboard.

                    </p>

                </div>


                <!-- Session Messages -->

                <div class="login-messages">

                    <?php
                    if(isset($_SESSION['login']))
                    {
                        echo $_SESSION['login'];
                        unset($_SESSION['login']);
                    }

                    if(isset($_SESSION['no-login-message']))
                    {
                        echo $_SESSION['no-login-message'];
                        unset($_SESSION['no-login-message']);
                    }
                    ?>

                </div>


                <!-- Login Form -->

                <form action=""
                      method="POST"
                      class="restaurant-login-form">


                    <!-- Username -->

                    <div class="login-field">

                        <label for="login-username">

                            Username

                        </label>

                        <div class="login-input-wrapper">

                            <svg width="19"
                                 height="19"
                                 viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.7"
                                 stroke-linecap="round">

                                <circle cx="12" cy="8" r="4"/>

                                <path d="M4 21v-2a8 8 0 0 1 16 0v2"/>

                            </svg>

                            <input type="text"
                                   name="username"
                                   id="login-username"
                                   placeholder="Enter your username"
                                   autocomplete="username"
                                   required>

                        </div>

                    </div>


                    <!-- Password -->

                    <div class="login-field">

                        <label for="login-password">

                            Password

                        </label>

                        <div class="login-input-wrapper">

                            <svg width="19"
                                 height="19"
                                 viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.7"
                                 stroke-linecap="round"
                                 stroke-linejoin="round">

                                <rect x="4"
                                      y="10"
                                      width="16"
                                      height="11"
                                      rx="3"/>

                                <path d="M8 10V7a4 4 0 0 1 8 0v3"/>

                            </svg>

                            <input type="password"
                                   name="password"
                                   id="login-password"
                                   placeholder="Enter your password"
                                   autocomplete="current-password"
                                   required>

                        </div>

                    </div>


                    <!-- Sign In Button -->

                    <button type="submit"
                            name="submit"
                            value="Login"
                            class="restaurant-login-btn">

                        Sign In

                        <svg width="19"
                             height="19"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2"
                             stroke-linecap="round"
                             stroke-linejoin="round">

                            <path d="M5 12h14"/>
                            <path d="m12 5 7 7-7 7"/>

                        </svg>

                    </button>

                </form>


                <!-- Authorized Access -->

                <div class="login-access-note">

                    <svg width="17"
                         height="17"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.7"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                        <path d="M12 3 4 6v6c0 5 8 9 8 9s8-4 8-9V6z"/>

                        <path d="m9 12 2 2 4-4"/>

                    </svg>

                    Authorized administrators only

                </div>


                <!-- Developer Credit -->

                <div class="login-developer-credit">

                    <p>

                        UI customized by

                        <strong>Angelica Encye</strong>

                    </p>

                </div>

            </div>

        </section>

    </main>

</body>

</html>

<?php ob_end_flush(); ?>