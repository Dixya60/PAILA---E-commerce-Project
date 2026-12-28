// ========================================
// PAILA ACCOUNT MENU
// ========================================

document.addEventListener("DOMContentLoaded", function () {

    const accountIcon = document.getElementById("accountIcon");
    const accountMenu = document.getElementById("accountMenu");


    // Check if elements exist
    if (!accountIcon || !accountMenu) {
        console.log("Account elements not found.");
        return;
    }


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



/* ================= ABOUT PAGE ACCORDION ================= */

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

// For trending section in home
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