document.addEventListener('DOMContentLoaded', () => {

    // --- Mobile Navigation Toggle ---
    const hamburgerMenu = document.getElementById('hamburger-menu');
    const mainNav = document.getElementById('main-nav');
    const body = document.body;

    if (hamburgerMenu && mainNav) {
        hamburgerMenu.addEventListener('click', () => {
            hamburgerMenu.classList.toggle('is-active');
            mainNav.classList.toggle('is-active');
            body.classList.toggle('no-scroll');
        });
    }

    // --- On-Load Staggered Animation ---
    // This adds the 'is-visible' class to elements with 'animate-on-load'
    // after a staggered delay, triggering the CSS animation.
    const animatedElements = document.querySelectorAll('.animate-on-load');
    const onLoadStagger = 50; // Delay in ms between each element animation

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry, index) => {
            if (entry.isIntersecting) {
                setTimeout(() => {
                    entry.target.classList.add('is-visible');
                }, index * onLoadStagger);
                observer.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.1
    });

    animatedElements.forEach(el => {
        observer.observe(el);
    });

    // --- Modern Image Uploader with Preview ---
    const uploader = document.getElementById('imageUploader');
    if (uploader) {
        const input = document.getElementById('image');
        const preview = document.getElementById('imagePreview');
        const removeBtn = document.getElementById('removeImageBtn');
        const removeCurrentImageInput = document.getElementById('removeCurrentImage');

        // Store the original image from the server to check against later
        const originalImage = preview.style.backgroundImage;

        const updateUploaderState = () => {
            // Check if the preview has a background image set that isn't empty
            if (preview.style.backgroundImage && preview.style.backgroundImage !== 'none' && preview.style.backgroundImage !== 'url("")') {
                uploader.classList.add('has-image');
            } else {
                uploader.classList.remove('has-image');
            }
        };

        input.addEventListener('change', () => {
            const file = input.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = (e) => {
                    preview.style.backgroundImage = `url(${e.target.result})`;
                    updateUploaderState();
                    // If a new file is chosen, we are NOT removing the current one, but replacing it.
                    // The backend handles the replacement. Setting this to 0 prevents accidental deletion.
                    if (removeCurrentImageInput) {
                        removeCurrentImageInput.value = '0';
                    }
                };
                reader.readAsDataURL(file);
            }
        });

        removeBtn.addEventListener('click', () => {
            input.value = ''; // Clear the file input
            preview.style.backgroundImage = 'none'; // Remove the preview
            updateUploaderState();

            // If an original image was present from the server, signal to the backend
            // that it should be removed and replaced with the default.
            if (removeCurrentImageInput && originalImage && originalImage !== 'none' && originalImage !== 'url("")') {
                removeCurrentImageInput.value = '1';
            }
        });

        // Set initial state on page load
        updateUploaderState();
    }
});