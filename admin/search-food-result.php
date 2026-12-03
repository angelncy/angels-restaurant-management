<?php
ob_start();

include('partials/menu.php');

/** @var mysqli $conn */


// Validate search request

if(!isset($_POST['search']))
{
    header('location:'.SITEURL.'admin/search-food.php');
    exit;
}

$searchtype = $_POST['searchtype'] ?? '';
$searchterm = trim($_POST['searchterm'] ?? '');


// Allowed search types

$search_columns = [
    'title' => 'f.title',
    'category' => 'c.title',
    'price' => 'f.price'
];

$search_labels = [
    'title' => 'Food Title',
    'category' => 'Category',
    'price' => 'Price'
];


// Validate search input

if($searchterm === '' || !isset($search_columns[$searchtype]))
{
    header('location:'.SITEURL.'admin/search-food.php');
    exit;
}


// Build search query

$column = $search_columns[$searchtype];

$sql = "
    SELECT f.*, c.title AS category_name
    FROM tbl_food f
    INNER JOIN tbl_category c
        ON f.category_id = c.id
    WHERE $column LIKE ?
    AND f.active = 'Yes'
    AND c.active = 'Yes'
";

$keyword = '%' . $searchterm . '%';

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "s", $keyword);

mysqli_stmt_execute($stmt);

$res = mysqli_stmt_get_result($stmt);

$count = mysqli_num_rows($res);

$search_label = $search_labels[$searchtype];
?>


<div class="main-content food-management-page">

    <div class="wrapper">

        <!-- Back Button -->

        <a href="<?php echo SITEURL; ?>admin/search-food.php"
           class="food-form-back">

            &larr; Back to Search Food

        </a>


        <!-- Page Banner -->

        <section class="food-page-banner">

            <span class="food-banner-label">
                MENU MANAGEMENT
            </span>

            <h1>Food Search Results</h1>

            <p>
                View food items that match your
                search criteria.
            </p>

        </section>


        <!-- Search Summary -->

        <div class="search-summary-grid">

            <!-- Search Type -->

            <div class="search-summary-card">

                <div class="search-summary-icon">

                    <svg width="22"
                         height="22"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.7"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                        <path d="m12 3 9 5-9 5-9-5 9-5z"/>
                        <path d="m3 12 9 5 9-5"/>
                        <path d="m3 16 9 5 9-5"/>

                    </svg>

                </div>

                <span>SEARCH BY</span>

                <h3>
                    <?php echo htmlspecialchars($search_label); ?>
                </h3>

            </div>


            <!-- Search Keyword -->

            <div class="search-summary-card">

                <div class="search-summary-icon">

                    <svg width="22"
                         height="22"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.7"
                         stroke-linecap="round">

                        <circle cx="11" cy="11" r="7"/>
                        <path d="m20 20-4-4"/>

                    </svg>

                </div>

                <span>SEARCH TERM</span>

                <h3>
                    <?php echo htmlspecialchars($searchterm); ?>
                </h3>

            </div>


            <!-- Total Results -->

            <div class="search-summary-card">

                <div class="search-summary-icon">

                    <svg width="22"
                         height="22"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.7"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                        <path d="M3 3v7a3 3 0 0 0 6 0V3"/>
                        <path d="M6 3v18"/>
                        <path d="M18 3c-3 3-4 7-4 10h5"/>
                        <path d="M19 3v18"/>

                    </svg>

                </div>

                <span>FOOD FOUND</span>

                <h3>

                    <?php echo $count; ?>

                    <?php echo $count == 1 ? 'Item' : 'Items'; ?>

                </h3>

            </div>

        </div>


        <!-- Search Results Table -->

        <div class="food-table-container search-result-table">

            <table class="tbl-full food-management-table">

                <thead>

                    <tr>

                        <th>S.N.</th>
                        <th>Food</th>
                        <th>Category</th>
                        <th>Description</th>
                        <th>Price (RM)</th>
                        <th>Image</th>

                    </tr>

                </thead>

                <tbody>

                <?php
                if($count > 0)
                {
                    $sn = 1;

                    while($row = mysqli_fetch_assoc($res))
                    {
                ?>

                    <tr>

                        <!-- Serial Number -->

                        <td>
                            <?php echo $sn++; ?>.
                        </td>


                        <!-- Food Title -->

                        <td class="food-item-title">

                            <?php
                            echo htmlspecialchars($row['title']);
                            ?>

                        </td>


                        <!-- Category -->

                        <td>

                            <span class="search-category-label">

                                <?php
                                echo htmlspecialchars($row['category_name']);
                                ?>

                            </span>

                        </td>


                        <!-- Description -->

                        <td class="search-food-description">

                            <?php
                            echo htmlspecialchars($row['description']);
                            ?>

                        </td>


                        <!-- Price -->

                        <td class="food-item-price">

                            RM<?php
                            echo number_format($row['price'], 2);
                            ?>

                        </td>


                        <!-- Image -->

                        <td>

                            <?php if($row['image_name'] != '') { ?>

                                <img
                                    src="<?php echo SITEURL; ?>images/food/<?php echo rawurlencode($row['image_name']); ?>"
                                    alt="<?php echo htmlspecialchars($row['title']); ?>"
                                    class="food-table-image"
                                >

                            <?php } else { ?>

                                <span class="food-no-image">
                                    No Image
                                </span>

                            <?php } ?>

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

                            <div class="search-empty-state">

                                <div class="search-empty-icon">

                                    <svg width="34"
                                         height="34"
                                         viewBox="0 0 24 24"
                                         fill="none"
                                         stroke="currentColor"
                                         stroke-width="1.5"
                                         stroke-linecap="round">

                                        <circle cx="11" cy="11" r="7"/>
                                        <path d="m20 20-4-4"/>

                                    </svg>

                                </div>

                                <h3>No Food Found</h3>

                                <p>
                                    No available food items match
                                    your search criteria.
                                </p>

                                <p>
                                    Try using a different keyword
                                    or search type.
                                </p>

                            </div>

                        </td>

                    </tr>

                <?php
                }
                ?>

                </tbody>

            </table>

        </div>


        <!-- Search Again -->

        <div class="search-result-actions">

            <a href="<?php echo SITEURL; ?>admin/search-food.php"
               class="food-submit-btn">

                <svg width="18"
                     height="18"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2"
                     stroke-linecap="round">

                    <circle cx="11" cy="11" r="7"/>
                    <path d="m20 20-4-4"/>

                </svg>

                Search Again

            </a>

        </div>

    </div>

</div>

<?php mysqli_stmt_close($stmt); ?>

<?php include('partials/footer.php'); ?>

<?php ob_end_flush(); ?>