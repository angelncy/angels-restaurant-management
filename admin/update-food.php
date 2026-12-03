
<?php
include('partials/menu.php');

/** @var mysqli $conn */
?>

<div class="main-content food-form-page">
    <div class="wrapper">

        <?php
            // Get existing food details
            if(isset($_GET['id']))
            {
                $id = (int) $_GET['id'];

                $sql2 = "SELECT * FROM tbl_food WHERE id=$id";

                $res2 = mysqli_query($conn, $sql2);

                $row2 = mysqli_fetch_assoc($res2);

                if(!$row2)
                {
                    header('location:'.SITEURL.'admin/manage-food.php');
                    exit;
                }

                $title = $row2['title'];
                $description = $row2['description'];
                $price = $row2['price'];
                $current_image = $row2['image_name'];
                $current_category = $row2['category_id'];
                $featured = $row2['featured'];
                $active = $row2['active'];
            }
            else
            {
                header('location:'.SITEURL.'admin/manage-food.php');
                exit;
            }
        ?>

        <!-- Back Button -->
        <a href="<?php echo SITEURL; ?>admin/manage-food.php"
           class="food-form-back">
            <span>&larr;</span>
            Back to Manage Foods
        </a>

        <!-- Page Banner -->
        <section class="food-page-banner">

            <span class="food-banner-label">
                MENU MANAGEMENT
            </span>

            <h1>Update Food</h1>

            <p>
                Edit and update your existing food item.
            </p>

        </section>

        <!-- Update Food Form -->
        <form action="" method="POST"
              enctype="multipart/form-data"
              class="food-form-card">

            <!-- Form Heading -->
            <div class="food-form-heading">
                <h2>Food Information</h2>
                <p>Update the details of your food item below.</p>
            </div>

            <!-- Food Title -->
            <div class="food-form-group">

                <label for="food-title">Food Title</label>

                <input type="text"
                       id="food-title"
                       name="title"
                       value="<?php echo htmlspecialchars($title); ?>">

            </div>

            <!-- Description -->
            <div class="food-form-group">

                <label for="food-description">Description</label>

                <textarea
                    id="food-description"
                    name="description"
                    rows="4"><?php echo htmlspecialchars($description); ?></textarea>

            </div>

            <!-- Price and Category -->
            <div class="food-form-grid">

                <div class="food-form-group">

                    <label for="food-price">Price (RM)</label>

                    <div class="food-price-input">

                        <span>RM</span>

                        <input type="number"
                               name="price"
                               id="food-price"
                               step="0.01"
                               value="<?php echo htmlspecialchars($price); ?>">

                    </div>

                </div>

                <div class="food-form-group">

                    <label for="food-category">Category</label>

                    <select name="category" id="food-category">

                        <?php
                            $sql = "SELECT * FROM tbl_category
                                    WHERE active='Yes'";

                            $res = mysqli_query($conn, $sql);

                            $count = mysqli_num_rows($res);

                            if($count > 0)
                            {
                                while($row = mysqli_fetch_assoc($res))
                                {
                                    $category_title = $row['title'];
                                    $category_id = $row['id'];
                        ?>

                        <option
                            value="<?php echo $category_id; ?>"
                            <?php
                                if($current_category == $category_id)
                                {
                                    echo "selected";
                                }
                            ?>
                        >
                            <?php echo htmlspecialchars($category_title); ?>
                        </option>

                        <?php
                                }
                            }
                            else
                            {
                        ?>

                        <option value="0">
                            Category Not Available
                        </option>

                        <?php
                            }
                        ?>

                    </select>

                </div>

            </div>

            <!-- Current Image -->
            <div class="food-form-group">

                <label>Current Image</label>

                <div class="food-current-image">

                    <?php
                        if($current_image != "")
                        {
                    ?>

                    <img
                        src="<?php echo SITEURL; ?>images/food/<?php echo rawurlencode($current_image); ?>"
                        alt="<?php echo htmlspecialchars($title); ?>"
                    >

                    <div class="food-current-image-info">

                        <h4>Existing Food Image</h4>

                        <p>
                            This image will be retained unless
                            you upload a new one.
                        </p>

                    </div>

                    <?php
                        }
                        else
                        {
                    ?>

                    <div class="food-current-image-info">

                        <h4>No Image Available</h4>

                        <p>You can upload a new image below.</p>

                    </div>

                    <?php
                        }
                    ?>

                </div>

            </div>

            <!-- New Image -->
            <div class="food-form-group">

                <label for="food-image">
                    New Image <span class="food-optional">(Optional)</span>
                </label>

                <div class="food-upload-box">

                    <svg width="32" height="32"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.5"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                        <rect x="3" y="3" width="18" height="18" rx="3"/>
                        <circle cx="8.5" cy="8.5" r="1.5"/>
                        <path d="m21 15-5-5L5 21"/>

                    </svg>

                    <h4>Replace Food Image</h4>

                    <p>Leave empty to keep the current image.</p>

                    <input type="file"
                           name="image"
                           id="food-image">

                </div>

            </div>

            <!-- Status Settings -->
            <div class="food-form-grid">

                <!-- Featured -->
                <div class="food-option-card">

                    <div class="food-option-heading">

                        <svg width="19" height="19"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.8"
                             stroke-linejoin="round">

                            <path d="m12 3 2.8 5.7 6.2.9-4.5 4.4 1.1 6.2-5.6-3-5.6 3 1.1-6.2L3 9.6l6.2-.9L12 3z"/>

                        </svg>

                        <h4>Featured</h4>

                    </div>

                    <p>Feature this food item on the menu.</p>

                    <div class="food-radio-group">

                        <label class="food-radio-option">

                            <input type="radio"
                                   name="featured"
                                   value="Yes"
                                   <?php if($featured == "Yes"){ echo "checked"; } ?>>

                            Yes

                        </label>

                        <label class="food-radio-option">

                            <input type="radio"
                                   name="featured"
                                   value="No"
                                   <?php if($featured == "No"){ echo "checked"; } ?>>

                            No

                        </label>

                    </div>

                </div>

                <!-- Active -->
                <div class="food-option-card">

                    <div class="food-option-heading active-heading">

                        <svg width="19" height="19"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.8"
                             stroke-linecap="round"
                             stroke-linejoin="round">

                            <circle cx="12" cy="12" r="9"/>
                            <path d="m8 12 3 3 5-6"/>

                        </svg>

                        <h4>Active</h4>

                    </div>

                    <p>Set the availability of this food item.</p>

                    <div class="food-radio-group">

                        <label class="food-radio-option">

                            <input type="radio"
                                   name="active"
                                   value="Yes"
                                   <?php if($active == "Yes"){ echo "checked"; } ?>>

                            Yes

                        </label>

                        <label class="food-radio-option">

                            <input type="radio"
                                   name="active"
                                   value="No"
                                   <?php if($active == "No"){ echo "checked"; } ?>>

                            No

                        </label>

                    </div>

                </div>

            </div>

            <!-- Hidden Inputs -->
            <input type="hidden"
                   name="id"
                   value="<?php echo $id; ?>">

            <input type="hidden"
                   name="current_image"
                   value="<?php echo htmlspecialchars($current_image); ?>">

            <!-- Form Actions -->
            <div class="food-form-actions">

                <button type="submit"
                        name="submit"
                        value="Update Food"
                        class="food-submit-btn">

                    <svg width="18" height="18"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.8"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h12l4 4v12a2 2 0 0 1-2 2z"/>
                        <path d="M7 3v6h10V3"/>
                        <path d="M7 21v-8h10v8"/>

                    </svg>

                    Update Food

                </button>

                <a href="<?php echo SITEURL; ?>admin/manage-food.php"
                   class="food-cancel-btn">

                    Cancel

                </a>

            </div>

        </form>


        <?php

            if(isset ($_POST['submit']))
            {
                //echo "Clicked";
                //1.Get all the values from our form
                $id = $_POST['id'];
                $title = $_POST['title'];
                $description = $_POST['description'];
                $price = $_POST['price'];
                $current_image = $_POST['current_image'];
                $category = $_POST['category'];
                $featured = $_POST['featured'];
                $active = $_POST['active'];

                //2.Upload the image if selected
                //Check whether the image is selected or not
                if(isset($_FILES['image']['name']))
                {
                    //Get the Details
                    $image_name = $_FILES['image']['name'];

                    //Check whether the image is available or not
                    if($image_name != "")
                    {
                        //Image available
                        //A.Uploading the new image
                        

                        //Auto rename our image
                        //Get the extension of our image (jpg, ong, gif, etc) e.g "food.jpg"
                        $img_parts = explode('.', $image_name);
                        $ext = end($img_parts);


                        //Rename the image
                        $image_name = "Food_Name_".rand(0000, 9999).'.'.$ext; //e.g Food_Category_834.jpg

                        $src_path = $_FILES['image']['tmp_name'];

                        $dest_path = "../images/food/".$image_name;

                        //Finally upload the image
                        $upload = move_uploaded_file($src_path, $dest_path);

                        //Check whether the image is uploaded or not
                        //And if the image is not uploaded then we will stop the process and redirect with error message
                        if($upload == false)
                        {
                            //Set message
                            $_SESSION['upload'] = "<div class='error'>Failed to upload image. </div>";
                            //Redirect to manage food page
                            header('location:'.SITEURL.'admin/manage-food.php');

                            //Stop the process
                            die();

                        }

                        //B. Remove the current image if available
                        if($current_image!="")
                        {
                                $remove_path = "../images/food/".$current_image;

                                if(file_exists($remove_path))
                                {
                                    $remove = unlink($remove_path);

                                    //Check whether the image is removed or not
                                    //If failed to remove the display message and stop the process
                                    if($remove==false)
                                    {
                                        //Failed to remove image
                                        $_SESSION['remove-failed'] = "<div class='error'>Failed to remove current image.</div>";
                                        header('location:'.SITEURL.'admin/manage-food.php');
                                        die(); //Stop the process
                                    }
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

                //3.Update the database
                $sql3 = "UPDATE tbl_food SET
                    title = '$title',
                    description = '$description',
                    price = $price,
                    image_name = '$image_name',
                    category_id = $category,
                    featured = '$featured',
                    active = '$active'
                    WHERE id=$id
                ";

                //Execute the query
                $res3 = mysqli_query($conn, $sql3);

                //4.Redirect to manage food with message
                //Check whether its executed or not
                if($res3==true)
                {
                    //Food updated
                    $_SESSION['update'] = "<div class='success'> Food Updated Successfully.</div>";
                    header('location:'.SITEURL.'admin/manage-food.php');
                }
                else
                {
                    //Failed to save food
                    $_SESSION['update'] = "<div class='error'>Failed to Update Food.</div>";
                    header('location:'.SITEURL.'admin/manage-food.php');
                }

            }

        ?>

    </div>
</div>

<?php include('partials/footer.php'); ?>