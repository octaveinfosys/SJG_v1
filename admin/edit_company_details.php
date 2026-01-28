<?php
include './headerLink.php';
$cid = isset($_GET['cid']) ? $_GET['cid'] : '';
$companyExists = false;
session_start();
if (isset($_SESSION['user'])) {
    $id = isset($_GET['id']) ? $_GET['id'] : '';
} else {
    header("location:login");
}
?>
<link href="croppie_file/cropper.css" rel="stylesheet" type="text/css"/>
<link href="croppie_file/custom.css" rel="stylesheet" type="text/css"/>
<body>
    <section class="body">

        <!-- start: header -->
        <?php
        include './header.php';
        ?>
        <!-- end: header -->

        <div class="inner-wrapper">
            <!-- start: sidebar -->
            <?php
            $page = 'home';
            include './sidebar.php';
            ?>
            <!-- end: sidebar -->

            <?php
            require_once './DB.php';
            if (!empty($cid)) {
                $check_sql = "SELECT * FROM company_details WHERE cid = ?";
                $stmt = $conn->prepare($check_sql);
                $stmt->bind_param("i", $cid);
                $stmt->execute();
                $result = $stmt->get_result();
                  {
                    ?>
                    <section role="main" class="content-body content-body-modern mt-0">
                        <header class="page-header page-header-left-inline-breadcrumb">
                            <h2 class="font-weight-bold text-6">Add Details</h2>
                            <div class="right-wrapper">
                                <ol class="breadcrumbs">

                                    <li><span>Home</span></li>

                                    <li><span>Company Details</span></li>
                                </ol>

                                <a class="sidebar-right-toggle" data-open="sidebar-right"><i class="fas fa-chevron-left"></i></a>
                            </div>
                        </header>

                        <!-- start: page -->
                        <?php
                        require_once './DB.php';
                        $sql = "SELECT * FROM company_details WHERE id= $cid";
                        $sql_result = mysqli_query($conn, $sql);
                        $row = mysqli_fetch_array($sql_result);
                        ?>
                        <form action = "update_company_details" method = "post" enctype = "multipart/form-data">
                            <div class = "row clearfix mt-2">

                                <input type = "text" class="form-control hidden" value="<?php echo $row['id']; ?>" name = "cid">
                                <div class="col-md-6 col-lg-6 mb-3">
                                    <label for="company_logo">Company Logo</label>
                                    <img src="uploads/details/<?php echo $row ['logo']; ?>" style="width: 100px"alt="" />
                                    <input type="file" class="form-control" id="company_logo" name="company_logo" accept="image/*">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="img4">Image 4 (Upper Full Size)</label>
                                    <img src="uploads/details/<?php echo $row ['image4']; ?>" style="width: 100px"alt="" />
                                    <input type="file" class="form-control" name="full_image" id="inputImage4" accept="image/*">
                                    <input id="image-name4" style="display: none" type="text" name="full_image"/>
                                </div>
                                <div class="col-md-12 mb-12">
                                    <label for="company_logo">Company Text Details</label>
                                    <textarea class="form-control" rows="8"name="company_text"><?php echo $row ['content']; ?></textarea>
                                </div>
                            </div>
                            <div class="row clearfix">
                                <!-- Image 4 (Different Size) -->

                                <!-- Image 1 -->
                                <div class="col-md-3 mb-3">
                                    <label for="img1">Image 1</label>
                                    <img src="uploads/details/<?php echo $row ['image1']; ?>" style="width: 50px"alt="" />
                                    <input type="file" class="form-control" name="image1" id="inputImage1" accept="image/*">
                                    <input id="image-name1" style="display:none" type="text" name="image1"/>
                                </div>

                                <!-- Image 2 -->
                                <div class="col-md-3 mb-3">
                                    <label for="img2">Image 2</label>
                                    <img src="uploads/details/<?php echo $row ['image2']; ?>" style="width: 50px"alt="" />
                                    <input type="file" class="form-control"  name="image2" id="inputImage2" accept="image/*">
                                    <input id="image-name2" style="display: none" type="text" name="image2"/>
                                </div>

                                <!-- Image 3 -->
                                <div class="col-md-3 mb-3">
                                    <label for="img3">Image 3</label>
                                    <img src="uploads/details/<?php echo $row ['image3']; ?>" style="width: 50px"alt="" />
                                    <input type="file" class="form-control" name="image3" id="inputImage3" accept="image/*">
                                    <input id="image-name3" style="display:none" type="text" name="image3"/>
                                </div>


                            </div>

                            <div class="row clearfix">
                                <div class="col-xs-12 col-md-3 col-lg-3">
                                    <input class="btn btn-secondary btn-md font-weight-semibold btn-py-2 px-4" type="submit" value="Upload" >
                                </div>
                            </div>
                        </form>

                        <!-- end: page -->
                    </section>
                    <?php
                }

                $stmt->close();
            }
            ?>


        </div>



    </section>
    <!-- The Modal -->
    <div id="myModal" class="modal">
        <div class="modal-content">
            <h2>Crop Image</h2>
            <div class="cropper-container">
                <img id="image" src="" alt="Image to crop" />
            </div>
            <div style="display: inline-block">
                <button id="cropButton">Crop and Upload</button>
                <button id="closeModal">Close</button>
                <div class="loader" id="img_loader" role="status"></div>
            </div>
        </div>
    </div>
    <?php
    include './footerLink.php';
    ?>
    <script src="croppie_file/cropper.js" type="text/javascript"></script>
    <script type="text/javascript">
        document.addEventListener("DOMContentLoaded", function () {
            let croppers = {}; // Cropper instances store karne ke liye
            let croppedImages = {}; // Store cropped images to prevent duplicate cropping
            let currentInputId = "";

            const modal = document.getElementById('myModal');
            const imageElement = document.getElementById('image');
            const closeModalButton = document.getElementById('closeModal');
            const cropButton = document.getElementById('cropButton');
            const loader = document.getElementById('img_loader');
            loader.style.display = "none";

            function handleFileChange(event, inputId, aspectRatio) {
                currentInputId = inputId;
                const files = event.target.files;

                if (files.length > 0) {
                    const file = files[0];
                    const fileName = file.name;

                    // ✅ Fix: Check if same image is already selected
                    if (croppedImages[fileName]) {
                        alert("This image is already selected for another crop. Choose a different image.");
                        return;
                    }

                    const reader = new FileReader();
                    reader.onload = (e) => {
                        imageElement.src = e.target.result;
                        modal.style.display = "block";

                        if (croppers[currentInputId]) {
                            croppers[currentInputId].destroy();
                        }
                        croppers[currentInputId] = new Cropper(imageElement, {
                            aspectRatio: aspectRatio,
                            viewMode: 1,
                        });

                        // ✅ Store the image to prevent duplicate cropping
                        croppedImages[fileName] = true;
                    };
                    reader.readAsDataURL(file);
                }
            }

            // Image Inputs Handling
            document.getElementById('inputImage1').addEventListener('change', (e) => handleFileChange(e, 'inputImage1', 8 / 12));
            document.getElementById('inputImage2').addEventListener('change', (e) => handleFileChange(e, 'inputImage2', 8 / 12));
            document.getElementById('inputImage3').addEventListener('change', (e) => handleFileChange(e, 'inputImage3', 8 / 12));
            document.getElementById('inputImage4').addEventListener('change', (e) => handleFileChange(e, 'inputImage4', 15 / 10));

            // Close modal
            closeModalButton.addEventListener('click', () => {
                modal.style.display = "none";
                if (croppers[currentInputId]) {
                    croppers[currentInputId].destroy();
                    croppers[currentInputId] = null;
                }
            });

            // Handle Crop and Upload
            cropButton.addEventListener('click', () => {
                if (!croppers[currentInputId])
                    return;

                loader.style.display = "block";

                const canvas = croppers[currentInputId].getCroppedCanvas();
                canvas.toBlob((blob) => {
                    const formData = new FormData();
                    formData.append('croppedImage', blob, currentInputId + ".webp");

                    let imageIndex = parseInt(currentInputId.replace("inputImage", ""));
                    formData.append('imageIndex', imageIndex);

                    // ✅ PHP se 'cid' ko JavaScript variable me store karna
                    let companyId = "<?php echo $cid; ?>";
                    formData.append('cid', companyId);  // 🔹 ID ko formData me add karna

                    console.log("✅ Sending Data:", companyId); // Debugging ke liye


                    fetch('updateComapyDetailsImage.php', {
                        method: 'POST',
                        body: formData,
                    })
                            .then(response => response.json())
                            .then(data => {
                                console.log("Server Response:", data);

                                if (data.status === "success") {
                                    let hiddenInputId = "image-name" + imageIndex;
                                    let hiddenInput = document.getElementById(hiddenInputId);
                                    if (hiddenInput) {
                                        hiddenInput.value = data.file;
                                    }

                                    modal.style.display = "none";
                                } else {
                                    alert("Upload Error: " + (data.message || "Unknown error"));
                                }

                                loader.style.display = "none";

                                if (croppers[currentInputId]) {
                                    croppers[currentInputId].destroy();
                                    croppers[currentInputId] = null;
                                }
                            })
                            .catch(error => {
                                console.error('Upload Error:', error);
                                alert("Upload failed!");
                                loader.style.display = "none";
                            });
                }, 'image/webp', 0.8);
            });
        });


    </script>
</body>

</html>