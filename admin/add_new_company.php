<?php
include './headerLink.php';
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

            <section role="main" class="content-body content-body-modern mt-0">
                <header class="page-header page-header-left-inline-breadcrumb">
                    <h2 class="font-weight-bold text-6">Add New Report</h2>
                    <div class="right-wrapper">
                        <ol class="breadcrumbs">

                            <li><span>Home</span></li>

                            <li><span>Report Card</span></li>
                        </ol>

                        <a class="sidebar-right-toggle" data-open="sidebar-right"><i class="fas fa-chevron-left"></i></a>
                    </div>
                </header>
               
                <!-- start: page -->

                <form action="insert_company" method="post" enctype="multipart/form-data">
                    <div class="row clearfix mt-2">
                        <div class="col-md-12">
                            <div class="row clearfix">
                                <div class="col-md-3 mb-3">
                                    <label for="img1">Image </label>
                                    <div class="form-group">
                                        <div class="form-line">
                                            <input type="file" id="inputImage" accept="image/*">
                                            <input id="image-name" style="display: none" type="text" name="company_image"/>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-5 mb-5">
                                    <label for="vgl_number">Heading</label>
                                    <div class="form-group">
                                        <div class="form-line">
                                            <input type="text" class="form-control" name="heading"">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-4">
                                    <label for="vgl_number">Sub Heading</label>
                                    <div class="form-group">
                                        <div class="form-line">
                                            <input type="text" class="form-control" name="sub-heading"">
                                        </div>
                                    </div>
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

    let cropper = null;

    const imageElement = document.getElementById('image');
    const inputImage = document.getElementById('inputImage');
    const modal = document.getElementById('myModal');
    const closeModalButton = document.getElementById('closeModal');

    /* =========================
       CLOSE MODAL
    ========================== */
    closeModalButton.addEventListener('click', () => {
        modal.style.display = "none";

        if (cropper) {
            cropper.destroy();
            cropper = null;
        }
    });

    /* =========================
       IMAGE SELECTION
    ========================== */
    inputImage.addEventListener('change', (event) => {
        const files = event.target.files;

        if (!files || !files.length) return;

        const reader = new FileReader();
        reader.onload = (e) => {
            imageElement.src = e.target.result;
            modal.style.display = "block";
        };
        reader.readAsDataURL(files[0]);
    });

    /* =========================
       INIT CROPPER
    ========================== */
    imageElement.addEventListener('load', () => {

        if (cropper) {
            cropper.destroy();
            cropper = null;
        }

        cropper = new Cropper(imageElement, {
            aspectRatio: 1124 / 660,
            viewMode: 1,
            dragMode: 'move',
            cropBoxResizable: false,
            cropBoxMovable: true,
            autoCropArea: 1,
            background: false,
            ready() {
                this.cropper.setCropBoxData({
                    left: 0,
                    top: 0,
                    width: 1124,
                    height: 660
                });
            }
        });
    });

    /* =========================
       CROP & UPLOAD
    ========================== */
    document.getElementById('cropButton').addEventListener('click', () => {

        if (!cropper) {
            alert('Please select an image first');
            return;
        }

        $('#img_loader').show();

        const canvas = cropper.getCroppedCanvas({
            width: 1124,
            height: 660
        });

        canvas.toBlob((blob) => {

            const formData = new FormData();
            formData.append('croppedImage', blob, 'company.webp');

            fetch('insertComapyImage.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(data => {
                $('#img_loader').hide();
                document.getElementById('image-name').value = data;
                modal.style.display = "none";
            })
            .catch(error => {
                $('#img_loader').hide();
                console.error('Upload Error:', error);
            });

        }, 'image/webp', 0.8);
    });

    /* =========================
       CLOSE MODAL ON OUTSIDE CLICK
    ========================== */
    window.onclick = function (event) {
        if (event.target === modal) {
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