<?php
ob_start();

include('partials/menu.php');

/** @var mysqli $conn */

// Process Add Admin
if(isset($_POST['submit']))
{
    $full_name = trim($_POST['full_name']);
    $username = trim($_POST['username']);
    $password = md5($_POST['password']);

    // Insert administrator into database
    $sql = "INSERT INTO tbl_admin
            (full_name, username, password)
            VALUES (?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "sss",
        $full_name,
        $username,
        $password
    );

    $res = mysqli_stmt_execute($stmt);

    if($res)
    {
        $_SESSION['add'] =
            "<div class='success'>
                Admin Added Successfully.
            </div>";
    }
    else
    {
        $_SESSION['add'] =
            "<div class='error'>
                Failed to Add Admin.
            </div>";
    }

    mysqli_stmt_close($stmt);

    header('location:'.SITEURL.'admin/manage-admin.php');
    exit;
}
?>

<div class="main-content food-form-page">

    <div class="wrapper">

        <!-- Back Button -->

        <a href="<?php echo SITEURL; ?>admin/manage-admin.php"
           class="food-form-back">

            <span>&larr;</span>

            Back to Manage Admins

        </a>


        <!-- Page Banner -->

        <section class="food-page-banner">

            <span class="food-banner-label">

                USER MANAGEMENT

            </span>

            <h1>Add Admin</h1>

            <p>
                Create a new administrator account
                for your restaurant.
            </p>

        </section>


        <!-- Session Messages -->

        <?php
            if(isset($_SESSION['add']))
            {
                echo $_SESSION['add'];
                unset($_SESSION['add']);
            }
        ?>


        <!-- Add Admin Form -->

        <form action=""
              method="POST"
              class="food-form-card">


            <!-- Form Heading -->

            <div class="food-form-heading">

                <h2>Administrator Information</h2>

                <p>
                    Enter the account details for
                    the new administrator below.
                </p>

            </div>


            <!-- Administrator Profile -->

            <div class="admin-profile-preview">

                <div class="admin-profile-icon">

                    <svg width="26"
                         height="26"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.7"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                        <circle cx="9" cy="8" r="4"/>

                        <path d="M2 21v-2a7 7 0 0 1 7-7"/>

                        <path d="M19 8v6"/>

                        <path d="M16 11h6"/>

                    </svg>

                </div>

                <div>

                    <strong>New Administrator</strong>

                    <p>
                        Create an account to manage
                        restaurant operations.
                    </p>

                </div>

            </div>


            <!-- Full Name -->

            <div class="food-form-group">

                <label for="full-name">

                    Full Name

                </label>

                <input type="text"
                       name="full_name"
                       id="full-name"
                       placeholder="e.g. Sarah Williams"
                       autocomplete="name"
                       required>

            </div>


            <!-- Username -->

            <div class="food-form-group">

                <label for="username">

                    Username

                </label>

                <input type="text"
                       name="username"
                       id="username"
                       placeholder="Enter a username"
                       autocomplete="username"
                       required>

            </div>


            <!-- Password -->

            <div class="food-form-group">

                <label for="password">

                    Password

                </label>

                <input type="password"
                       name="password"
                       id="password"
                       class="admin-password-input"
                       placeholder="Enter a password"
                       autocomplete="new-password"
                       required>

                <span class="admin-field-hint">

                    Choose a strong password for
                    the administrator account.

                </span>

            </div>


            <!-- Form Actions -->

            <div class="food-form-actions">

                <button type="submit"
                        name="submit"
                        value="Add Admin"
                        class="food-submit-btn">

                    <svg width="18"
                         height="18"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round">

                        <path d="M12 5v14M5 12h14"/>

                    </svg>

                    Add Admin

                </button>


                <a href="<?php echo SITEURL; ?>admin/manage-admin.php"
                   class="food-cancel-btn">

                    Cancel

                </a>

            </div>

        </form>

    </div>

</div>

<?php include('partials/footer.php'); ?>

<?php ob_end_flush(); ?>