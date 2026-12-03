<?php include('partials/menu.php'); ?>

<div class="main-content food-form-page">

    <div class="wrapper">

        <!-- Page Banner -->

        <section class="food-page-banner">

            <span class="food-banner-label">
                MENU MANAGEMENT
            </span>

            <h1>Search Food</h1>

            <p>
                Find food items by title, category or price.
            </p>

        </section>


        <!-- Search Form -->

        <form action="<?php echo SITEURL; ?>admin/search-food-result.php"
              method="POST"
              class="food-form-card">

            <!-- Form Heading -->

            <div class="food-form-heading">

                <h2>Find Food Items</h2>

                <p>
                    Select your search criteria and enter
                    a keyword below.
                </p>

            </div>


            <!-- Search Information -->

            <div class="search-info-box">

                <div class="search-info-icon">

                    <svg width="25"
                         height="25"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.8"
                         stroke-linecap="round">

                        <circle cx="11" cy="11" r="7"/>
                        <path d="m20 20-4-4"/>

                    </svg>

                </div>

                <div>

                    <strong>Explore Your Menu</strong>

                    <p>
                        Search for available food items
                        in your restaurant.
                    </p>

                </div>

            </div>


            <!-- Search Type -->

            <div class="food-form-group">

                <label for="searchtype">
                    Search By
                </label>

                <select name="searchtype"
                        id="searchtype"
                        required>

                    <option value="title">
                        Food Title
                    </option>

                    <option value="category">
                        Category
                    </option>

                    <option value="price">
                        Price
                    </option>

                </select>

            </div>


            <!-- Search Term -->

            <div class="food-form-group">

                <label for="searchterm">
                    Enter Search Term
                </label>

                <div class="search-input-wrapper">

                    <svg width="19"
                         height="19"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.8"
                         stroke-linecap="round">

                        <circle cx="11" cy="11" r="7"/>
                        <path d="m20 20-4-4"/>

                    </svg>

                    <input type="text"
                           name="searchterm"
                           id="searchterm"
                           placeholder="Enter a food name, category or price..."
                           required>

                </div>

                <span class="search-field-hint">

                    Only active food items and categories
                    will be displayed.

                </span>

            </div>


            <!-- Form Actions -->

            <div class="food-form-actions">

                <button type="submit"
                        name="search"
                        value="Search"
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

                    Search Food

                </button>


                <button type="reset"
                        class="food-cancel-btn">

                    Clear

                </button>

            </div>

        </form>

    </div>

</div>

<?php include('partials/footer.php'); ?>