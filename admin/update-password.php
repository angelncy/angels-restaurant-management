<?php
ob_start();
include('partials/menu.php');

/** @var mysqli $conn */

if(!isset($_GET['id']))
{
    header('location:'.SITEURL.'admin/manage-admin.php');
    exit;
}

$id = (int) $_GET['id'];

if(isset($_POST['submit']))
{
    $current_password = md5($_POST['current_password']);
    $new_password = md5($_POST['new_password']);
    $confirm_password = md5($_POST['confirm_password']);

    $sql = "SELECT * FROM tbl_admin
            WHERE id=$id
            AND password='$current_password'";

    $res = mysqli_query($conn, $sql);

    if($res && mysqli_num_rows($res) == 1)
    {
        if($new_password == $confirm_password)
        {
            $sql2 = "UPDATE tbl_admin SET
                password='$new_password'
                WHERE id=$id
            ";

            $res2 = mysqli_query($conn, $sql2);

            if($res2 == true)
            {
                $_SESSION['change-pswd'] =
                    "<div class='success'>Password Changed Successfully.</div>";
            }
            else
            {
                $_SESSION['change-pswd'] =
                    "<div class='error'>Failed to Change Password.</div>";
            }
        }
        else
        {
            $_SESSION['pswd-not-match'] =
                "<div class='error'>Passwords did not match.</div>";
        }
    }
    else
    {
        $_SESSION['user-not-found'] =
            "<div class='error'>Current password is incorrect or admin was not found.</div>";
    }

    header('location:'.SITEURL.'admin/manage-admin.php');
    exit;
}
?>

<div class="main-content admin-form-page">

    <div class="wrapper">

        <a href="manage-admin.php" class="admin-back-link">
            &larr; Back to Manage Admins
        </a>

        <section class="admin-page-banner">

            <span class="admin-banner-label">
                ACCOUNT SECURITY
            </span>

            <h1>Change Password</h1>

            <p>Update your administrator account password.</p>

        </section>

        <div class="admin-form-card admin-account-card">

            <div class="admin-form-heading">

                <h2>Password Settings</h2>

                <p>Enter your current password and choose a new password.</p>

            </div>

            <div class="admin-security-notice">

                <svg width="28" height="28"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.7"
                     stroke-linecap="round"
                     stroke-linejoin="round">

                    <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11"/>
                    <path d="m9 12 2 2 4-4"/>

                </svg>

                <div>

                    <strong>Keep your account secure</strong>

                    <p>Use a strong and unique password for your account.</p>

                </div>

            </div>

            <form action="" method="POST">

                <div class="admin-form-field">

                    <label for="current_password">
                        Current Password
                    </label>

                    <div class="admin-password-field">

                        <input type="password"
                               id="current_password"
                               name="current_password"
                               placeholder="Enter current password"
                               class="admin-form-input"
                               autocomplete="current-password"
                               required>

                        <button type="button"
                                class="password-toggle"
                                onclick="toggleAdminPassword('current_password', this)">
                            Show
                        </button>

                    </div>

                </div>

                <div class="admin-form-field">

                    <label for="new_password">
                        New Password
                    </label>

                    <div class="admin-password-field">

                        <input type="password"
                               id="new_password"
                               name="new_password"
                               placeholder="Enter new password"
                               class="admin-form-input"
                               autocomplete="new-password"
                               required>

                        <button type="button"
                                class="password-toggle"
                                onclick="toggleAdminPassword('new_password', this)">
                            Show
                        </button>

                    </div>

                </div>

                <div class="admin-form-field">

                    <label for="confirm_password">
                        Confirm Password
                    </label>

                    <div class="admin-password-field">

                        <input type="password"
                               id="confirm_password"
                               name="confirm_password"
                               placeholder="Confirm new password"
                               class="admin-form-input"
                               autocomplete="new-password"
                               required>

                        <button type="button"
                                class="password-toggle"
                                onclick="toggleAdminPassword('confirm_password', this)">
                            Show
                        </button>

                    </div>

                </div>

                <input type="hidden"
                       name="id"
                       value="<?php echo $id; ?>">

                <div class="admin-form-actions">

                    <a href="manage-admin.php"
                       class="admin-cancel-button">
                        Cancel
                    </a>

                    <button type="submit"
                            name="submit"
                            value="Change Password"
                            class="admin-submit-button submit-update">

                        <svg width="18" height="18"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.8"
                             stroke-linecap="round"
                             stroke-linejoin="round">

                            <circle cx="7.5" cy="15.5" r="5.5"/>
                            <path d="m21 2-9.6 9.6"/>
                            <path d="m15.5 7.5 3 3L22 7l-3-3"/>

                        </svg>

                        Change Password

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<script>
function toggleAdminPassword(id, button)
{
    const input = document.getElementById(id);

    if(input.type === "password")
    {
        input.type = "text";
        button.textContent = "Hide";
    }
    else
    {
        input.type = "password";
        button.textContent = "Show";
    }
}
</script>

<?php include('partials/footer.php'); ?>
<?php ob_end_flush(); ?>