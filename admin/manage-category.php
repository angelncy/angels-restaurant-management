
<?php
include('partials/menu.php');

/** @var mysqli $conn */
?>

<div class="main-content category-management-page">

    <div class="wrapper">

        <!-- Page Banner -->

        <section class="admin-page-banner">

            <span class="admin-banner-label">
                MENU MANAGEMENT
            </span>

            <h1>Manage Categories</h1>

            <p>
                Organize and manage your restaurant's food categories.
            </p>

        </section>

        <!-- Session Messages -->

        <?php

        if(isset($_SESSION['add']))
        {
            echo $_SESSION['add'];
            unset($_SESSION['add']);
        }

        if(isset($_SESSION['remove']))
        {
            echo $_SESSION['remove'];
            unset($_SESSION['remove']);
        }

        if(isset($_SESSION['delete']))
        {
            echo $_SESSION['delete'];
            unset($_SESSION['delete']);
        }

        if(isset($_SESSION['no-category-found']))
        {
            echo $_SESSION['no-category-found'];
            unset($_SESSION['no-category-found']);
        }

        if(isset($_SESSION['update']))
        {
            echo $_SESSION['update'];
            unset($_SESSION['update']);
        }

        if(isset($_SESSION['upload']))
        {
            echo $_SESSION['upload'];
            unset($_SESSION['upload']);
        }

        if(isset($_SESSION['failed-remove']))
        {
            echo $_SESSION['failed-remove'];
            unset($_SESSION['failed-remove']);
        }

        ?>

        <!-- Add Category Button -->

        <div class="admin-table-toolbar">

            <a href="<?php echo SITEURL; ?>admin/add-category.php"
               class="btn-primary admin-add-button">

                <svg xmlns="http://www.w3.org/2000/svg"
                     width="18"
                     height="18"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2"
                     stroke-linecap="round">

                    <path d="M12 5v14"/>
                    <path d="M5 12h14"/>

                </svg>

                Add Category

            </a>

        </div>

        <!-- Category Table -->

        <div class="admin-table-scroll">

            <table class="tbl-full">

                <tr>
                    <th>S.N</th>
                    <th>Title</th>
                    <th>Image</th>
                    <th>Featured</th>
                    <th>Active</th>
                    <th>Actions</th>
                </tr>

                <?php

                // Get all categories

                $sql = "SELECT * FROM tbl_category";

                $res = mysqli_query($conn, $sql);

                $count = mysqli_num_rows($res);

                $sn = 1;

                if($count > 0)
                {
                    while($row = mysqli_fetch_assoc($res))
                    {
                        $id = $row['id'];
                        $title = $row['title'];
                        $image_name = $row['image_name'];
                        $featured = $row['featured'];
                        $active = $row['active'];

                        ?>

                        <tr>

                            <!-- Serial Number -->

                            <td>
                                <?php echo $sn++; ?>.
                            </td>

                            <!-- Category Title -->

                            <td>
                                <?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?>
                            </td>

                            <!-- Category Image -->

                            <td>

                                <?php

                                if($image_name != "")
                                {
                                    ?>

                                    <img
                                        src="<?php echo SITEURL; ?>images/category/<?php echo htmlspecialchars($image_name, ENT_QUOTES, 'UTF-8'); ?>"
                                        width="150px"
                                        alt="<?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?>">

                                    <?php
                                }
                                else
                                {
                                    echo "<div class='error'>Image not Added.</div>";
                                }

                                ?>

                            </td>

                            <!-- Featured Status -->

                            <td>

                                <?php
                                if($featured == "Yes")
                                {
                                    ?>

                                    <span class="admin-status status-featured">

                                        <svg xmlns="http://www.w3.org/2000/svg"
                                             width="14"
                                             height="14"
                                             viewBox="0 0 24 24"
                                             fill="none"
                                             stroke="currentColor"
                                             stroke-width="2"
                                             stroke-linejoin="round">

                                            <path d="m12 3 2.8 5.7 6.2.9-4.5 4.4 1.1 6.2-5.6-2.9-5.6 2.9 1.1-6.2L3 9.6l6.2-.9L12 3z"/>

                                        </svg>

                                        Featured

                                    </span>

                                    <?php
                                }
                                else
                                {
                                    ?>

                                    <span class="admin-status status-neutral">
                                        Not Featured
                                    </span>

                                    <?php
                                }
                                ?>

                            </td>

                            <!-- Active Status -->

                            <td>

                                <?php
                                if($active == "Yes")
                                {
                                    ?>

                                    <span class="admin-status status-active">

                                        <span class="status-dot"></span>

                                        Active

                                    </span>

                                    <?php
                                }
                                else
                                {
                                    ?>

                                    <span class="admin-status status-inactive">

                                        <span class="status-dot"></span>

                                        Inactive

                                    </span>

                                    <?php
                                }
                                ?>

                            </td>

                            <!-- Action Buttons -->

                            <td>

                                <div class="admin-action-group">

                                    <!-- Update Category -->

                                    <a href="<?php echo SITEURL; ?>admin/update-category.php?id=<?php echo $id; ?>"
                                       class="admin-action action-update">

                                        <svg xmlns="http://www.w3.org/2000/svg"
                                             width="16"
                                             height="16"
                                             viewBox="0 0 24 24"
                                             fill="none"
                                             stroke="currentColor"
                                             stroke-width="1.8"
                                             stroke-linecap="round"
                                             stroke-linejoin="round">

                                            <path d="m16 3 5 5"/>
                                            <path d="M4 20l4-1 13-13-4-4L4 15z"/>

                                        </svg>

                                        Update

                                    </a>

                                    <!-- Delete Category -->

                                    <a href="<?php echo SITEURL; ?>admin/delete-category.php?id=<?php echo $id; ?>&amp;image_name=<?php echo rawurlencode($image_name); ?>"
                                       class="admin-action action-delete">

                                        <svg xmlns="http://www.w3.org/2000/svg"
                                             width="16"
                                             height="16"
                                             viewBox="0 0 24 24"
                                             fill="none"
                                             stroke="currentColor"
                                             stroke-width="1.8"
                                             stroke-linecap="round"
                                             stroke-linejoin="round">

                                            <path d="M3 6h18"/>
                                            <path d="M8 6V4h8v2"/>
                                            <path d="m5 6 1 14h12l1-14"/>
                                            <path d="M10 10v6"/>
                                            <path d="M14 10v6"/>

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
                        <td colspan="6">

                            <div class="error">
                                No category added.
                            </div>

                        </td>
                    </tr>

                    <?php
                }
                ?>

            </table>

        </div>

    </div>

</div>

<?php include('partials/footer.php'); ?>
