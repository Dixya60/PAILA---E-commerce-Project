
// ========================================
// PAILA LOGIN CHECK
// ========================================

function checkHomeLogin(action) {

    if (window.PAILA_LOGGED_IN) {
        return true;
    }

    let message = "";

    if (action === "wishlist") {
        message = "Please log in first to access your Wishlist.\n\nDo you want to go to the login page?";
    }
    else if (action === "bag") {
        message = "Please log in first to access your Bag.\n\nDo you want to go to the login page?";
    }
    else if (action === "orders") {
        message = "Please log in first to access your Orders.\n\nDo you want to go to the login page?";
    }

    if (confirm(message)) {
        window.location.href = "login.php";
    }

    return false;
}

// ========================================
// PAILA ACCOUNT MENU
// ========================================

document.addEventListener("DOMContentLoaded", function () {

    const accountIcon = document.getElementById("accountIcon");
    const accountMenu = document.getElementById("accountMenu");

    if (accountIcon && accountMenu) {

        // Click user icon
        accountIcon.addEventListener("click", function (event) {

            event.stopPropagation();

            accountMenu.classList.toggle("show");

        });

        // Prevent menu clicks from closing the menu
        accountMenu.addEventListener("click", function (event) {

            event.stopPropagation();

        });

        // Click anywhere outside
        document.addEventListener("click", function () {

            accountMenu.classList.remove("show");

        });

    }

});


// ========================================
// PAILA LOGIN USERNAME
// ========================================

const usernameInput = document.getElementById("username");
const loginName = document.getElementById("loginName");

if (usernameInput && loginName) {

    usernameInput.addEventListener("input", function () {

        loginName.textContent = usernameInput.value;

    });

}


// ========================================
// ABOUT PAGE ACCORDION
// ========================================

const detailButtons = document.querySelectorAll(".detail-button");

detailButtons.forEach(button => {

    button.addEventListener("click", () => {

        const currentItem = button.parentElement;

        document.querySelectorAll(".detail-item").forEach(item => {

            if (item !== currentItem) {
                item.classList.remove("active");
            }

        });

        currentItem.classList.toggle("active");

    });

});


// ========================================
// PAILA TRENDING PRODUCTS SLIDER
// ========================================

document.addEventListener("DOMContentLoaded", function () {

    const trendingProducts = document.getElementById("trendingProducts");
    const nextButton = document.querySelector(".next-btn");

    if (trendingProducts && nextButton) {

        nextButton.addEventListener("click", function () {

            trendingProducts.scrollBy({
                left: 300,
                behavior: "smooth"
            });

        });

    }

});


// ========================================
// PAILA HOME PAGE WISHLIST
// ========================================

let homeWishlist = [];


// Load Wishlist from database
async function loadHomeWishlist() {

    // Guests should see unselected hearts
    if (!window.PAILA_LOGGED_IN) {
        homeWishlist = [];
        return;
    }

    try {

        const response = await fetch("get_wishlist.php");
        const data = await response.json();

        if (data.success) {

            homeWishlist = data.items.map(item => String(item.id));

            updateHomeWishlistHearts();

        }

    } catch (error) {

        console.error("Wishlist loading failed:", error);

    }

}


// Update heart appearance
function updateHomeWishlistHearts() {

    const heartButtons = document.querySelectorAll(".wishlist-heart");

    heartButtons.forEach(button => {

        const productId = String(button.dataset.productId);

        if (homeWishlist.includes(productId)) {

            button.textContent = "♥";
            button.classList.add("active");

        } else {

            button.textContent = "♡";
            button.classList.remove("active");

        }

    });

}


// Add or remove product from Wishlist
async function toggleHomeWishlist(productId, button) {

    // Guest login check
    if (!window.PAILA_LOGGED_IN) {

        checkHomeLogin("wishlist");

        return;

    }

    const isAlreadyAdded = homeWishlist.includes(String(productId));

    const formData = new FormData();
    formData.append("product_id", productId);

    const url = isAlreadyAdded
        ? "remove_from_wishlist.php"
        : "add_to_wishlist.php";

    try {

        const response = await fetch(url, {
            method: "POST",
            body: formData
        });

        const data = await response.json();

        if (data.success) {

            if (isAlreadyAdded) {

                homeWishlist = homeWishlist.filter(
                    id => id !== String(productId)
                );

            } else {

                homeWishlist.push(String(productId));

            }

            updateHomeWishlistHearts();

        } else {

            alert(data.message || "Something went wrong. Please try again.");

        }

    } catch (error) {

        alert("Unable to update Wishlist. Please try again.");

        console.error("Wishlist update failed:", error);

    }

}


// Handle heart clicks
document.addEventListener("DOMContentLoaded", function () {

    const heartButtons = document.querySelectorAll(".wishlist-heart");

    heartButtons.forEach(button => {

        button.addEventListener("click", function () {

            const productId = this.dataset.productId;

            toggleHomeWishlist(productId, this);

        });

    });

    // Load saved Wishlist items
    loadHomeWishlist();

});
 

