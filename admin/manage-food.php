
<?php
include('partials/menu.php');

/** @var mysqli $conn */
?>

<div class="main-content food-management-page">
    <div class="wrapper">

        <!-- Page Banner -->
        <section class="food-page-banner">
            <span class="food-banner-label">
                MENU MANAGEMENT
            </span>

            <h1>Manage Foods</h1>

            <p>
                Manage and organize your restaurant's food items.
            </p>
        </section>

        <!-- Add Food Button -->
        <div class="food-toolbar">
            <a href="<?php echo SITEURL; ?>admin/add-food.php"
               class="food-add-btn">

                <svg width="18" height="18" viewBox="0 0 24 24"
                     fill="none" stroke="currentColor"
                     stroke-width="2" stroke-linecap="round">
                    <path d="M12 5v14M5 12h14"/>
                </svg>

                Add Food
            </a>
        </div>

        <!-- Session Messages -->
        <?php
            $messages = [
                'add',
                'delete',
                'upload',
                'unauthorize',
                'update'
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

        <!-- Food Table -->
        <div class="food-table-container">

            <table class="tbl-full food-management-table">

                <thead>
                    <tr>
                        <th>S.N</th>
                        <th>Title</th>
                        <th>Price</th>
                        <th>Image</th>
                        <th>Featured</th>
                        <th>Active</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    <?php
                        // Get all food items
                        $sql = "SELECT * FROM tbl_food";

                        $res = mysqli_query($conn, $sql);

                        $count = mysqli_num_rows($res);

                        $sn = 1;

                        if($count > 0)
                        {
                            while($row = mysqli_fetch_assoc($res))
                            {
                                $id = $row['id'];
                                $title = $row['title'];
                                $price = $row['price'];
                                $image_name = $row['image_name'];
                                $featured = $row['featured'];
                                $active = $row['active'];
                    ?>

                    <tr>

                        <!-- Serial Number -->
                        <td><?php echo $sn++; ?>.</td>

                        <!-- Food Title -->
                        <td class="food-item-title">
                            <?php echo htmlspecialchars($title); ?>
                        </td>

                        <!-- Price -->
                        <td class="food-item-price">
                            RM<?php echo number_format($price, 2); ?>
                        </td>

                        <!-- Food Image -->
                        <td>
                            <?php
                                if($image_name != "")
                                {
                            ?>

                            <img
                                src="<?php echo SITEURL; ?>images/food/<?php echo rawurlencode($image_name); ?>"
                                alt="<?php echo htmlspecialchars($title); ?>"
                                class="food-table-image"
                            >

                            <?php
                                }
                                else
                                {
                                    echo "<span class='food-no-image'>No Image</span>";
                                }
                            ?>
                        </td>

                        <!-- Featured Status -->
                        <td>
                            <?php if($featured == "Yes") { ?>

                                <span class="food-status food-featured">

                                    <svg width="14" height="14"
                                         viewBox="0 0 24 24"
                                         fill="none"
                                         stroke="currentColor"
                                         stroke-width="2"
                                         stroke-linejoin="round">

                                        <path d="m12 3 2.8 5.7 6.2.9-4.5 4.4 1.1 6.2-5.6-3-5.6 3 1.1-6.2L3 9.6l6.2-.9L12 3z"/>

                                    </svg>

                                    Featured
                                </span>

                            <?php } else { ?>

                                <span class="food-status food-neutral">
                                    Not Featured
                                </span>

                            <?php } ?>
                        </td>

                        <!-- Active Status -->
                        <td>
                            <?php if($active == "Yes") { ?>

                                <span class="food-status food-active">
                                    <span class="food-status-dot"></span>
                                    Active
                                </span>

                            <?php } else { ?>

                                <span class="food-status food-inactive">
                                    <span class="food-status-dot"></span>
                                    Inactive
                                </span>

                            <?php } ?>
                        </td>

                        <!-- Action Buttons -->
                        <td>

                            <div class="food-actions">

                                <!-- Update -->
                                <a href="<?php echo SITEURL; ?>admin/update-food.php?id=<?php echo $id; ?>&amp;image_name=<?php echo rawurlencode($image_name); ?>"
                                   class="food-action-btn food-update-btn">

                                    <svg width="16" height="16"
                                         viewBox="0 0 24 24"
                                         fill="none"
                                         stroke="currentColor"
                                         stroke-width="2"
                                         stroke-linecap="round"
                                         stroke-linejoin="round">

                                        <path d="m16 3 5 5-12 12-6 1 1-6L16 3z"/>
                                        <path d="m13 6 5 5"/>

                                    </svg>

                                    Update
                                </a>

                                <!-- Delete -->
                                <a href="<?php echo SITEURL; ?>admin/delete-food.php?id=<?php echo $id; ?>&amp;image_name=<?php echo rawurlencode($image_name); ?>"
                                   class="food-action-btn food-delete-btn">

                                    <svg width="16" height="16"
                                         viewBox="0 0 24 24"
                                         fill="none"
                                         stroke="currentColor"
                                         stroke-width="2"
                                         stroke-linecap="round"
                                         stroke-linejoin="round">

                                        <path d="M3 6h18"/>
                                        <path d="M8 6V3h8v3"/>
                                        <path d="m5 6 1 15h12l1-15"/>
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
                        <td colspan="7" class="food-empty-state">
                            No food items have been added yet.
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

<?php include('partials/footer.php'); ?>
