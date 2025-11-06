document.addEventListener('DOMContentLoaded', function() {
    // Check if we're on page 2 (DOM page)
    const img1 = document.getElementById('img1');
    
    if (img1) {
        // Get DOM elements for page 2
        const img2 = document.getElementById('img2');
        const img3 = document.getElementById('img3');
        const basket = document.getElementById('basket');
        const basketstat = document.getElementById('basketstat');
        const chtext = document.getElementById('chtext');
        const bccol = document.getElementById('bccol');
        const text1 = document.getElementById('text1');

        const colorPopup = document.getElementById('colorPopup');
        const colorInput = document.getElementById('colorInput');
        const cancelBtn = document.getElementById('cancelBtn');
        const okBtn = document.getElementById('okBtn');

        let colorChangeMode = '';
        let flowerCount = 0;

        // Function to add flower to basket
        function addFlowerToBasket(imgSrc) {
            const newFlower = document.createElement('img');
            newFlower.src = imgSrc;
            newFlower.style.cursor = 'pointer';
            newFlower.style.margin = '5px';
            
            // Add click event to remove flower
            newFlower.addEventListener('click', function() {
                basket.removeChild(newFlower);
                flowerCount--;
                updateBasketStatus();
            });
            
            basket.appendChild(newFlower);
            flowerCount++;
            updateBasketStatus();
        }

        // Function to update basket status
        function updateBasketStatus() {
            basketstat.textContent = `The flower basket currently contain ${flowerCount} flowers`;
        }

        // Function to show popup
        function showPopup(mode) {
            colorChangeMode = mode;
            colorInput.value = '';
            colorPopup.style.display = 'flex';
            colorInput.focus();
        }

        // Function to hide popup
        function hidePopup() {
            colorPopup.style.display = 'none';
        }

        // Add event listeners to images
        img1.addEventListener('click', function() {
            addFlowerToBasket(img1.src);
        });

        img2.addEventListener('click', function() {
            addFlowerToBasket(img2.src);
        });

        img3.addEventListener('click', function() {
            addFlowerToBasket(img3.src);
        });

        // Change text color button
        chtext.addEventListener('click', function() {
            showPopup('text');
        });

        // Change background color button
        bccol.addEventListener('click', function() {
            showPopup('background');
        });

        // Cancel button
        cancelBtn.addEventListener('click', function() {
            hidePopup();
        });

        // OK button
        okBtn.addEventListener('click', function() {
            const color = colorInput.value.trim();
            
            if (color) {
                if (colorChangeMode === 'text') {
                    text1.style.color = color;
                } else if (colorChangeMode === 'background') {
                    document.body.style.backgroundColor = color;
                }
            }
            
            hidePopup();
        });

        // Enter key support
        colorInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                okBtn.click();
            }
        });

        // Close popup when clicking outside
        colorPopup.addEventListener('click', function(e) {
            if (e.target === colorPopup) {
                hidePopup();
            }
        });
    }
});