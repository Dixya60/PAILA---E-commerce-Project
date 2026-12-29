
console.log("PAILA WISHLIST JS IS LOADED");

// ======================================
// 1. GET WISHLIST FROM MYSQL
// ======================================

let wishlist = [];

const wishlistItems = document.getElementById("wishlistItems");


// ======================================
// 2. FORMAT PRICE
// ======================================

function formatPrice(price) {
    return "Rs. " + Number(price).toLocaleString("en-IN");
}


// Safely display database values
function escapeHTML(value) {
    return String(value ?? "").replace(/[&<>"']/g, character => ({
        "&": "&amp;",
        "<": "&lt;",
        ">": "&gt;",
        '"': "&quot;",
        "'": "&#039;"
    })[character]);
}


// ======================================
// 3. UPDATE BAG COUNT FROM DATABASE
// ======================================

async function updateBagCount() {

    const cartCount = document.getElementById("cartCount");

    if (!cartCount) return;

    try {

        const response = await fetch("get_cart.php");
        const result = await response.json();

        if (result.success) {

            const totalItems = result.items.reduce(
                (total, item) => total + Number(item.quantity),
                0
            );

            cartCount.textContent = totalItems;

        }

    } catch (error) {

        console.error("Bag Count Error:", error);

    }

}


// ======================================
// 4. LOAD WISHLIST FROM MYSQL
// ======================================

async function loadWishlist() {

    try {

        const response = await fetch("get_wishlist.php");
        const result = await response.json();

        if (result.success) {

            wishlist = result.items;

            displayWishlist();

        } else {

            wishlist = [];
            displayWishlist();

            console.error("Wishlist loading failed:", result.message);

        }

    } catch (error) {

        console.error("Wishlist loading error:", error);

        wishlistItems.innerHTML = `
            <div class="empty-wishlist">
                <h2>Unable to load Wishlist</h2>
                <p>Please refresh the page and try again.</p>
            </div>
        `;

    }

}


// ======================================
// 5. DISPLAY WISHLIST
// ======================================

function displayWishlist() {

    if (!wishlistItems) return;

    if (wishlist.length === 0) {

        wishlistItems.innerHTML = `
            <div class="empty-wishlist">
                <h2>Your wishlist is empty</h2>
                <p>Save your favourite shoes and they will appear here.</p>
                <a href="shop.php">EXPLORE SHOP</a>
            </div>
        `;

        return;
    }

    wishlistItems.innerHTML = wishlist.map(product => `

        <div class="wishlist-card">

            <div class="wishlist-image">
                <img
                    src="${escapeHTML(product.image)}"
                    alt="${escapeHTML(product.name)}">
            </div>

            <div class="wishlist-details">

                <h3>${escapeHTML(product.name)}</h3>

                <p>${formatPrice(product.price)}</p>

                <label for="size-${escapeHTML(product.id)}">
                    SELECT SIZE
                </label>

                <select
                    class="wishlist-size"
                    id="size-${escapeHTML(product.id)}">

                    <option value="">Choose size</option>
                    <option value="36">36</option>
                    <option value="37">37</option>
                    <option value="38">38</option>
                    <option value="39">39</option>
                    <option value="40">40</option>
                    <option value="41">41</option>
                    <option value="42">42</option>

                </select>

                <button
                    type="button"
                    class="add-wishlist-bag"
                    data-id="${escapeHTML(product.id)}">

                    ADD TO BAG

                </button>

                <button
                    type="button"
                    class="remove-wishlist"
                    data-id="${escapeHTML(product.id)}">

                    REMOVE

                </button>

            </div>

        </div>

    `).join("");

}


// ======================================
// 6. HANDLE WISHLIST BUTTONS
// ======================================

wishlistItems.addEventListener("click", async function(event) {

    const button = event.target.closest("button");

    if (!button) return;

    const productId = String(button.dataset.id);


    // ==================================
    // REMOVE FROM WISHLIST (MYSQL)
    // ==================================

    if (button.classList.contains("remove-wishlist")) {

        const formData = new FormData();

        formData.append("product_id", productId);

        try {

            const response = await fetch("remove_from_wishlist.php", {
                method: "POST",
                body: formData
            });

            const result = await response.json();

            if (result.success) {

                wishlist = wishlist.filter(
                    product => String(product.id) !== productId
                );

                displayWishlist();

            } else {

                alert(result.message || "Unable to remove product.");

            }

        } catch (error) {

            console.error("Wishlist Remove Error:", error);

            alert("Something went wrong. Please try again.");

        }

        return;
    }


    // ==================================
    // ADD TO BAG (MYSQL)
    // ==================================

    if (button.classList.contains("add-wishlist-bag")) {

        const product = wishlist.find(
            item => String(item.id) === productId
        );

        if (!product) return;

        const sizeSelect = document.getElementById(`size-${productId}`);

        const selectedSize = sizeSelect.value;

        if (!selectedSize) {

            alert("Please select a shoe size first!");

            return;

        }

        try {

            const formData = new FormData();

            formData.append("product_id", product.id);
            formData.append("size", selectedSize);
            formData.append("quantity", 1);

            const response = await fetch("add_to_cart.php", {
                method: "POST",
                body: formData
            });

            const result = await response.json();

            if (result.success) {

                await updateBagCount();

                alert(product.name + " added to your Bag!");

            } else {

                alert(result.message || "Unable to add product to your Bag.");

            }

        } catch (error) {

            console.error("Wishlist to Bag Error:", error);

            alert("Something went wrong. Please try again.");

        }

    }

});


// ======================================
// 7. INITIAL DISPLAY
// ======================================

loadWishlist();
updateBagCount();
