
<?php
include('partials/menu.php');

/** @var mysqli $conn */
?>

<div class="main-content home-page">

    <div class="wrapper home-wrapper">

        <!-- Login Message -->

        <?php
        if(isset($_SESSION['login']))
        {
            echo $_SESSION['login'];
            unset($_SESSION['login']);
        }
        ?>

        <!-- Welcome Hero Section -->

        <section class="home-hero">

            <div class="home-hero-content">

                <span class="home-eyebrow">
                    ADMINISTRATION PORTAL
                </span>

                <h1>
                    Welcome to Angel's Restaurant
                </h1>

                <p>
                    Manage your restaurant menu and food
                    categories in one place.
                </p>

                <a href="manage-category.php"
                   class="home-hero-button">

                    Manage Categories

                    <svg xmlns="http://www.w3.org/2000/svg"
                         width="17"
                         height="17"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                        <path d="M5 12h14"/>
                        <path d="m12 5 7 7-7 7"/>

                    </svg>

                </a>

            </div>

            <!-- Decorative Restaurant Icon -->

            <div class="home-hero-decoration"
                 aria-hidden="true">

                <svg xmlns="http://www.w3.org/2000/svg"
                     viewBox="0 0 240 240"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2.5"
                     stroke-linecap="round"
                     stroke-linejoin="round">

                    <circle cx="120" cy="120" r="79"/>
                    <circle cx="120" cy="120" r="66"/>
                    <circle cx="120" cy="120" r="48"/>

                    <path d="M20 40v40"/>
                    <path d="M30 40v40"/>
                    <path d="M40 40v40"/>
                    <path d="M20 80q10 20 20 0"/>
                    <path d="M30 95v105"/>

                    <path d="M220 40q-25 20-25 70h25"/>
                    <path d="M220 40v160"/>

                </svg>

            </div>

        </section>

        <!-- Get Active Categories -->

        <?php

        $sql = "SELECT * FROM tbl_category WHERE active='Yes'";

        $res = mysqli_query($conn, $sql);

        $count = mysqli_num_rows($res);

        ?>

        <!-- Food Categories Section -->

        <section class="home-categories">

            <div class="home-section-header">

                <div>

                    <span class="home-section-label">
                        EXPLORE THE MENU
                    </span>

                    <h2>Food Categories</h2>

                    <p>
                        Browse available food categories
                        and their menu items.
                    </p>

                </div>

                <div class="home-category-count">

                    <?php echo $count; ?>

                    <?php echo $count == 1
                        ? 'Category'
                        : 'Categories'; ?>

                </div>

            </div>

            <!-- Category Cards -->

            <div class="home-category-grid">

                <?php

                if($count > 0)
                {
                    while($row = mysqli_fetch_assoc($res))
                    {
                        $id = $row['id'];
                        $title = $row['title'];
                        $image_name = $row['image_name'];
                        ?>

                        <article class="home-category-card">

                            <!-- Category Image -->

                            <div class="home-category-image">

                                <?php
                                if($image_name != "")
                                {
                                    ?>

                                    <img
                                        src="<?php echo SITEURL; ?>images/category/<?php echo htmlspecialchars($image_name, ENT_QUOTES, 'UTF-8'); ?>"
                                        alt="<?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?>">

                                    <?php
                                }
                                else
                                {
                                    ?>

                                    <div class="home-image-placeholder">

                                        <svg xmlns="http://www.w3.org/2000/svg"
                                             width="45"
                                             height="45"
                                             viewBox="0 0 24 24"
                                             fill="none"
                                             stroke="currentColor"
                                             stroke-width="1.5"
                                             stroke-linecap="round"
                                             stroke-linejoin="round">

                                            <rect x="3" y="3"
                                                  width="18"
                                                  height="18"
                                                  rx="3"/>

                                            <circle cx="8.5"
                                                    cy="8.5"
                                                    r="1.5"/>

                                            <path d="m21 15-5-5L5 21"/>

                                        </svg>

                                        <span>No Image Available</span>

                                    </div>

                                    <?php
                                }
                                ?>

                            </div>

                            <!-- Category Information -->

                            <div class="home-category-body">

                                <span class="home-card-label">
                                    FOOD CATEGORY
                                </span>

                                <h3>
                                    <?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?>
                                </h3>

                                <div class="home-card-divider"></div>

                                <a href="<?php echo SITEURL; ?>admin/category-food.php?category_id=<?php echo $id; ?>"
                                   class="home-view-link">

                                    <span>View Foods</span>

                                    <span class="home-arrow-icon">

                                        <svg xmlns="http://www.w3.org/2000/svg"
                                             width="18"
                                             height="18"
                                             viewBox="0 0 24 24"
                                             fill="none"
                                             stroke="currentColor"
                                             stroke-width="2"
                                             stroke-linecap="round"
                                             stroke-linejoin="round">

                                            <path d="M5 12h14"/>
                                            <path d="m12 5 7 7-7 7"/>

                                        </svg>

                                    </span>

                                </a>

                            </div>

                        </article>

                        <?php
                    }
                }
                else
                {
                    ?>

                    <div class="home-empty-state">

                        <h3>No Active Categories</h3>

                        <p>
                            There are currently no active
                            food categories available.
                        </p>

                        <a href="manage-category.php"
                           class="btn-primary">

                            Manage Categories

                        </a>

                    </div>

                    <?php
                }
                ?>

            </div>

        </section>

    </div>

</div>

<?php include('partials/footer.php'); ?>
