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
            aspectRatio: 16 / 9, // Set the aspect ratio (e.g., 16:9)
            viewMode: 1,
            cropBoxResizable: true, // Allow resizing of the crop box
            cropBoxMovable: true, // Allow moving of the crop box
            ready: function () {
                const cropper = this.cropper;
                cropper.setCropBoxData({
                    left: 0,
                    top: 0,
                    width: 800, // Fixed width
                    height: 450 // Fixed height
                });
            }
        });
    });

    // Handle cropping and uploading
    document.getElementById('cropButton').addEventListener('click', () => {
        $('#img_loader').show();
        const canvas = cropper.getCroppedCanvas({
            width: 800, // Fixed width
            height: 450 // Fixed height
        });

        // Convert the canvas to a JPEG Blob
        canvas.toBlob((blob) => {
            const formData = new FormData();
            formData.append('croppedImage', blob, 'cropped_image.jpg'); // Specify the filename

            // Send the cropped image to the server
            fetch('upload.php', {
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
        }, 'image/jpeg', 0.9); // Specify the format and quality (0.9 is 90% quality)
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
