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

$sql = "SELECT * FROM tbl_admin WHERE id=$id";
$res = mysqli_query($conn, $sql);

if(!$res || mysqli_num_rows($res) != 1)
{
    header('location:'.SITEURL.'admin/manage-admin.php');
    exit;
}

$row = mysqli_fetch_assoc($res);

$full_name = $row['full_name'];
$username = $row['username'];

if(isset($_POST['submit']))
{
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);

    $sql = "UPDATE tbl_admin SET
        full_name='$full_name',
        username='$username'
        WHERE id=$id
    ";

    $res = mysqli_query($conn, $sql);

    if($res == true)
    {
        $_SESSION['update'] =
            "<div class='success'>Admin Updated Successfully.</div>";
    }
    else
    {
        $_SESSION['update'] =
            "<div class='error'>Failed to Update Admin.</div>";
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
                USER MANAGEMENT
            </span>

            <h1>Update Admin</h1>

            <p>Edit and manage existing administrator information.</p>

        </section>

        <div class="admin-form-card admin-account-card">

            <div class="admin-form-heading">

                <h2>Admin Information</h2>

                <p>Update the details of your selected administrator.</p>

            </div>

            <div class="admin-profile-preview">

                <div class="admin-profile-icon">

                    <svg width="26" height="26"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.7"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                        <circle cx="12" cy="8" r="4"/>
                        <path d="M4 21v-2a8 8 0 0 1 16 0v2"/>

                    </svg>

                </div>

                <div>

                    <strong>
                        <?php echo htmlspecialchars($full_name, ENT_QUOTES, 'UTF-8'); ?>
                    </strong>

                    <p>Administrator Account</p>

                </div>

            </div>

            <form action="" method="POST">

                <div class="admin-form-field">

                    <label for="full_name">Full Name</label>

                    <input type="text"
                           id="full_name"
                           name="full_name"
                           value="<?php echo htmlspecialchars($full_name, ENT_QUOTES, 'UTF-8'); ?>"
                           class="admin-form-input"
                           required>

                </div>

                <div class="admin-form-field">

                    <label for="username">Username</label>

                    <input type="text"
                           id="username"
                           name="username"
                           value="<?php echo htmlspecialchars($username, ENT_QUOTES, 'UTF-8'); ?>"
                           class="admin-form-input"
                           required>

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
                            value="Update Admin"
                            class="admin-submit-button submit-update">

                        <svg width="18" height="18"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.8"
                             stroke-linecap="round"
                             stroke-linejoin="round">

                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h12l4 4v12a2 2 0 0 1-2 2z"/>
                            <path d="M17 21v-8H7v8"/>
                            <path d="M7 3v5h10"/>

                        </svg>

                        Update Admin

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<?php include('partials/footer.php'); ?>
<?php ob_end_flush(); ?>