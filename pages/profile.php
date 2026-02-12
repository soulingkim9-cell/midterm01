<?php
$alertMsg = '';
$alertType = '';

if (isset($_GET['delete']) && $_GET['delete'] == 'success') {
    $alertMsg = "Photo deleted successfully.";
    $alertType = "danger";
}

$profileImage = "emptyuser.png"; // default image
$uploadDir = "./assets/image/";

// require_once __DIR__. '../func/auth.func.php'; // if not already included

$user = loggedInUser();

$profileImage = !empty($user->profile_photo) 
    ? $user->profile_photo 
    : "emptyuser.png";

$uploadDir = "./assets/image/";


// ================= UPLOAD PHOTO =================
try{
if (isset($_POST['uploadPhoto']) && isset($_FILES['photo'])) {

    if ($_FILES['photo']['error'] === 0) {

        $fileName = $_FILES['photo']['name'];
        $fileTmp  = $_FILES['photo']['tmp_name'];
        $fileSize = $_FILES['photo']['size'];

        $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $allow = ['jpg', 'jpeg', 'png'];

        if (in_array($fileExt, $allow)) {

            if ($fileSize < 2 * 1024 * 1024) { // 2MB limit

                $newName = "user_" . time() . "." . $fileExt;
                $destination = $uploadDir . $newName;

                if (move_uploaded_file($fileTmp, $destination)) {

                // delete old image if exists
                if (!empty($user->profile_photo) && $user->profile_photo != "emptyuser.png") {
                    $oldPath = $uploadDir . $user->profile_photo;
                    if (file_exists($oldPath)) {
                        unlink($oldPath);
                    }
                }

                // update database
                updateUserProfilePhoto($newName);

                $profileImage = $newName;
                $alertMsg = 'Photo uploaded successfully.';
                $alertType = 'success';
            }


            } else {
                echo "<div class='alert alert-danger'>File too large (Max 2MB)</div>";
            }

        } else {
            echo "<div class='alert alert-danger'>Only JPG, JPEG, PNG allowed</div>";
        }
    }
}
if (isset($_POST['deletePhoto'])) {
        if (deleteProfileImage()) {
            $alertMsg = 'Photo deleted successfully.';
            $alertType = 'danger';
        } else {
            $alertMsg = 'Photo deleted successfully.';
            $alertType = 'danger';
        }
    }
} catch (Exception $e) {
    $alertMsg = 'An error occurred: ' . $e->getMessage();
    $alertType = 'danger';
}




?>
<?php

$oldPasswd = $newPasswd = $confirmNewPasswd = '';
$oldPasswdErr = $newPasswdErr  = '';

if (isset($_POST['changePasswd'], $_POST['oldPasswd'], $_POST['newPasswd'], $_POST['confirmNewPasswd'])) {
    $oldPasswd = trim($_POST['oldPasswd']);
    $newPasswd = trim($_POST['newPasswd']);
    $confirmNewPasswd = trim($_POST['confirmNewPasswd']);
    if (empty($oldPasswd)) {
        $oldPasswdErr = 'please input your old password';
    }
    if (empty($newPasswd)) {
        $newPasswdErr = 'please input your new password';
    }
    if ($newPasswd !== $confirmNewPasswd) {
        $newPasswdErr = 'password does not match';
    }
     if (!isUserHasPassword($oldPasswd)) {
        $oldPasswdErr = 'password is incorrect';
    }
    if (empty($oldPasswdErr) && empty($newPasswdErr)) {
        if (setUserNewPasswrd($newPasswd)) {
            header('Location: ./?page=logout');
        } else {
            echo '<div class="alert alert-danger" role="alert">
                try aggain.
                </div>';
        }
    }
}
?>
<?php if (!empty($alertMsg)): ?>
    <div class="alert alert-<?php echo $alertType; ?> alert-dismissible fade show" role="alert">
        <?php echo $alertMsg; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row">
    <div class="col-6">
                <form method="post" action="./?page=profile" enctype="multipart/form-data">
            <div class="d-flex justify-content-center">
                <input name="photo" type="file" id="profileUpload" hidden>
                <label role="button" for="profileUpload">
                    <img src="./assets/image/<?php echo $profileImage; ?>" 
                        width="150" 
                        height="150"
                        class="rounded-circle"
                        style="object-fit: cover;">
                </label>
            </div>

            <div class="d-flex justify-content-center mt-3">
                <button type="submit" name="deletePhoto" class="btn btn-danger me-2">Delete</button>
                <button type="submit" name="uploadPhoto" class="btn btn-success">Upload</button>
            </div>
        </form>

    </div>


    
    <div class="col-6">
        <form method="post" action="./?page=profile" class="col-md-8 col-lg-6 mx-auto">
            <h3>Change Password</h3>
            <div class="mb-3">
                <label class="form-label">Old Password</label>
                <input value="<?php echo $oldPasswd ?>" name="oldPasswd" type="password" class="form-control 
                <?php echo empty($oldPasswdErr) ? '' : 'is-invalid' ?>">
                <div class="invalid-feedback">
                    <?php echo $oldPasswdErr ?>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">New Password</label>
                <input name="newPasswd" type="password" class="form-control 
                <?php echo empty($newPasswdErr) ? '' : 'is-invalid' ?>">
                <div class="invalid-feedback">
                    <?php echo $newPasswdErr ?>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Confirm New Password</label>
                <input name="confirmNewPasswd" type="password" class="form-control">
            </div>
            <button type="submit" name="changePasswd" class="btn btn-primary">Change Password</button>
        </form>
    </div>
</div>
<script>
    document.getElementById("profileUpload").addEventListener("change", function(e) {
        const file = e.target.files[0];
        if (!file) return;

        document.getElementById("previewPhoto").src = URL.createObjectURL(file);
    });

    function handleUpload() {
        const fileInput = document.getElementById("profileUpload");

        if (!fileInput.files || fileInput.files.length === 0) {
            alert("Please select image");
            return false; // stop submit
        }

        return confirm("Do you want to upload this photo?");
    }

    function handleDelete() {
        return confirm("Are you sure you want to delete this photo?");
    }
</script>