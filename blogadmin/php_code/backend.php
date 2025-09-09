<?php
include'../../includes/connect.php';


// if (isset($_POST['submitBog'])) {
//     $blog_menu = $_POST['blog_menu'];
//     $title = $_POST['title'];
//     $subtitle = $_POST['subtitle'];

//     // Generate timestamp for unique file names
//     $timestamp = time();

//     // Get extension for the main image
//     $main_file_extension = pathinfo($_FILES['main_img']['name'], PATHINFO_EXTENSION);
//     $main_file = 'assets/imgs/news/' . $timestamp . '.' . $main_file_extension;

//     $blog_part_1 = $_POST['blog_part_1'];
//     $blog_part_2 = $_POST['blog_part_2'];
//     $blog_part_3 = $_POST['blog_part_3'];

//     // Get extensions for additional images
//     $img1_extension = pathinfo($_FILES['img1']['name'], PATHINFO_EXTENSION);
//     $img1 = 'assets/imgs/news/' . ($timestamp + 1) . '.' . $img1_extension;

//     $img2_extension = pathinfo($_FILES['img_2']['name'], PATHINFO_EXTENSION);
//     $img2 = 'assets/imgs/news/' . ($timestamp + 2) . '.' . $img2_extension;

//     $img3_extension = pathinfo($_FILES['img_3']['name'], PATHINFO_EXTENSION);
//     $img3 = 'assets/imgs/news/' . ($timestamp + 3) . '.' . $img3_extension;

//     $blog4 = $_POST['blog4'];
//     $youtube = $_POST['youtube'];
//     $user_id = $_POST['user_id'];

//     $query = "INSERT INTO `posts` (`menu`, `title`, `subtitle`, `main_img`, `detail1`, `detail2`, `detail3`, `img1`, `img2`, `img3`, `detail4`, `youtube_link`, `user_id`) 
//               VALUES ('$blog_menu', '$title', '$subtitle', '$main_file', '$blog_part_1', '$blog_part_2', '$blog_part_3', '$img1', '$img2', '$img3', '$blog4', '$youtube', '$user_id')";
//     $run = mysqli_query($connect, $query);

//     if ($run) {
//         // Move files with new names
//         move_uploaded_file($_FILES['main_img']['tmp_name'], "../../$main_file");
//         move_uploaded_file($_FILES['img1']['tmp_name'], "../../$img1");
//         move_uploaded_file($_FILES['img_2']['tmp_name'], "../../$img2");
//         move_uploaded_file($_FILES['img_3']['tmp_name'], "../../$img3");

//         $_SESSION['msg'] = 'Post Added Successfully!';
//         header("Location:../posts.php");
//     }
// }

// if (isset($_POST['submitBog'])) {
//     $blog_menu = htmlspecialchars($_POST['blog_menu'], ENT_QUOTES, 'UTF-8');
//     $title = htmlspecialchars($_POST['title'], ENT_QUOTES, 'UTF-8');
//     $subtitle = htmlspecialchars($_POST['subtitle'], ENT_QUOTES, 'UTF-8');

//     $blog_part_1 = htmlspecialchars($_POST['blog_part_1'], ENT_QUOTES, 'UTF-8');
//     $blog_part_2 = htmlspecialchars($_POST['blog_part_2'], ENT_QUOTES, 'UTF-8');
//     $blog_part_3 = htmlspecialchars($_POST['blog_part_3'], ENT_QUOTES, 'UTF-8');
//     $blog4 = htmlspecialchars($_POST['blog4'], ENT_QUOTES, 'UTF-8');
//     $youtube = htmlspecialchars($_POST['youtube'], ENT_QUOTES, 'UTF-8');
//     $user_id = htmlspecialchars($_POST['user_id'], ENT_QUOTES, 'UTF-8');

//     // Extract file extension for image uploads
//     $timestamp = time();

//     $main_file_extension = pathinfo($_FILES['main_img']['name'], PATHINFO_EXTENSION);
//     $main_file = 'assets/imgs/news/' . $timestamp . '.' . $main_file_extension;

//     $img1_extension = pathinfo($_FILES['img1']['name'], PATHINFO_EXTENSION);
//     $img1 = 'assets/imgs/news/' . ($timestamp + 1) . '.' . $img1_extension;

//     $img2_extension = pathinfo($_FILES['img_2']['name'], PATHINFO_EXTENSION);
//     $img2 = 'assets/imgs/news/' . ($timestamp + 2) . '.' . $img2_extension;

//     $img3_extension = pathinfo($_FILES['img_3']['name'], PATHINFO_EXTENSION);
//     $img3 = 'assets/imgs/news/' . ($timestamp + 3) . '.' . $img3_extension;

//     // Use prepared statements for database insertion
//     $stmt = $connect->prepare("INSERT INTO `posts` (`menu`, `title`, `subtitle`, `main_img`, `detail1`, `detail2`, `detail3`, `img1`, `img2`, `img3`, `detail4`, `youtube_link`, `user_id`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
//     $stmt->bind_param("sssssssssssss", $blog_menu, $title, $subtitle, $main_file, $blog_part_1, $blog_part_2, $blog_part_3, $img1, $img2, $img3, $blog4, $youtube, $user_id);

//     if ($stmt->execute()) {
//         // Move uploaded files to the target directory
//         move_uploaded_file($_FILES['main_img']['tmp_name'], "../../$main_file");
//         move_uploaded_file($_FILES['img1']['tmp_name'], "../../$img1");
//         move_uploaded_file($_FILES['img_2']['tmp_name'], "../../$img2");
//         move_uploaded_file($_FILES['img_3']['tmp_name'], "../../$img3");

//         $_SESSION['msg'] = 'Post Added Successfully!';
//         header("Location:../posts.php");
//     } else {
//         $_SESSION['msg'] = 'Error adding post. Please try again.';
//     }

//     $stmt->close();
// }  
if (isset($_POST['submitBog'])) {
    $blog_menu = htmlspecialchars($_POST['blog_menu'], ENT_QUOTES, 'UTF-8');
    $title = htmlspecialchars($_POST['title'], ENT_QUOTES, 'UTF-8');
    $subtitle = htmlspecialchars($_POST['subtitle'], ENT_QUOTES, 'UTF-8');

    $blog_part_1 = htmlspecialchars($_POST['blog_part_1'], ENT_QUOTES, 'UTF-8');
    $blog_part_2 = htmlspecialchars($_POST['blog_part_2'], ENT_QUOTES, 'UTF-8');
    $blog_part_3 = htmlspecialchars($_POST['blog_part_3'], ENT_QUOTES, 'UTF-8');
    $blog4 = htmlspecialchars($_POST['blog4'], ENT_QUOTES, 'UTF-8');
    $youtube = htmlspecialchars($_POST['youtube'], ENT_QUOTES, 'UTF-8');
    $user_id = htmlspecialchars($_POST['user_id'], ENT_QUOTES, 'UTF-8');

    $timestamp = time();
    $uploadDir = '../../assets/imgs/news/';

    // Compress and save the image
    function compressImage($sourcePath, $destinationPath, $maxFileSizeKB = 500) {
        $imageInfo = getimagesize($sourcePath);
        if (!$imageInfo) {
            return false; // Invalid image
        }

        $mime = $imageInfo['mime'];
        switch ($mime) {
            case 'image/jpeg':
                $image = imagecreatefromjpeg($sourcePath);
                break;
            case 'image/png':
                $image = imagecreatefrompng($sourcePath);
                break;
            case 'image/gif':
                $image = imagecreatefromgif($sourcePath);
                break;
            default:
                return false; // Unsupported image type
        }

        // Current file size
        $fileSize = filesize($sourcePath) / 1024; // Convert bytes to KB
        if ($fileSize <= $maxFileSizeKB) {
            // No compression needed
            move_uploaded_file($sourcePath, $destinationPath);
            return true;
        }

        // Calculate scaling factor
        $scaleFactor = sqrt($maxFileSizeKB / $fileSize);

        $newWidth = (int)($imageInfo[0] * $scaleFactor);
        $newHeight = (int)($imageInfo[1] * $scaleFactor);

        $resizedImage = imagecreatetruecolor($newWidth, $newHeight);

        if ($mime == 'image/png' || $mime == 'image/gif') {
            imagealphablending($resizedImage, false);
            imagesavealpha($resizedImage, true);
        }

        imagecopyresampled($resizedImage, $image, 0, 0, 0, 0, $newWidth, $newHeight, $imageInfo[0], $imageInfo[1]);

        // Save the resized image
        switch ($mime) {
            case 'image/jpeg':
                imagejpeg($resizedImage, $destinationPath, 85); // Quality: 85
                break;
            case 'image/png':
                imagepng($resizedImage, $destinationPath);
                break;
            case 'image/gif':
                imagegif($resizedImage, $destinationPath);
                break;
        }

        imagedestroy($image);
        imagedestroy($resizedImage);

        return true;
    }

    // Process uploaded files
    $files = [
        'main_img' => $uploadDir . $timestamp . '.' . pathinfo($_FILES['main_img']['name'], PATHINFO_EXTENSION),
        'img1' => $uploadDir . ($timestamp + 1) . '.' . pathinfo($_FILES['img1']['name'], PATHINFO_EXTENSION),
        'img_2' => $uploadDir . ($timestamp + 2) . '.' . pathinfo($_FILES['img_2']['name'], PATHINFO_EXTENSION),
        'img_3' => $uploadDir . ($timestamp + 3) . '.' . pathinfo($_FILES['img_3']['name'], PATHINFO_EXTENSION),
    ];

    foreach ($files as $key => $destination) {
        if (isset($_FILES[$key]) && $_FILES[$key]['error'] === UPLOAD_ERR_OK) {
            $source = $_FILES[$key]['tmp_name'];
            if (!compressImage($source, $destination)) {
                $_SESSION['msg'] = "Error processing $key. Please ensure the file is a valid image.";
                header("Location: ../posts.php");
                exit;
            }
        } else {
            $files[$key] = null; // Set null if no file was uploaded
        }
    }

    // Use prepared statements for database insertion
    $stmt = $connect->prepare("INSERT INTO `posts` (`menu`, `title`, `subtitle`, `main_img`, `detail1`, `detail2`, `detail3`, `img1`, `img2`, `img3`, `detail4`, `youtube_link`, `user_id`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param(
        "sssssssssssss",
        $blog_menu,
        $title,
        $subtitle,
        $files['main_img'],
        $blog_part_1,
        $blog_part_2,
        $blog_part_3,
        $files['img1'],
        $files['img_2'],
        $files['img_3'],
        $blog4,
        $youtube,
        $user_id
    );

    if ($stmt->execute()) {
        // mail 
         $to1= 'kshitiz.ranchi@gmail.com';
             $subject1 = "New Post Found!";
             $message1 = "
        <html>
        <head>
            <title>New Post found</title>
            <style>
            .image-link {
    display: inline-block;  /* Ensures the anchor is treated as a block-level element */
    width: 100%;  /* Set the container (anchor) to take full width of its parent */
    max-width: 100%;  /* Prevents the image from overflowing the container */
}

.responsive-img {
    width: 100%;  /* Ensures the image takes up the full width of the parent container */
    height: auto;  /* Maintains the aspect ratio */
    object-fit: contain;  /* Ensures the image is contained within the parent without stretching or overflowing */
}

</style>

        </head>
        <body >
        <center style='background-color:#eaf1fb; border-radius:20px;background-color: lightblue; box-shadow: 5px 5px 15px rgba(0, 0, 0, 0.5);'>
            <img src='https://thetechindia.in/assets/imgs/logo/mylogo.png'>
            <h2>Baba ji ki Jai ho!!! <br>
            New Post found- <br> '".$title."'</h2>
            <div style='background-color:yellow;padding:8px; border-radius:10px;'>
                <h4>His Post  details :</h4> <br>
                <h3>
                Subtitle = ".$subtitle." <br>
                </h3>

            </div>
           
   Login
</a>

            <p>If you did not request this, please ignore this email.</p>
            </center>
        </body>
        </html>
        ";
        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-Type: text/html; charset=UTF-8" . "\r\n";
        $headers .= "From: kshitiz@thetechindia.in" . "\r\n";

            if (@mail($to1, $subject1, $message1, $headers))
        // end mail
            {


        $_SESSION['msg'] = 'Post Added Successfully!';
        header("Location: ../posts.php");
    }
    } else {
        $_SESSION['msg'] = 'Error adding post. Please try again.';
    }

    $stmt->close();
}





// if(isset($_POST['submitBog']))
// {

//     $blog_menu= $_POST['blog_menu'];
//     $title= $_POST['title'];
//     $subtitle= $_POST['subtitle'];


//     $main_file= $_FILES['main_img']['name'];
  

//                         $main_file= 'assets/imgs/news/'.time().$main_file;

//     $blog_part_1= $_POST['blog_part_1'];
//     $blog_part_2= $_POST['blog_part_2'];
//     $blog_part_3= $_POST['blog_part_3'];

//     $img_1= $_FILES['img1']['name'];
   
//                         $img1= 'assets/imgs/news/'.time().$img_1;


//     $img_2= $_FILES['img_2']['name'];
 
//                          $img2= 'assets/imgs/news/'.time().$img_2;

//     $img_3= $_FILES['img_3']['name'];
   
//                              $img3= 'assets/imgs/news/'.time().$img_3;

//     $blog4= $_POST['blog4'];

//     $youtube= $_POST['youtube'];
//     $user_id= $_POST['user_id'];


//     $query="INSERT INTO `posts`( `menu`, `title`, `subtitle`, `main_img`, `detail1`, `detail2`, `detail3`, `img1`, `img2`, `img3`, `detail4`,`youtube_link`,`user_id`) VALUES ('$blog_menu','$title','$subtitle','$main_file','$blog_part_1','$blog_part_2','$blog_part_3','$img1','$img2','$img3','$blog4','$youtube','$user_id')";
//     $run= mysqli_query($connect,$query);
//     if($run)
//     {


//         move_uploaded_file($_FILES['main_img']['tmp_name'], "../../$main_file");
//          move_uploaded_file($_FILES['img1']['tmp_name'], "../../$img1");
//           move_uploaded_file($_FILES['img_2']['tmp_name'], "../../$img2");
//            move_uploaded_file($_FILES['img_3']['tmp_name'], "../../$img3");



//         $_SESSION['msg']= 'Post Added Successfully!';
//         header("Location:../posts.php");
//     }
    
// }





if(isset($_POST['deactivate']))
{
    $id= $_POST['post_id'];
    $query="UPDATE `posts` SET`status`='0' WHERE `id`='$id'";
    $run=  mysqli_query($connect,$query);
    if($run)
    {
        $_SESSION['msg']='Post Status Changed';
        header("Location:../posts.php");
    }
}


if(isset($_POST['deactivate_admin']))
{
    $id= $_POST['post_id'];
    $query="UPDATE `posts` SET`status`='0' WHERE `id`='$id'";
    $run=  mysqli_query($connect,$query);
    if($run)
    {
        $_SESSION['msg']='Post Status Changed';
        header("Location:../all_posts.php");
    }
}



if(isset($_POST['activate_admin']))
{
    $id= $_POST['post_id'];
    $query="UPDATE `posts` SET `status`='1' WHERE `id`='$id'";
    $run=  mysqli_query($connect,$query);
    if($run)
    {
        $query="SELECT `user_id` FROM `posts` WHERE `id`='$id'";
        $run= mysqli_query($connect,$query);
         $data= mysqli_fetch_assoc($run);
        $user_id= $data['user_id']; 

        $query="SELECT `email` FROM `user` WHERE `id`='$user_id'";
        $run= mysqli_query($connect,$query);
        $data= mysqli_fetch_assoc($run);
        $mail= $data['email'];
            // mail code start
           $to1= $mail;
             $subject1 = "Your Post is Approved by Admin !! Your post in Live Now!";
             $message1 = "
        <html>
        <head>
            <title>Congratulations!! Your Post in Live Now</title>
            <style>
            .image-link {
    display: inline-block;  /* Ensures the anchor is treated as a block-level element */
    width: 100%;  /* Set the container (anchor) to take full width of its parent */
    max-width: 100%;  /* Prevents the image from overflowing the container */
}

.responsive-img {
    width: 100%;  /* Ensures the image takes up the full width of the parent container */
    height: auto;  /* Maintains the aspect ratio */
    object-fit: contain;  /* Ensures the image is contained within the parent without stretching or overflowing */
}

</style>

        </head>
        <body >
        <center style='background-color:#eaf1fb; border-radius:20px;background-color: lightblue; box-shadow: 5px 5px 15px rgba(0, 0, 0, 0.5);'>
            <img src='https://thetechindia.in/assets/imgs/logo/mylogo.png'>
            <h2>Hii User!!!
          <br>Your Post is Live Now </h2>
          
            <a href='https://thetechindia.in' class='image-link'>
   See you Post
</a>

            <p>If you did not request this, please ignore this email.</p>
            </center>
        </body>
        </html>
        ";

         $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-Type: text/html; charset=UTF-8" . "\r\n";
        $headers .= "From: kshitiz@thetechindia.in" . "\r\n";

            if (@mail($to1, $subject1, $message1, $headers))
            {


            // end ofmail code
        $_SESSION['msg']='Post Status Changed';
        header("Location:../all_posts.php");
    }
    }
}


if(isset($_POST['activate']))
{
    $id= $_POST['post_id'];
    $query="UPDATE `posts` SET`status`='1' WHERE `id`='$id'";
    $run=  mysqli_query($connect,$query);
    if($run)
    {
        $_SESSION['msg']='Post Status Changed';
        header("Location:../posts.php");
    }
}



if(isset($_POST['loginnow']))
{
    $username= $_POST['username'];
     $password= $_POST['password'];

        $query="SELECT * FROM `user` WHERE `email`='$username' AND `password`='$password'";
        $run = mysqli_query($connect,$query);
        $count= mysqli_num_rows($run);
        $data= mysqli_fetch_assoc($run);
        $user_id= $data['id'];

        if($count>0)
        {
            $_SESSION['msg']='Login Successfully';
            $_SESSION['user_id']= $user_id;
            header("Location:../posts.php");
        }
        else
        {
            $_SESSION['msg']='Login Failed';
            header("Location:../../index.php");
        }
}


if(isset($_POST['delete_post']))
{
     $post_id= $_POST['id'];
    // die();
    $query= "DELETE FROM `posts` WHERE `id`='$post_id'";
    $run= mysqli_query($connect,$query);
    if($run)
    {
        $_SESSION['msg']='Post Deleted';
        header("Location:../posts.php");
    }
    else
    {
         $_SESSION['msg']='Post Deletion Failed';
        header("Location:../posts.php");
    }
}



// if(isset($_POST['update_blog']))
// {
//     $post_id= $_POST['post_id'];
//     $blog_menu= $_POST['blog_menu'];
//     $title= $_POST['title'];
//     $subtitle= $_POST['subtitle'];


     

//                         if(isset($_FILES['main_img']['name'] ))
//                         {

//                             $main_file= $_FILES['main_img']['name']; 
//                         $main_file= 'assets/imgs/news/'.time().$main_file;

//                                $update_query="UPDATE `posts` SET `main_img`='$main_file' WHERE `id`='$post_id'";
//                                $run= mysqli_query($connect,$update_query);
//                                 if($run)
//                                 {
//                                       move_uploaded_file($_FILES['main_img']['tmp_name'], "../../$main_file");
//                                          // move_uploaded_file($_FILES['img1']['tmp_name'], "../../$img1");
//                                          //  move_uploaded_file($_FILES['img_2']['tmp_name'], "../../$img2");
//                                          //   move_uploaded_file($_FILES['img_3']['tmp_name'], "../../$img3");
//                                 }
                              
//                         }

//     $blog_part_1= $_POST['blog_part_1'];
//     $blog_part_2= $_POST['blog_part_2'];
//     $blog_part_3= $_POST['blog_part_3'];

   

//                          if(isset($_FILES['img1']['name']))
//                         {

//                         $img_1= $_FILES['img1']['name'];

//                         $img1= 'assets/imgs/news/'.time().$img_1;

//                                $update_query="UPDATE `posts` SET `img1`='$img1' WHERE `id`='$post_id'";
//                                $run= mysqli_query($connect,$update_query);
//                                 if($run)
//                                 {
//                                       // move_uploaded_file($_FILES['main_img']['tmp_name'], "../../$main_file");
//                                          move_uploaded_file($_FILES['img1']['tmp_name'], "../../$img1");
//                                          //  move_uploaded_file($_FILES['img_2']['tmp_name'], "../../$img2");
//                                          //   move_uploaded_file($_FILES['img_3']['tmp_name'], "../../$img3");
//                                 }
                              
//                         }


  

//                             if(isset($_FILES['img_2']['name']))
//                         {
//                             $img_2= $_FILES['img_2']['name'];

//                               $img2= 'assets/imgs/news/'.time().$img_2;

//                                $update_query="UPDATE `posts` SET `img2`='$img2' WHERE `id`='$post_id'";
//                                $run= mysqli_query($connect,$update_query);
//                                 if($run)
//                                 {
//                                       // move_uploaded_file($_FILES['main_img']['tmp_name'], "../../$main_file");
//                                          // move_uploaded_file($_FILES['img1']['tmp_name'], "../../$img1");
//                                           move_uploaded_file($_FILES['img_2']['tmp_name'], "../../$img2");
//                                          //   move_uploaded_file($_FILES['img_3']['tmp_name'], "../../$img3");
//                                 }
                              
//                         }

  

   

//                              if(isset($_FILES['img_3']['name']))
//                         {
//                             $img_3= $_FILES['img_3']['name'];

//                              $img3= 'assets/imgs/news/'.time().$img_3;

//                                $update_query="UPDATE `posts` SET `img3`='$img3' WHERE `id`='$post_id'";
//                                $run= mysqli_query($connect,$update_query);
//                                 if($run)
//                                 {
//                                       // move_uploaded_file($_FILES['main_img']['tmp_name'], "../../$main_file");
//                                          // move_uploaded_file($_FILES['img1']['tmp_name'], "../../$img1");
//                                           // move_uploaded_file($_FILES['img_2']['tmp_name'], "../../$img2");
//                                            move_uploaded_file($_FILES['img_3']['tmp_name'], "../../$img3");
//                                 }
                              
//                         }



//     $blog4= $_POST['blog4'];
//     $youtube= $_POST['youtube'];
//      $user_id= $_POST['user_id'];


//                 $update_query="UPDATE `posts` SET `menu`='$blog_menu',`title`='$title',`subtitle`='$subtitle',`detail1`='$blog_part_1',`detail2`='$blog_part_2',`detail3`='$blog_part_3',`detail4`='$blog4',`youtube_link`='$youtube',`user_id`='$user_id' WHERE `id`='$post_id'";

//                 $run= mysqli_query($connect,$update_query);
//                 if($run)
//                 {
//                     $_SESSION['msg']='Blog Updated Successfully';
//                     header("Location:../posts.php");
//                 }
//                 else
//                 {
//                       $_SESSION['msg']='Blog Updation Failed';
//                     header("Location:../posts.php");
//                 }
// }


// if (isset($_POST['update_blog'])) {
//     $post_id = $_POST['post_id'];
//     $blog_menu = $_POST['blog_menu'];
//     $title = $_POST['title'];
//     $subtitle = $_POST['subtitle'];
//     $blog_part_1 = $_POST['blog_part_1'];
//     $blog_part_2 = $_POST['blog_part_2'];
//     $blog_part_3 = $_POST['blog_part_3'];
//     $blog4 = $_POST['blog4'];
//     $youtube = $_POST['youtube'];
//     $user_id = $_POST['user_id'];

//     // Initialize variables for images to be updated
//     $main_file = $img1 = $img2 = $img3 = null;

//     // Main image upload
//     if (isset($_FILES['main_img']['name']) && $_FILES['main_img']['error'] == 0) {
//         $main_file = 'assets/imgs/news/' . time() . $_FILES['main_img']['name'];
//         move_uploaded_file($_FILES['main_img']['tmp_name'], "../../$main_file");
//     }

//     // Image 1 upload
//     if (isset($_FILES['img1']['name']) && $_FILES['img1']['error'] == 0) {
//         $img1 = 'assets/imgs/news/' . time() . $_FILES['img1']['name'];
//         move_uploaded_file($_FILES['img1']['tmp_name'], "../../$img1");
//     }

//     // Image 2 upload
//     if (isset($_FILES['img_2']['name']) && $_FILES['img_2']['error'] == 0) {
//         $img2 = 'assets/imgs/news/' . time() . $_FILES['img_2']['name'];
//         move_uploaded_file($_FILES['img_2']['tmp_name'], "../../$img2");
//     }

//     // Image 3 upload
//     if (isset($_FILES['img_3']['name']) && $_FILES['img_3']['error'] == 0) {
//         $img3 = 'assets/imgs/news/' . time() . $_FILES['img_3']['name'];
//         move_uploaded_file($_FILES['img_3']['tmp_name'], "../../$img3");
//     }

//     // Build the update query
//     $update_query = "UPDATE `posts` SET 
//         `menu` = '$blog_menu', 
//         `title` = '$title', 
//         `subtitle` = '$subtitle', 
//         `detail1` = '$blog_part_1', 
//         `detail2` = '$blog_part_2', 
//         `detail3` = '$blog_part_3', 
//         `detail4` = '$blog4', 
//         `youtube_link` = '$youtube', 
//         `user_id` = '$user_id'";

//     // Add image columns only if they were uploaded
//     if ($main_file) $update_query .= ", `main_img` = '$main_file'";
//     if ($img1) $update_query .= ", `img1` = '$img1'";
//     if ($img2) $update_query .= ", `img2` = '$img2'";
//     if ($img3) $update_query .= ", `img3` = '$img3'";

//     $update_query .= " WHERE `id` = '$post_id'";

//     $run = mysqli_query($connect, $update_query);
//     if ($run) {
//         $_SESSION['msg'] = 'Blog Updated Successfully';
//     } else {
//         $_SESSION['msg'] = 'Blog Update Failed';
//     }
//     header("Location:../posts.php");
// }

// Blog Update
if (isset($_POST['update_blog'])) {
    $post_id = htmlspecialchars($_POST['post_id'], ENT_QUOTES, 'UTF-8');
    $blog_menu = htmlspecialchars($_POST['blog_menu'], ENT_QUOTES, 'UTF-8');
    $title = htmlspecialchars($_POST['title'], ENT_QUOTES, 'UTF-8');
    $subtitle = htmlspecialchars($_POST['subtitle'], ENT_QUOTES, 'UTF-8');
    $blog_part_1 = htmlspecialchars($_POST['blog_part_1'], ENT_QUOTES, 'UTF-8');
    $blog_part_2 = htmlspecialchars($_POST['blog_part_2'], ENT_QUOTES, 'UTF-8');
    $blog_part_3 = htmlspecialchars($_POST['blog_part_3'], ENT_QUOTES, 'UTF-8');
    $blog4 = htmlspecialchars($_POST['blog4'], ENT_QUOTES, 'UTF-8');
    $youtube = htmlspecialchars($_POST['youtube'], ENT_QUOTES, 'UTF-8');
    $user_id = htmlspecialchars($_POST['user_id'], ENT_QUOTES, 'UTF-8');

    // Initialize variables for images to be updated
    $main_file = $img1 = $img2 = $img3 = null;

    // Resize and upload files if provided
    $uploadDir = '../../assets/imgs/news/';
    $timestamp = time();

    // Main image upload
    if (isset($_FILES['main_img']['name']) && $_FILES['main_img']['error'] == 0) {
        $main_file = $uploadDir . $timestamp . "_main." . pathinfo($_FILES['main_img']['name'], PATHINFO_EXTENSION);
        resizeImage($_FILES['main_img']['tmp_name'], $main_file);
    }

    // Image 1 upload
    if (isset($_FILES['img1']['name']) && $_FILES['img1']['error'] == 0) {
        $img1 = $uploadDir . $timestamp . "_img1." . pathinfo($_FILES['img1']['name'], PATHINFO_EXTENSION);
        resizeImage($_FILES['img1']['tmp_name'], $img1);
    }

    // Image 2 upload
    if (isset($_FILES['img_2']['name']) && $_FILES['img_2']['error'] == 0) {
        $img2 = $uploadDir . $timestamp . "_img2." . pathinfo($_FILES['img_2']['name'], PATHINFO_EXTENSION);
        resizeImage($_FILES['img_2']['tmp_name'], $img2);
    }

    // Image 3 upload
    if (isset($_FILES['img_3']['name']) && $_FILES['img_3']['error'] == 0) {
        $img3 = $uploadDir . $timestamp . "_img3." . pathinfo($_FILES['img_3']['name'], PATHINFO_EXTENSION);
        resizeImage($_FILES['img_3']['tmp_name'], $img3);
    }

    // Build the update query
    $update_query = "UPDATE `posts` SET 
        `menu` = '$blog_menu', 
        `title` = '$title', 
        `subtitle` = '$subtitle', 
        `detail1` = '$blog_part_1', 
        `detail2` = '$blog_part_2', 
        `detail3` = '$blog_part_3', 
        `detail4` = '$blog4', 
        `youtube_link` = '$youtube', 
        `user_id` = '$user_id'";

    // Add image columns only if they were uploaded
    if ($main_file) $update_query .= ", `main_img` = '$main_file'";
    if ($img1) $update_query .= ", `img1` = '$img1'";
    if ($img2) $update_query .= ", `img2` = '$img2'";
    if ($img3) $update_query .= ", `img3` = '$img3'";

    $update_query .= " WHERE `id` = '$post_id'";

    // Execute the query
    $run = mysqli_query($connect, $update_query);
    if ($run) {
        $_SESSION['msg'] = 'Blog Updated Successfully';
    } else {
        $_SESSION['msg'] = 'Blog Update Failed';
    }
    header("Location:../posts.php");
}

// Profile Update
if (isset($_POST['update_profile'])) {
    $username = htmlspecialchars($_POST['username'], ENT_QUOTES, 'UTF-8');
    $city = htmlspecialchars($_POST['city'], ENT_QUOTES, 'UTF-8');
    $state = htmlspecialchars($_POST['state'], ENT_QUOTES, 'UTF-8');
    $country = htmlspecialchars($_POST['country'], ENT_QUOTES, 'UTF-8');
    $facebook = htmlspecialchars($_POST['facebook'], ENT_QUOTES, 'UTF-8');
    $instagram = htmlspecialchars($_POST['instagram'], ENT_QUOTES, 'UTF-8');
    $whatsapp = htmlspecialchars($_POST['whatsapp'], ENT_QUOTES, 'UTF-8');
    $about = htmlspecialchars($_POST['about'], ENT_QUOTES, 'UTF-8');
    $user_id = htmlspecialchars($_POST['user_id'], ENT_QUOTES, 'UTF-8');
    $password = htmlspecialchars($_POST['password'], ENT_QUOTES, 'UTF-8');

    $query = "UPDATE `user` SET 
        `password` = '$password', 
        `username` = '$username', 
        `country` = '$country', 
        `state` = '$state', 
        `city` = '$city', 
        `facebook` = '$facebook', 
        `insta` = '$instagram', 
        `whatsapp` = '$whatsapp', 
        `about` = '$about' 
        WHERE `id` = '$user_id'";

    $run = mysqli_query($connect, $query);
    if ($run) {
        $_SESSION['msg'] = 'Profile Updated Successfully';
    } else {
        $_SESSION['msg'] = 'Profile Update Failed!';
    }
    header("Location:../profile.php");
}

// Resize Image Function
function resizeImage($source, $destination, $maxSize = 500000) {
    $info = getimagesize($source);
    $mime = $info['mime'];

    // Load the source image
    switch ($mime) {
        case 'image/jpeg':
            $image = imagecreatefromjpeg($source);
            break;
        case 'image/png':
            $image = imagecreatefrompng($source);
            break;
        case 'image/gif':
            $image = imagecreatefromgif($source);
            break;
        default:
            return false; // Unsupported format
    }

    // Get original dimensions
    $width = $info[0];
    $height = $info[1];

    // Resize logic
    $scale = sqrt($maxSize / filesize($source));
    if ($scale < 1) {
        $newWidth = $width * $scale;
        $newHeight = $height * $scale;
        $resizedImage = imagescale($image, $newWidth, $newHeight);
        imagejpeg($resizedImage, $destination, 85); // Save resized image
        imagedestroy($resizedImage);
    } else {
        move_uploaded_file($source, $destination); // If small enough, just save the original
    }
    imagedestroy($image);
}



if(isset($_POST['update_profile']))
{
    $username= $_POST['username'];
    $city= $_POST['city'];
    $state= $_POST['state'];
    $country= $_POST['country'];
    $facebook= $_POST['facebook'];
    $instagram= $_POST['instagram'];
    $whatsapp= $_POST['whatsapp'];
    $about= $_POST['about'];
    $user_id= $_POST['user_id'];
    $password= $_POST['password'];
   

   $query="UPDATE `user` SET `password`='$password',`username`='$username',`country`='$country',`state`='$state',`city`='$city',`facebook`='$facebook',`insta`='$instagram',`whatsapp`='$whatsapp',`about`='$about' WHERE `id`='$user_id'";
   $run = mysqli_query($connect,$query);
   if($run)
   {
    $_SESSION['msg']= 'Profile Updated Successfully';
    header("Location:../profile.php");
   }
   else
   {
    $_SESSION['msg']= 'Profile Updation Failed!';
    header("Location:../profile.php");
   }
}






if(isset($_POST['update_photo']))
{
    $user_id= $_POST['user_id'];
    $photo= $_FILES['profile_photo']['name'];
    $photo= 'assets/imgs/news/'.time().$photo;

    $query1="SELECT * FROM `user` WHERE `id`='$user_id'";
    $run1= mysqli_query($connect,$query1);
    $data= mysqli_fetch_assoc($run1);

    $filename= '../../'.$data['profile_photo'];
     

    $query="UPDATE `user` SET `profile_photo`='$photo' WHERE `id`='$user_id'";
    $run= mysqli_query($connect,$query);
     if($run)
   {

     unlink($filename);
    move_uploaded_file($_FILES['profile_photo']['tmp_name'], "../../$photo");
    $_SESSION['msg']= 'Profile Updated Successfully';
    header("Location:../profile.php");
   }
   else
   {
    $_SESSION['msg']= 'Profile Updation Failed!';
    header("Location:../profile.php");
   }
}



if(isset($_POST['slider_img']))
{
     $category = mysqli_real_escape_string($connect, $_POST['category']);
    $subcategory = mysqli_real_escape_string($connect, $_POST['subcategory']);
    $banner_title = mysqli_real_escape_string($connect, $_POST['banner_title']);


    $photo= $_FILES['photo']['name'];
    $photo= 'assets/imgs/news/'.time().$photo;

    $query="INSERT INTO `banner`( `title`, `category1`, `category2`, `image`) VALUES ('$banner_title','$category','$subcategory','$photo')";
    $run= mysqli_query($connect,$query);
    if($run)
    {

    move_uploaded_file($_FILES['photo']['tmp_name'], "../../$photo");
    $_SESSION['msg']= 'Banner Updated Successfully';
    header("Location:../banner.php");
   }
   else
   {
    $_SESSION['msg']= 'Banner Updation Failed!';
    header("Location:../banner.php");
   }


}





if(isset($_POST['deactivate_banner']))
{
    $id= $_POST['post_id'];
    $query="UPDATE `banner` SET`status`='0' WHERE `id`='$id'";
    $run=  mysqli_query($connect,$query);
    if($run)
    {
        $_SESSION['msg']='Banner Status Changed';
        header("Location:../banner.php");
    }
}

if(isset($_POST['deactivate_youtube']))
{
    $id= $_POST['post_id'];
    $query="UPDATE `youtube` SET`status`='1' WHERE `id`='$id'";
    $run=  mysqli_query($connect,$query);
    if($run)
    {
        $_SESSION['msg']=' Status Changed';
        header("Location:../youtube.php");
    }
}

if(isset($_POST['activate_youtube']))
{
    $id= $_POST['post_id'];
    $query="UPDATE `youtube` SET`status`='0' WHERE `id`='$id'";
    $run=  mysqli_query($connect,$query);
    if($run)
    {
        $_SESSION['msg']=' Status Changed';
        header("Location:../youtube.php");
    }
}



if(isset($_POST['activate_banner']))
{
    $id= $_POST['post_id'];
    $query="UPDATE `banner` SET`status`='1' WHERE `id`='$id'";
    $run=  mysqli_query($connect,$query);
    if($run)
    {
        $_SESSION['msg']='Banner Status Changed';
        header("Location:../banner.php");
    }
}



if(isset($_POST['delete_banner']))
{
    $id= $_POST['post_id'];
    $query="DELETE FROM  `banner` WHERE `id`='$id'";
    $run=  mysqli_query($connect,$query);
    if($run)
    {
        $_SESSION['msg']='Banner Deleted';
        header("Location:../banner.php");
    }
    else
    {
         $_SESSION['msg']='Banner Deletion Failed';
        header("Location:../banner.php");
    }
}

if (isset($_POST['author_update'])) {
    $badge = $_POST['badge'];
    $heading = $_POST['heading'];
    $content = $_POST['content'];

    // Check if a new photo is uploaded
    if (isset($_FILES['photo']['name']) && $_FILES['photo']['error'] == 0) {
        // Fetch the current photo path from the database to delete it later
        $result = mysqli_query($connect, "SELECT `photo` FROM `author_msg` WHERE `id` = 1");
        $row = mysqli_fetch_assoc($result);
        $oldPhoto = "../../" . $row['photo']; // Adjust path for deletion

        // Sanitize and generate a unique name for the new photo
        $photo = 'assets/imgs/authors/' . time() . basename($_FILES['photo']['name']);

        // Update query with the new photo path
        $query = "UPDATE `author_msg` SET `photo` = '$photo', `badge` = '$badge', `heading` = '$heading', `content` = '$content' WHERE `id` = 1";
    } else {
        // Update query without changing the photo
        $query = "UPDATE `author_msg` SET `badge` = '$badge', `heading` = '$heading', `content` = '$content' WHERE `id` = 1";
    }

    // Execute the query
    $run = mysqli_query($connect, $query);
    if ($run) {
        // Only move the file if a new photo was uploaded
        if (isset($_FILES['photo']['name']) && $_FILES['photo']['error'] == 0) {
            // Move the new file to the specified directory
            move_uploaded_file($_FILES['photo']['tmp_name'], "../../$photo");

            // Delete the old photo if it exists
            if (file_exists($oldPhoto)) {
                unlink($oldPhoto);
            }
        }

        $_SESSION['msg'] = 'Message Updated';
        header("Location: ../author.php");
        exit;
    } else {
        $_SESSION['msg'] = 'Message Updation Failed';
        header("Location: ../author.php");
        exit;
    }
}




if(isset($_POST['add_youtube']))

{
    $link= $_POST['link'];
    $query="INSERT INTO `youtube`( `post`) VALUES ('$link')";
    $run= mysqli_query($connect,$query);
     if($run)
    {
        $_SESSION['msg']='youtube Added';
        header("Location:../youtube.php");
    }
    else
    {
         $_SESSION['msg']='youtube Addition Failed';
        header("Location:../youtube.php");
    }

}




if(isset($_POST['advertise']))
{
    // Retrieve the existing photo path from the database
    $getQuery = "SELECT `img` FROM `advertise` WHERE `id`=1";
    $result = mysqli_query($connect, $getQuery);
    $row = mysqli_fetch_assoc($result);
    $oldPhoto = "../../" . $row['img']; // Prepend the path for deletion

    // Prepare new photo upload path
    $photo = $_FILES['photo']['name'];
    $photo = 'assets/imgs/ads/' . time() . $photo;
    $link = $_POST['link'];

    // Update query
    $query = "UPDATE `advertise` SET `link`='$link', `img`='$photo' WHERE `id`=1";
    $run = mysqli_query($connect, $query);

    if ($run)
    {
        // Delete the old photo if it exists
        if (file_exists($oldPhoto)) {
            unlink($oldPhoto);
        }

        // Move the new uploaded file
        move_uploaded_file($_FILES['photo']['tmp_name'], "../../$photo");

        $_SESSION['msg'] = 'Data Updated';
        header("Location: ../advertise.php");
    }
    else
    {
        $_SESSION['msg'] = 'Data Updation Failed';
        header("Location: ../advertise.php");
    }
}







?>
