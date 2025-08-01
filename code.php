<?php 

session_start();

include "connection.php";
// if($con){ 
//     echo("db_connected");
// } 

// Registeration form

if(isset($_POST['register'])){
    $name = $_POST['uname'];
    $email = $_POST['uemail'];
    $pass = $_POST['upass'];
    $role = $_POST['role'];


$query= mysqli_query($con, "SELECT * FROM form WHERE Email = '$email' ");
// echo mysqli_num_rows($query);

    if (mysqli_num_rows($query)> 0){
        echo "<script>
        alert('Email already Exist!');
        location.assign('register.php')
        </script>";
    }else{

        $query = mysqli_query($con, "INSERT INTO form(Name, Email, Password, role) VALUES ('$name', '$email', '$pass', '$role')");

        if($query){
         echo "<script>
         alert('Data Inserted Successfully');
         location.assign('register.php')
         </script>";
        }
    }
}
 
//Login Form
if(isset($_POST['login'])){
    $email = $_POST['uemail'];
    $pass = $_POST['upass'];

    $query= mysqli_query($con,"SELECT * FROM form WHERE Email = '$email' AND Password = '$pass'");

    if(mysqli_num_rows( $query)== 1){
        $data = mysqli_fetch_assoc($query);

        if($data['status']== "verified"){

            if($data['role'] == "admin"){

                //Create Session
                $_SESSION['admin_name'] = $data['Name'];

                echo "<script>
                alert('Login Successfull');
                location.assign('admin_page/public.php?index');
                </script>";

            }else{
                $_SESSION['user_id'] = $data['id'];
                $_SESSION['user_name'] = $data['Name'];
 
                echo "<script>
                alert('Welcome !');
                location.assign('index.php')
                </script>";
            }

        }else{
             echo "<script>
            alert('Verify first!');
            location.assign('register.php')
            </script>";
        }
    }else{
         echo "<script>
        alert('Email or Password is incorrect !');
        location.assign('register.php')
        </script>";
    }
}

//Add Category

if(isset($_POST['add_cat'])){

    $cat_name = $_POST['cat_name'];

    // echo "<pre>";
    // print_r($_FILES);
    // "</pre>";

    $image_name = $_FILES['cat_image']['name'];
    $image_size = $_FILES['cat_image']['size'];
    $tmp_name = $_FILES['cat_image']['tmp_name'];
    $image_type = pathinfo($image_name, PATHINFO_EXTENSION);
    $destination = "image/" . $image_name;

    if($image_size <= 10000000){

        if($image_type == "jpg" || $image_type == "png" || $image_type == "jpeg"){

            if(move_uploaded_file($tmp_name , $destination)){
                $query = mysqli_query( $con,"INSERT INTO category(cat_name, cat_image)VALUES('$cat_name', '$image_name')");

                if($query){
                    echo "<script>
                    alert('Category inserted successfully');
                    location.assign('admin_page/public.php?add_category')
                    </script>";
                }

            }else{
                echo "<script>
                alert('Category not inserted');
                location.assign('admin_page/public.php?add_category')
                </script>";
            }

        }else{
            echo "<script>
            alert('Only allow jpg , png or jpeg file');
            location.assign('admin_page/public.php?add_category')
            </script>";
        }

    }else{
        echo "<script>
        alert('Image size should be less than or equal to 10MB');
        location.assign('admin_page/public.php?add_category')
        </script>";
    }
}

//Add Product

if(isset($_POST['add_product'])){

    $pname = $_POST['p_name'];
    $pdescript = $_POST['p_descript'];
    $pqty = $_POST['p_qty'];
    $pprice = $_POST['p_price'];
    $cat_id = $_POST['cat_id'];

    // echo "<pre>";
    // print_r($_FILES);
    // "</pre>";

    $image_name = $_FILES['p_image']['name'];
    $image_size = $_FILES['p_image']['size'];
    $tmp_name = $_FILES['p_image']['tmp_name'];
    $image_type = pathinfo($image_name, PATHINFO_EXTENSION);
    $destination = "image/" . $image_name;

    if($image_size <= 10000000){

        if($image_type == "jpg" || $image_type == "png" || $image_type == "jpeg"){

            if(move_uploaded_file($tmp_name , $destination)){
                $query = mysqli_query( $con,"INSERT INTO add_product( p_name, p_description, p_qty, p_price, cat_id, p_image)VALUES('$pname', '$pdescript', '$pqty', '$pprice', '$cat_id', '$image_name')");

                if($query){
                    echo "<script>
                    alert('Product inserted successfully');
                    location.assign('admin_page/public.php?add_product')
                    </script>";
                }

            }else{
                echo "<script>
                alert('Product not inserted');
                location.assign('admin_page/public.php?add_product')
                </script>";
            }

        }else{
            echo "<script>
            alert('Only allow jpg , png or jpeg file');
            location.assign('admin_page/public.php?add_product')
            </script>";
        }

    }else{
        echo "<script>
        alert('Image size should be less than or equal to 10MB');
        location.assign('admin_page/public.php?add_product')
        </script>";
    }
}


// Update
if(isset($_POST['update'])){
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $pass = $_POST['pass'];
    $status= $_POST['status'];

    $query= mysqli_query($con, "UPDATE form SET Name = '$name' , Email = '$email', Password = '$pass', status = '$status' WHERE id = '$id'");

    if($query){
        echo "<script>
         alert('Data Updated Successfully');
         location.assign('view.php');
         </script>";
    }
}

//Delete
if(isset($_POST['delete'])){
    $id = $_POST['id'];

    $query = mysqli_query($con, "DELETE FROM form WHERE id = '$id'");
    if($query){
        echo "<script>
            alert('Data Deleted Successfully');
            location.assign('view.php')
        </script>";
    }
}

?>