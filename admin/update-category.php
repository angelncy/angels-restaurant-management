
<?php
ob_start();
include('partials/menu.php');

/** @var mysqli $conn */

// Get Category Information

if(isset($_GET['id']))
{
    $id = (int) $_GET['id'];

    $sql = "SELECT * FROM tbl_category WHERE id=$id";

    $res = mysqli_query($conn, $sql);

    $count = mysqli_num_rows($res);

    if($count == 1)
    {
        $row = mysqli_fetch_assoc($res);

        $title = $row['title'];
        $current_image = $row['image_name'];
        $featured = $row['featured'];
        $active = $row['active'];
    }
    else
    {
        $_SESSION['no-category-found'] =
            "<div class='error'>Category not Found.</div>";

        header('location:'.SITEURL.'admin/manage-category.php');
        exit;
    }
}
else
{
    header('location:'.SITEURL.'admin/manage-category.php');
    exit;
}
?>

<div class="main-content admin-form-page category-edit-page">

    <div class="wrapper">

        <!-- Back Navigation -->

        <a href="manage-category.php" class="admin-back-link">

            <svg width="17" height="17" viewBox="0 0 24 24"
                 fill="none" stroke="currentColor" stroke-width="2"
                 stroke-linecap="round" stroke-linejoin="round">
                <path d="m12 19-7-7 7-7"/>
                <path d="M19 12H5"/>
            </svg>

            Back to Manage Categories

        </a>

        <!-- Page Banner -->

        <section class="admin-page-banner">

            <span class="admin-banner-label">
                MENU MANAGEMENT
            </span>

            <h1>Update Category</h1>

            <p>
                Edit and manage your existing food category information.
            </p>

        </section>

        <!-- Form Card -->

        <div class="admin-form-card">

            <div class="admin-form-heading">

                <h2>Category Information</h2>

                <p>
                    Update the details of your selected category.
                </p>

            </div>

            <form action="" method="POST" enctype="multipart/form-data">

                <!-- Category Title -->

                <div class="admin-form-field">

                    <label for="title">Category Title</label>

                    <input type="text"
                           id="title"
                           name="title"
                           value="<?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?>"
                           class="admin-form-input">

                </div>

                <!-- Image Section -->

                <div class="admin-form-grid">

                    <!-- Current Image -->

                    <div class="admin-form-field">

                        <label>Current Image</label>

                        <div class="admin-current-image">

                            <?php
                            if($current_image != "")
                            {
                                ?>

                                <img src="<?php echo SITEURL; ?>images/category/<?php echo rawurlencode($current_image); ?>"
                                     alt="<?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?>">

                                <?php
                            }
                            else
                            {
                                ?>

                                <div class="admin-no-image">

                                    <svg width="32" height="32"
                                         viewBox="0 0 24 24"
                                         fill="none"
                                         stroke="currentColor"
                                         stroke-width="1.5">

                                        <rect x="3" y="3"
                                              width="18" height="18"
                                              rx="3"/>

                                        <path d="m21 15-5-5L5 21"/>

                                    </svg>

                                    <span>No image available</span>

                                </div>

                                <?php
                            }
                            ?>

                        </div>

                    </div>

                    <!-- New Image -->

                    <div class="admin-form-field">

                        <label for="image">New Image</label>

                        <div class="admin-upload-box">

                            <svg width="34" height="34"
                                 viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.5"
                                 stroke-linecap="round"
                                 stroke-linejoin="round">

                                <rect x="3" y="3"
                                      width="18" height="18" rx="3"/>

                                <circle cx="8.5" cy="8.5" r="1.5"/>

                                <path d="m21 15-5-5L5 21"/>

                            </svg>

                            <strong>Choose new image</strong>

                            <input type="file" id="image" name="image">

                            <small>
                                Leave empty to keep the current image.
                            </small>

                        </div>

                    </div>

                </div>

                <!-- Status Settings -->

                <div class="admin-form-grid">

                    <!-- Featured -->

                    <div class="admin-option-card">

                        <h3>Featured Category</h3>

                        <p>Set the featured status of this category.</p>

                        <div class="admin-radio-group">

                            <label class="admin-radio-option">

                                <input type="radio"
                                       name="featured"
                                       value="Yes"
                                       <?php if($featured == "Yes") echo "checked"; ?>>

                                <span>Yes</span>

                            </label>

                            <label class="admin-radio-option">

                                <input type="radio"
                                       name="featured"
                                       value="No"
                                       <?php if($featured == "No") echo "checked"; ?>>

                                <span>No</span>

                            </label>

                        </div>

                    </div>

                    <!-- Active -->

                    <div class="admin-option-card">

                        <h3>Active Status</h3>

                        <p>Set the availability of this category.</p>

                        <div class="admin-radio-group">

                            <label class="admin-radio-option">

                                <input type="radio"
                                       name="active"
                                       value="Yes"
                                       <?php if($active == "Yes") echo "checked"; ?>>

                                <span>Yes</span>

                            </label>

                            <label class="admin-radio-option">

                                <input type="radio"
                                       name="active"
                                       value="No"
                                       <?php if($active == "No") echo "checked"; ?>>

                                <span>No</span>

                            </label>

                        </div>

                    </div>

                </div>

                <!-- Hidden Fields -->

                <input type="hidden"
                       name="current_image"
                       value="<?php echo htmlspecialchars($current_image, ENT_QUOTES, 'UTF-8'); ?>">

                <input type="hidden"
                       name="id"
                       value="<?php echo $id; ?>">

                <!-- Form Actions -->

                <div class="admin-form-actions">

                    <a href="manage-category.php"
                       class="admin-cancel-button">
                        Cancel
                    </a>

                    <button type="submit"
                            name="submit"
                            value="Update Category"
                            class="admin-submit-button submit-update">

                        <svg width="17" height="17"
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

                        Update Category

                    </button>

                </div>

            </form>

        </div>

        <?php

        // Process Update Category

        if(isset($_POST['submit']))
        {
            $id = (int) $_POST['id'];
            $title = $_POST['title'];
            $current_image = $_POST['current_image'];
            $featured = $_POST['featured'];
            $active = $_POST['active'];

            // Update Image

            if(isset($_FILES['image']['name']))
            {
                $image_name = $_FILES['image']['name'];

                if($image_name != "")
                {
                    $ext = pathinfo($image_name, PATHINFO_EXTENSION);

                    $image_name = "Food_Category_".rand(0, 999).'.'.$ext;

                    $source_path = $_FILES['image']['tmp_name'];

                    $destination_path = "../images/category/".$image_name;

                    $upload = move_uploaded_file(
                        $source_path,
                        $destination_path
                    );

                    if($upload == false)
                    {
                        $_SESSION['upload'] =
                            "<div class='error'>Failed to upload image.</div>";

                        header('location:'.SITEURL.'admin/manage-category.php');
                        exit;
                    }

                    // Remove Previous Image

                    if($current_image != "")
                    {
                        $remove_path =
                            "../images/category/".$current_image;

                        $remove = unlink($remove_path);

                        if($remove == false)
                        {
                            $_SESSION['failed-remove'] =
                                "<div class='error'>Failed to remove current image.</div>";

                            header('location:'.SITEURL.'admin/manage-category.php');
                            exit;
                        }
                    }
                }
                else
                {
                    $image_name = $current_image;
                }
            }
            else
            {
                $image_name = $current_image;
            }

            // Update Database

            $sql2 = "UPDATE tbl_category SET
                title='$title',
                image_name='$image_name',
                featured='$featured',
                active='$active'
                WHERE id=$id
            ";

            $res2 = mysqli_query($conn, $sql2);

            if($res2 == true)
            {
                $_SESSION['update'] =
                    "<div class='success'>Category Updated Successfully.</div>";

                header('location:'.SITEURL.'admin/manage-category.php');
                exit;
            }
            else
            {
                $_SESSION['update'] =
                    "<div class='error'>Failed to Update Category.</div>";

                header('location:'.SITEURL.'admin/manage-category.php');
                exit;
            }
        }

        ?>

    </div>

</div>

<?php include('partials/footer.php'); ?>
<?php ob_end_flush(); ?>
