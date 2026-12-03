<?php
include('partials/menu.php');

/** @var mysqli $conn */
?>

<div class="main-content">
    <div class="wrapper">

        <?php
        // Check category id
        if(isset($_GET['category_id']))
        {
            $category_id = $_GET['category_id'];

            // Get category title
            $sql_cat = "SELECT title FROM tbl_category WHERE id=$category_id";
            $res_cat = mysqli_query($conn, $sql_cat);

            if(mysqli_num_rows($res_cat) == 1)
            {
                $row_cat = mysqli_fetch_assoc($res_cat);
                $category_title = $row_cat['title'];
            }
            else
            {
                header('location:'.SITEURL.'admin/');
                exit;
            }
        }
        else
        {
            header('location:'.SITEURL.'admin/');
            exit;
        }
        ?>


<!-- Back Navigation -->

<a href="index.php" class="admin-back-link">

    <svg xmlns="http://www.w3.org/2000/svg"
         width="17"
         height="17"
         viewBox="0 0 24 24"
         fill="none"
         stroke="currentColor"
         stroke-width="2"
         stroke-linecap="round"
         stroke-linejoin="round">

        <path d="m12 19-7-7 7-7"/>
        <path d="M19 12H5"/>

    </svg>

    Back to Home

</a>

        <!-- Page Banner -->

        <section class="admin-page-banner">

            <span class="admin-banner-label">
                EXPLORE THE MENU
            </span>

            <h1>
                <?php echo htmlspecialchars($category_title, ENT_QUOTES, 'UTF-8'); ?>
            </h1>

            <p>
                Browse the food items available in this category.
            </p>

        </section>


        <table class="tbl-full">
            <tr>
                <th>S.N</th>
                <th>Title</th>
                <th>Price</th>
                <th>Image</th>
                <th>Description</th>
            </tr>

            <?php
            // Get foods by category
            $sql_food = "SELECT * FROM tbl_food 
                         WHERE category_id=$category_id 
                         AND active='Yes'";

            $res_food = mysqli_query($conn, $sql_food);
            $count_food = mysqli_num_rows($res_food);
            $sn = 1;

            if($count_food > 0)
            {
                while($row = mysqli_fetch_assoc($res_food))
                {
                    $title = $row['title'];
                    $price = $row['price'];
                    $image_name = $row['image_name'];
                    $description = $row['description'];
                    ?>

                    <tr>
                        <td><?php echo $sn++; ?></td>

                        <td><?php echo $title; ?></td>

                        <td>RM<?php echo $price; ?></td>

                        <td>
                            <?php
                            if($image_name != "")
                            {
                                ?>
                                <img src="<?php echo SITEURL; ?>images/food/<?php echo $image_name; ?>" width="80px">
                                <?php
                            }
                            else
                            {
                                echo "No Image";
                            }
                            ?>
                        </td>

                        <td style="font-size:13px; max-width:250px;">
                            <?php
                            if($description != "")
                            {
                                echo substr($description, 0, 80);
                                if(strlen($description) > 80) echo "...";
                            }
                            else
                            {
                                echo "No description";
                            }
                            ?>
                        </td>
                    </tr>

                    <?php
                }
            }
            else
            {
                echo "<tr><td colspan='5' class='error'>No Food Available.</td></tr>";
            }
            ?>

        </table>

    </div>
</div>

<?php include('partials/footer.php'); ?>
