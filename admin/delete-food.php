<?php
    //echo "Delete food page";

    //Include constants file
    include('../config/constants.php');

    //echo "Delete page";
    //Check whether the id and image_name value is set or not
    if(isset($_GET['id']) && isset($_GET['image_name']))
    {
        //Get the value and delete
        //echo "Get value and delete";
        //1.Get id and image name
        $id = $_GET['id'];
        $image_name = $_GET['image_name'];

        //2.Remove the physical image file if available
        if($image_name !="")
        {
            //Image is available. So remove it.
            $path = "../images/food/".$image_name;
            //Remove the image
            $remove = unlink($path);

            //If failed to remove image then add an error message and stop the process
            if($remove==false)
            {
                //Set the session manager
                $_SESSION['upload'] = "<div class='error'>Failed to remove Image File.</div>";
                //Redirect to manage Food Page
                header('location:'.SITEURL.'admin/manage-food.php');
                //Stop the process
                die();

            }
        }

        //3.Delete food from database
        //SQL Query to delete data from database
        $sql = "DELETE FROM tbl_food WHERE id=$id";

        //Execute the Query
        $res = mysqli_query($conn, $sql);

        //Check whether the data is deleted from database or not
        if($res==true)
        {
            //Set success message and redirect
            $_SESSION['delete'] = "<div class='success'>Food Deleted Successfully.</div>";
            //Redirect to the manage food
            header('location:'.SITEURL.'admin/manage-food.php');
        }
        else
        {
            //Set fail message and redirect
            $_SESSION['delete'] = "<div class='error'>Failed to Delete Food.</div>";
            //Redirect to the manage food
            header('location:'.SITEURL.'admin/manage-food.php');
        }

        //Redirect to managefood page with message
    }
    else
    {
        //Redirect to manage food page
        $_SESSION['unauthorize'] = "<div class='error'>Unauthorized Access.</div>";
        header('location:'.SITEURL.'admin/manage-food.php');
    }



?>