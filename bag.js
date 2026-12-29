
console.log("PAILA BAG JS IS LOADED");

// ======================================
// 1. SELECT HTML ELEMENTS
// ======================================

const cartCount = document.getElementById("cartCount");
const bagItems = document.getElementById("bagItems");
const bagSubtotal = document.getElementById("bagSubtotal");
const bagTotal = document.getElementById("bagTotal");
const checkoutButton = document.getElementById("checkoutButton");

let cart = [];

// ======================================
// 2. FORMAT PRICE
// ======================================

function formatPrice(price) {
    return "Rs. " + Number(price).toLocaleString("en-IN");
}

// ======================================
// 3. LOAD BAG FROM DATABASE
// ======================================

async function loadBag() {

    try {

        const response = await fetch("get_cart.php");
        const result = await response.json();

        if (!result.success) {
            alert(result.message || "Unable to load your Bag.");
            return;
        }

        cart = result.items;

        displayBag();

    } catch (error) {

        console.error("Loading Bag Error:", error);
        bagItems.innerHTML = "<p>Unable to load your Bag. Please try again.</p>";

    }

}

// ======================================
// 4. DISPLAY BAG ITEMS
// ======================================

function displayBag() {

    if (cartCount) {
        cartCount.textContent = cart.reduce(
            (total, item) => total + item.quantity,
            0
        );
    }

    const subtotal = cart.reduce(
        (total, item) => total + item.price * item.quantity,
        0
    );

    bagSubtotal.textContent = formatPrice(subtotal);
    bagTotal.textContent = formatPrice(subtotal);

    if (cart.length === 0) {

        bagItems.innerHTML = `
            <div class="empty-bag">
                <h3>Your shopping bag is empty.</h3>
                <p>Discover your favourite styles at PAILA.</p>
            </div>
        `;

        return;
    }

    bagItems.innerHTML = cart.map(item => `

        <div class="bag-item">

            <img src="${item.image}" alt="${item.name}">

            <div class="bag-item-info">

                <h3>${item.name}</h3>

                <p>Size: ${item.size}</p>

                <p class="item-price">
                    ${formatPrice(item.price)}
                </p>

                <div class="quantity-control">

                    <button
                        type="button"
                        class="decrease"
                        data-id="${item.id}"
                        data-size="${item.size}">
                        −
                    </button>

                    <span>${item.quantity}</span>

                    <button
                        type="button"
                        class="increase"
                        data-id="${item.id}"
                        data-size="${item.size}">
                        +
                    </button>

                </div>

                <button
                    type="button"
                    class="remove-item"
                    data-id="${item.id}"
                    data-size="${item.size}">
                    REMOVE
                </button>

            </div>

        </div>

    `).join("");

}

// ======================================
// 5. UPDATE QUANTITY IN DATABASE
// ======================================

async function updateQuantity(item, newQuantity) {

    const formData = new FormData();

    formData.append("product_id", item.id);
    formData.append("size", item.size);
    formData.append("quantity", newQuantity);

    try {

        const response = await fetch("update_cart.php", {
            method: "POST",
            body: formData
        });

        const result = await response.json();

        if (!result.success) {
            alert(result.message || "Unable to update quantity.");
            return;
        }

        await loadBag();

    } catch (error) {

        console.error("Update Error:", error);
        alert("Something went wrong. Please try again.");

    }

}

// ======================================
// 6. REMOVE ITEM FROM DATABASE
// ======================================

async function removeItem(item) {

    const formData = new FormData();

    formData.append("product_id", item.id);
    formData.append("size", item.size);

    try {

        const response = await fetch("remove_from_cart.php", {
            method: "POST",
            body: formData
        });

        const result = await response.json();

        if (!result.success) {
            alert(result.message || "Unable to remove item.");
            return;
        }

        await loadBag();

    } catch (error) {

        console.error("Remove Error:", error);
        alert("Something went wrong. Please try again.");

    }

}

// ======================================
// 7. HANDLE BAG BUTTONS
// ======================================

bagItems.addEventListener("click", function(event) {

    const button = event.target.closest("button");

    if (!button) return;

    const id = button.dataset.id;
    const size = button.dataset.size;

    const item = cart.find(product =>
        String(product.id) === String(id) &&
        product.size === size
    );

    if (!item) return;

    if (button.classList.contains("increase")) {

        updateQuantity(item, item.quantity + 1);

    }

    else if (button.classList.contains("decrease")) {

        if (item.quantity > 1) {
            updateQuantity(item, item.quantity - 1);
        } else {
            removeItem(item);
        }

    }

    else if (button.classList.contains("remove-item")) {

        removeItem(item);

    }

});

// ======================================
// 8. CHECKOUT BUTTON
// ======================================

if (checkoutButton) {

    checkoutButton.addEventListener("click", function() {

        if (cart.length === 0) {
            alert("Your shopping bag is empty!");
            return;
        }

        window.location.href = "checkout.php";

    });

}

// ======================================
// 9. INITIAL LOAD
// ======================================

loadBag();
