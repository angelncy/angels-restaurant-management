<?php
ob_start();
include('partials/menu.php');

/** @var mysqli $conn */

// Process Add Food
if(isset($_POST['submit']))
{
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $price = (float) $_POST['price'];
    $category = (int) $_POST['category'];

    $featured = ($_POST['featured'] ?? 'No') === 'Yes' ? 'Yes' : 'No';
    $active = ($_POST['active'] ?? 'No') === 'Yes' ? 'Yes' : 'No';

    $image_name = "";
    $dst = "";

    // Upload food image
    if(!empty($_FILES['image']['name']))
    {
        $ext = strtolower(pathinfo(
            $_FILES['image']['name'],
            PATHINFO_EXTENSION
        ));

        $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

        if(!in_array($ext, $allowed) ||
           !is_uploaded_file($_FILES['image']['tmp_name']) ||
           !getimagesize($_FILES['image']['tmp_name']))
        {
            $_SESSION['upload'] =
                "<div class='error'>Invalid image file.</div>";

            header('location:'.SITEURL.'admin/add-food.php');
            exit;
        }

        $image_name = "Food-Name-".bin2hex(random_bytes(8)).".".$ext;

        $src = $_FILES['image']['tmp_name'];
        $dst = "../images/food/".$image_name;

        $upload = move_uploaded_file($src, $dst);

        if(!$upload)
        {
            $_SESSION['upload'] =
                "<div class='error'>Failed to Upload Image.</div>";

            header('location:'.SITEURL.'admin/add-food.php');
            exit;
        }
    }

    // Insert food into database
    $sql2 = "INSERT INTO tbl_food
            (title, description, price, image_name,
             category_id, featured, active)
            VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql2);

    mysqli_stmt_bind_param(
        $stmt,
        "ssdsiss",
        $title,
        $description,
        $price,
        $image_name,
        $category,
        $featured,
        $active
    );

    $res2 = mysqli_stmt_execute($stmt);

    if($res2)
    {
        $_SESSION['add'] =
            "<div class='success'>Food Added Successfully.</div>";
    }
    else
    {
    if($image_name !== "" && $dst !== "" && is_file($dst))
    {
        unlink($dst);
    }

        $_SESSION['add'] =
            "<div class='error'>Failed to Add Food.</div>";
    }

    mysqli_stmt_close($stmt);

    header('location:'.SITEURL.'admin/manage-food.php');
    exit;
}
?>

<div class="main-content food-form-page">
    <div class="wrapper">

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

            <h1>Add Food</h1>

            <p>
                Create a new food item for your restaurant menu.
            </p>

        </section>

        <!-- Session Messages -->
        <?php
            if(isset($_SESSION['upload']))
            {
                echo $_SESSION['upload'];
                unset($_SESSION['upload']);
            }
        ?>

        <!-- Add Food Form -->
        <form action=""
              method="POST"
              enctype="multipart/form-data"
              class="food-form-card">

            <!-- Form Heading -->
            <div class="food-form-heading">

                <h2>Food Information</h2>

                <p>Enter the details of your new food item below.</p>

            </div>

            <!-- Food Title -->
            <div class="food-form-group">

                <label for="food-title">Food Title</label>

                <input type="text"
                       id="food-title"
                       name="title"
                       placeholder="e.g. Grilled Salmon"
                       required>

            </div>

            <!-- Description -->
            <div class="food-form-group">

                <label for="food-description">
                    Description
                </label>

                <textarea
                    id="food-description"
                    name="description"
                    rows="4"
                    placeholder="Enter a short description of the food item..."
                ></textarea>

            </div>

            <!-- Price and Category -->
            <div class="food-form-grid">

                <!-- Price -->
                <div class="food-form-group">

                    <label for="food-price">Price (RM)</label>

                    <div class="food-price-input">

                        <span>RM</span>

                        <input type="number"
                               name="price"
                               id="food-price"
                               placeholder="0.00"
                               min="0"
                               step="0.01"
                               required>

                    </div>

                </div>

                <!-- Category -->
                <div class="food-form-group">

                    <label for="food-category">
                        Category
                    </label>

                    <select name="category"
                            id="food-category"
                            required>

                        <option value="" disabled selected>
                            Select a category
                        </option>

                        <?php
                            $sql = "SELECT * FROM tbl_category
                                    WHERE active='Yes'";

                            $res = mysqli_query($conn, $sql);

                            $count = mysqli_num_rows($res);

                            if($count > 0)
                            {
                                while($row = mysqli_fetch_assoc($res))
                                {
                                    $category_id = $row['id'];
                                    $category_title = $row['title'];
                        ?>

                        <option value="<?php echo $category_id; ?>">

                            <?php
                                echo htmlspecialchars($category_title);
                            ?>

                        </option>

                        <?php
                                }
                            }
                            else
                            {
                        ?>

                        <option value="" disabled>
                            No Category Available
                        </option>

                        <?php
                            }
                        ?>

                    </select>

                </div>

            </div>

            <!-- Image Upload -->
            <div class="food-form-group">

                <label for="food-image">

                    Food Image

                    <span class="food-optional">
                        (Optional)
                    </span>

                </label>

                <div class="food-upload-box">

                    <svg width="32" height="32"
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

                    <h4>Upload Food Image</h4>

                    <p>
                        Choose an image to represent this food item.
                    </p>

                    <input type="file"
                           name="image"
                           id="food-image"
                           accept="image/jpeg,image/png,image/webp,image/gif">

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
                                   value="Yes">

                            Yes

                        </label>

                        <label class="food-radio-option">

                            <input type="radio"
                                   name="featured"
                                   value="No"
                                   checked>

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
                                   value="Yes">

                            Yes

                        </label>

                        <label class="food-radio-option">

                            <input type="radio"
                                   name="active"
                                   value="No"
                                   checked>

                            No

                        </label>

                    </div>

                </div>

            </div>

            <!-- Form Actions -->
            <div class="food-form-actions">

                <button type="submit"
                        name="submit"
                        value="Add Food"
                        class="food-submit-btn">

                    <svg width="18" height="18"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.8"
                         stroke-linecap="round">

                        <path d="M12 5v14M5 12h14"/>

                    </svg>

                    Add Food

                </button>

                <a href="<?php echo SITEURL; ?>admin/manage-food.php"
                   class="food-cancel-btn">

                    Cancel

                </a>

            </div>

        </form>

    </div>
</div>

<?php include('partials/footer.php'); ?>
<?php ob_end_flush(); ?>