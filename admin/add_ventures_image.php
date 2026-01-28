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
                $check_sql = "SELECT * FROM venture WHERE cid = ?";
                $stmt = $conn->prepare($check_sql);
                $stmt->bind_param("i", $cid);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result->num_rows > 0) {
                    ?>
                    <section role="main" class="content-body content-body-modern mt-0">
                        <header class="page-header page-header-left-inline-breadcrumb">
                            <h2 class="font-weight-bold text-6">Company Venture Image Already Added, Please Check</h2>
                        </header>
                        <a href="view_venture" class="btn btn-default mt-2">View Venture</a>
                    </section>
                    <?php
                } else {
                    ?>
                    <section role="main" class="content-body content-body-modern mt-0">
                        <header class="page-header page-header-left-inline-breadcrumb">
                            <h2 class="font-weight-bold text-6">Add New Report</h2>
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
                        $sql = "SELECT * FROM company WHERE id= $cid";
                        $sql_result = mysqli_query($conn, $sql);
                        $row = mysqli_fetch_array($sql_result);
                        ?>
                        <form action = "insert_venture" method = "post" enctype = "multipart/form-data">
                            <div class = "row clearfix mt-2">

                                <!--✅ Logo Upload (No Crop) -->

                                <div class = "col-md-4 col-lg-4 mb-3">

                                    <label for = "company_logo">Company Name</label>
                                    <input type = "text" class="form-control hidden" value="<?php echo $row['id']; ?>" name = "cid">
                                    <input type = "text" class="form-control" value="<?php echo $row['heading']; ?>" name = "company_name"">
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label for="img1">Image </label>
                                    <div class="form-group">
                                        <div class="form-line">
                                            <input type="file" id="inputImage" accept="image/*">
                                            <input id="image-name" style="display: none" type="text" name="company_image"/>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="row clearfix">
                                <div class="col-xs-12 col-md-3 col-lg-3">
                                    <input class="btn btn-secondary btn-md font-weight-semibold btn-py-2 px-4" type="submit" value="Upload" name="vgl_report_submit">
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
        $(document).ready(function () {
            $('#img_loader').hide();
            let cropper;
            const imageElement = document.getElementById('image');
            const inputImage = document.getElementById('inputImage');
            const modal = document.getElementById('myModal');
            const openModalButton = document.getElementById('openModal');
            const closeModalButton = document.getElementById('closeModal');


            // Close modal
            closeModalButton.addEventListener('click', () => {
                modal.style.display = "none";
                if (cropper) {
                    cropper.destroy();
                    cropper = null;
                }
            });

            // Handle image selection
            inputImage.addEventListener('change', (event) => {
                const files = event.target.files;
                const done = (url) => {
                    imageElement.src = url;
                };
                if (files && files.length > 0) {
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        done(e.target.result);
                        modal.style.display = "block"; // Show modal when image is loaded
                    };
                    reader.readAsDataURL(files[0]);
                }
            });

            // Initialize Cropper.js when the image is loaded
            imageElement.addEventListener('load', () => {
                cropper = new Cropper(imageElement, {
                    aspectRatio: 14.2 / 4, // Set the aspect ratio (e.g., 16:9)
                    viewMode: 1,
                    cropBoxResizable: true, // Allow resizing of the crop box
                    cropBoxMovable: true, // Allow moving of the crop box
                    ready: function () {
                        const cropper = this.cropper;
                        cropper.setCropBoxData({
                            left: 0,
                            top: 0,
                            width: 1280, // Fixed width
                            height: 360 // Fixed height
                        });
                    }
                });
            });

            // Handle cropping and uploading
            document.getElementById('cropButton').addEventListener('click', () => {
                $('#img_loader').show();
                const canvas = cropper.getCroppedCanvas({
                    width: 1280, // Fixed width
                    height: 360 // Fixed height
                });

                // Convert the canvas to a JPEG Blob
                canvas.toBlob((blob) => {
                    const formData = new FormData();
                    formData.append('croppedImage', blob, 'venture.webp'); // Specify the filename

                    // Send the cropped image to the server
                    fetch('insertVentureImage.php', {
                        method: 'POST',
                        body: formData,
                    })
                            .then(response => response.text())
                            .then(data => {
                                $('#img_loader').hide();
                                document.getElementById('image-name').value = data;
                                modal.style.display = "none"; // Close modal after upload
                            })
                            .catch(error => {
                                console.error('Error:', error);
                            });
                }, 'image/webp', 0.8); // Specify the format and quality (0.9 is 90% quality)
            });

            // Close modal when clicking outside of it
            window.onclick = function (event) {
                if (event.target == modal) {
                    modal.style.display = "none";
                    if (cropper) {
                        cropper.destroy();
                        cropper = null;
                    }
                }
            };
        });



    </script>
</body>

</html>