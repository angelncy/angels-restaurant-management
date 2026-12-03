
<?php
ob_start();
include('partials/menu.php');

/** @var mysqli $conn */
?>

<div class="main-content admin-form-page">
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

            <h1>Add Category</h1>

            <p>
                Create a new food category for your restaurant menu.
            </p>

        </section>

        <!-- Session Messages -->

        <?php
        if(isset($_SESSION['add']))
        {
            echo $_SESSION['add'];
            unset($_SESSION['add']);
        }

        if(isset($_SESSION['upload']))
        {
            echo $_SESSION['upload'];
            unset($_SESSION['upload']);
        }
        ?>

        <!-- Form Card -->

        <div class="admin-form-card">

            <div class="admin-form-heading">

                <h2>Category Information</h2>

                <p>Fill in the details for your new category.</p>

            </div>

            <form action="" method="POST" enctype="multipart/form-data">

                <!-- Category Title -->

                <div class="admin-form-field">

                    <label for="title">Category Title</label>

                    <input type="text"
                           id="title"
                           name="title"
                           placeholder="Enter category title"
                           class="admin-form-input">

                </div>

                <!-- Category Image -->

                <div class="admin-form-field">

                    <label for="image">Category Image</label>

                    <div class="admin-upload-box">

                        <svg width="34" height="34" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor"
                             stroke-width="1.5"
                             stroke-linecap="round"
                             stroke-linejoin="round">

                            <rect x="3" y="3" width="18" height="18" rx="3"/>
                            <circle cx="8.5" cy="8.5" r="1.5"/>
                            <path d="m21 15-5-5L5 21"/>

                        </svg>

                        <strong>Choose category image</strong>

                        <input type="file" id="image" name="image">

                        <small>Select an image for your food category.</small>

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
                                <input type="radio" name="featured" value="Yes">
                                <span>Yes</span>
                            </label>

                            <label class="admin-radio-option">
                                <input type="radio" name="featured" value="No">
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
                                <input type="radio" name="active" value="Yes">
                                <span>Yes</span>
                            </label>

                            <label class="admin-radio-option">
                                <input type="radio" name="active" value="No">
                                <span>No</span>
                            </label>

                        </div>

                    </div>

                </div>

                <!-- Form Actions -->

                <div class="admin-form-actions">

                    <a href="manage-category.php"
                       class="admin-cancel-button">
                        Cancel
                    </a>

                    <button type="submit"
                            name="submit"
                            value="Add Category"
                            class="admin-submit-button submit-add">

                        <svg width="18" height="18" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor"
                             stroke-width="2" stroke-linecap="round">
                            <path d="M12 5v14"/>
                            <path d="M5 12h14"/>
                        </svg>

                        Add Category

                    </button>

                </div>

            </form>

        </div>

        <?php

        // Process Add Category

        if(isset($_POST['submit']))
        {
            $title = $_POST['title'];

            if(isset($_POST['featured']))
            {
                $featured = $_POST['featured'];
            }
            else
            {
                $featured = "No";
            }

            if(isset($_POST['active']))
            {
                $active = $_POST['active'];
            }
            else
            {
                $active = "No";
            }

            // Image Upload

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

                        header('location:'.SITEURL.'admin/add-category.php');
                        exit;
                    }
                }
            }
            else
            {
                $image_name = "";
            }

            // Insert Category

            $sql = "INSERT INTO tbl_category SET
                title='$title',
                image_name='$image_name',
                featured='$featured',
                active='$active'
            ";

            $res = mysqli_query($conn, $sql);

            if($res == true)
            {
                $_SESSION['add'] =
                    "<div class='success'>Category Added Successfully.</div>";

                header('location:'.SITEURL.'admin/manage-category.php');
                exit;
            }
            else
            {
                $_SESSION['add'] =
                    "<div class='error'>Failed to Add Category.</div>";

                header('location:'.SITEURL.'admin/manage-category.php');
                exit;
            }
        }

        ?>

    </div>
</div>

<?php include('partials/footer.php'); ?>
<?php ob_end_flush(); ?>
