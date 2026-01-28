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

                if ($result->num_rows > 0) {
                    ?>
                    <section role="main" class="content-body content-body-modern mt-0">
                        <header class="page-header page-header-left-inline-breadcrumb">
                            <h2 class="font-weight-bold text-6">This Company Details Already Added, Please Check</h2>
                        </header>
                        <a href="view_company_details" class="btn btn-default mt-2">View Company Details</a>
                    </section>
                    <?php
                } else {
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

                        <?php
                        require_once './DB.php';
                        $sql = "SELECT * FROM company WHERE id = ?";
                        $stmt = $conn->prepare($sql);
                        $stmt->bind_param("i", $cid);
                        $stmt->execute();
                        $row = $stmt->get_result()->fetch_assoc();
                        ?>

                        <form action="insert_company_details" method="post" enctype="multipart/form-data">

                            <!-- REQUIRED -->
                            <input type="hidden" name="cid" value="<?= $row['id']; ?>">

                            <div class="row mt-3">

                                <!-- Company Name (display only) -->
                                <div class="col-md-6 mb-3">
                                    <label>Company Name</label>
                                    <input type="text"
                                           class="form-control"
                                           value="<?= htmlspecialchars($row['heading']); ?>"
                                           readonly>
                                </div>

                                <!-- Logo (optional) -->
                                <div class="col-md-6 mb-3">
                                    <label>Company Logo <small class="text-muted">(Optional)</small></label>
                                    <input type="file"
                                           class="form-control"
                                           name="company_logo"
                                           accept="image/*">
                                </div>

                                <!-- Company Content -->
                                <div class="col-md-12 mb-4">
                                    <label>Company Description</label>
                                    <textarea class="form-control"
                                              name="company_text"
                                              rows="5"
                                              placeholder="Enter company details"></textarea>
                                </div>

                            </div>

                            <!-- IMAGES (CROPPED) -->
                            <div class="row">

                                <?php for ($i = 1; $i <= 8; $i++): ?>
                                    <div class="col-md-3 mb-4">
                                        <label>Image <?= $i; ?></label>
                                        <input type="file"
                                               class="form-control"
                                               id="inputImage<?= $i; ?>"
                                               accept="image/*">

                                        <!-- MUST MATCH PHP -->
                                        <input type="hidden"
                                               name="image<?= $i; ?>"
                                               id="image-name<?= $i; ?>">
                                    </div>
                                <?php endfor; ?>

                            </div>

                            <!-- OPTIONAL TEXT FIELDS -->
                            <div class="row">

                                <div class="col-md-12 mb-3">
                                    <label>Short Text (Optional)</label>
                                    <textarea class="form-control"name="short_text" rows="3" placeholder="Enter Short details"></textarea>
                                   
                                </div>

                                <div class="col-md-12 mb-3">
                                    <label>Bottom Text (Optional)</label>
                                    <textarea class="form-control"name="bottom_text" rows="5" placeholder="Enter Bottom details"></textarea>
                                   
                                </div>

                            </div>

                            <!-- SUBMIT -->
                            <div class="row mt-3">
                                <div class="col-md-3">
                                    <button type="submit" class="btn btn-success px-4">
                                        Save Details
                                    </button>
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
            let currentInputId = ""; // Track kaunse input ka crop ho raha hai

            const modal = document.getElementById('myModal');
            const imageElement = document.getElementById('image');
            const closeModalButton = document.getElementById('closeModal');
            const cropButton = document.getElementById('cropButton');
            const loader = document.getElementById('img_loader');
            loader.style.display = "none"; // Default loader hide rahega

            function handleFileChange(event, inputId, aspectRatio) {
                currentInputId = inputId; // Store current input ID
                const files = event.target.files;
                if (files.length > 0) {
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
                    };
                    reader.readAsDataURL(files[0]);
                }
            }

            // Image Inputs Handling
            document.getElementById('inputImage1').addEventListener('change', (e) => handleFileChange(e, 'inputImage1', 1715 / 495));
            document.getElementById('inputImage2').addEventListener('change', (e) => handleFileChange(e, 'inputImage2', 520 / 410));
             document.getElementById('inputImage3').addEventListener('change', (e) => handleFileChange(e, 'inputImage3', 1063 / 660));

            document.getElementById('inputImage4').addEventListener('change', (e) => handleFileChange(e, 'inputImage4', 1715 / 660));

            document.getElementById('inputImage5').addEventListener('change', (e) => handleFileChange(e, 'inputImage5', 520 / 410));

            document.getElementById('inputImage6').addEventListener('change', (e) => handleFileChange(e, 'inputImage6', 1063 / 660));

            document.getElementById('inputImage7').addEventListener('change', (e) => handleFileChange(e, 'inputImage7', 1063 / 660));

            document.getElementById('inputImage8').addEventListener('change', (e) => handleFileChange(e, 'inputImage8', 520 / 410));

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

                loader.style.display = "block"; // Show loader

                const canvas = croppers[currentInputId].getCroppedCanvas();
                canvas.toBlob((blob) => {
                    const formData = new FormData();
                    formData.append('croppedImage', blob, currentInputId + ".webp");

                    // ✅ Fix: imageIndex pass karna zaroori hai taaki correct resolution apply ho
                    let imageIndex = parseInt(currentInputId.replace("inputImage", ""));
                    formData.append('imageIndex', imageIndex);

                    fetch('insertComapyDetailsImage.php', {
                        method: 'POST',
                        body: formData,
                    })
                            .then(response => response.json()) // ✅ JSON response handle karega
                            .then(data => {
                                console.log("Server Response:", data);
                                if (data.status === "success") {
                                    // ✅ Fix: Hidden input field ka correct ID select karo
                                    let hiddenInputId = "image-name" + imageIndex;
                                    let hiddenInput = document.getElementById(hiddenInputId);

                                    if (hiddenInput) {
                                        hiddenInput.value = data.file; // Cropped image ka naam save karo
                                    } else {
                                        console.error("Hidden input field not found:", hiddenInputId);
                                    }

                                    modal.style.display = "none";
                                } else {
                                    alert("Upload Error: " + (data.message || "Unknown error"));
                                }

                                loader.style.display = "none"; // Hide loader

                                if (croppers[currentInputId]) {
                                    croppers[currentInputId].destroy();
                                    croppers[currentInputId] = null;
                                }
                            })
                            .catch(error => {
                                console.error('Upload Error:', error);
                                alert("Upload failed!");
                                loader.style.display = "none"; // Hide loader
                            });
                }, 'image/webp', 0.8);
            });
        });

    </script>
</body>

</html>