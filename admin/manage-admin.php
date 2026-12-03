<?php
include('partials/menu.php');

/** @var mysqli $conn */
?>

<div class="main-content manage-admin-page">

    <div class="wrapper">

        <!-- Page Banner -->
        <section class="admin-page-banner">

            <span class="admin-banner-label">
                USER MANAGEMENT
            </span>

            <h1>Manage Admins</h1>

            <p>
                Manage administrator accounts and account settings.
            </p>

        </section>

        <!-- Session Messages -->
        <?php
        $messages = [
            'add',
            'delete',
            'update',
            'user-not-found',
            'pswd-not-match',
            'change-pswd'
        ];

        foreach($messages as $message)
        {
            if(isset($_SESSION[$message]))
            {
                echo $_SESSION[$message];
                unset($_SESSION[$message]);
            }
        }
        ?>
        <!-- Add Admin Button -->

        <div class="admin-list-toolbar">

            <a href="<?php echo SITEURL; ?>admin/add-admin.php"
            class="admin-list-add">

                <svg width="18" height="18"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round">

                    <path d="M12 5v14M5 12h14"/>

                </svg>

                Add Admin

            </a>

        </div>

        <!-- Table Card -->

        <div class="admin-list-card">

            <div class="admin-table-responsive">

                <table class="admin-list-table">

                    <thead>

                        <tr>
                            <th>S.N.</th>
                            <th>Full Name</th>
                            <th>Username</th>
                            <th>Actions</th>
                        </tr>

                    </thead>

                    <tbody>

                    <?php
                    $sql = "SELECT * FROM tbl_admin";

                    $res = mysqli_query($conn, $sql);

                    $sn = 1;

                    if($res && mysqli_num_rows($res) > 0)
                    {
                        while($row = mysqli_fetch_assoc($res))
                        {
                            $id = (int) $row['id'];
                            $full_name = $row['full_name'];
                            $username = $row['username'];
                    ?>

                        <tr>

                            <td>
                                <?php echo $sn++; ?>
                            </td>

                            <!-- Full Name -->
                            <td>

                                <div class="admin-table-profile">

                                    <div class="admin-table-avatar">

                                        <svg width="20" height="20"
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

                                    <strong>
                                        <?php echo htmlspecialchars($full_name, ENT_QUOTES, 'UTF-8'); ?>
                                    </strong>

                                </div>

                            </td>

                            <!-- Username -->
                            <td>

                                <span class="admin-username">

                                    <?php echo htmlspecialchars($username, ENT_QUOTES, 'UTF-8'); ?>

                                </span>

                            </td>

                            <!-- Actions -->
                            <td>

                                <div class="admin-table-actions">

                                    <!-- Update Admin -->
                                    <a href="<?php echo SITEURL; ?>admin/update-admin.php?id=<?php echo $id; ?>"
                                       class="admin-action action-update">

                                        <svg width="15" height="15"
                                             viewBox="0 0 24 24"
                                             fill="none"
                                             stroke="currentColor"
                                             stroke-width="1.8"
                                             stroke-linecap="round"
                                             stroke-linejoin="round">

                                            <path d="m16 3 5 5-13 13H3v-5L16 3z"/>
                                            <path d="m13 6 5 5"/>

                                        </svg>

                                        Update

                                    </a>

                                    <!-- Change Password -->
                                    <a href="<?php echo SITEURL; ?>admin/update-password.php?id=<?php echo $id; ?>"
                                       class="admin-action action-password">

                                        <svg width="15" height="15"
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

                                        Password

                                    </a>

                                    <!-- Delete Admin -->
                                    <a href="<?php echo SITEURL; ?>admin/delete-admin.php?id=<?php echo $id; ?>"
                                       class="admin-action action-delete">

                                        <svg width="15" height="15"
                                             viewBox="0 0 24 24"
                                             fill="none"
                                             stroke="currentColor"
                                             stroke-width="1.8"
                                             stroke-linecap="round"
                                             stroke-linejoin="round">

                                            <path d="M3 6h18"/>
                                            <path d="M19 6l-1 15H6L5 6"/>
                                            <path d="M9 6V3h6v3"/>
                                            <path d="M10 10v7M14 10v7"/>

                                        </svg>

                                        Delete

                                    </a>

                                </div>

                            </td>

                        </tr>

                    <?php
                        }
                    }
                    else
                    {
                    ?>

                        <tr>

                            <td colspan="4" class="admin-empty-state">

                                No administrators found.

                            </td>

                        </tr>

                    <?php
                    }
                    ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

<?php include('partials/footer.php'); ?>