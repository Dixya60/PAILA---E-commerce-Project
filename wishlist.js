
console.log("PAILA WISHLIST JS IS LOADED");

// GET WISHLIST
let wishlist = JSON.parse(localStorage.getItem("pailaWishlist")) || [];

// GET ELEMENT
const wishlistItems = document.getElementById("wishlistItems");

// FORMAT PRICE
function formatPrice(price) {
    return "Rs. " + Number(price).toLocaleString("en-IN");
}

// UPDATE BAG COUNT
function updateBagCount() {
    const cart = JSON.parse(localStorage.getItem("pailaCart")) || [];
    const cartCount = document.getElementById("cartCount");

    if (cartCount) {
        cartCount.textContent = cart.reduce(
            (total, item) => total + item.quantity,
            0
        );
    }
}

// DISPLAY WISHLIST
function displayWishlist() {

    wishlist = JSON.parse(localStorage.getItem("pailaWishlist")) || [];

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
                <img src="${product.image}" alt="${product.name}">
            </div>

            <div class="wishlist-details">

                <h3>${product.name}</h3>

                <p>${formatPrice(product.price)}</p>

                <label for="size-${product.id}">SELECT SIZE</label>

                <select class="wishlist-size" id="size-${product.id}">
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
                    data-id="${product.id}">
                    ADD TO BAG
                </button>

                <button
                    type="button"
                    class="remove-wishlist"
                    data-id="${product.id}">
                    REMOVE
                </button>

            </div>

        </div>
    `).join("");
}

// HANDLE WISHLIST BUTTONS
wishlistItems.addEventListener("click", function(event) {

    const button = event.target.closest("button");

    if (!button) return;

    const productId = button.dataset.id;

    // REMOVE FROM WISHLIST
    if (button.classList.contains("remove-wishlist")) {

        wishlist = wishlist.filter(item => item.id !== productId);

        localStorage.setItem("pailaWishlist", JSON.stringify(wishlist));

        displayWishlist();
        return;
    }

    // ADD TO BAG
    if (button.classList.contains("add-wishlist-bag")) {

        const product = wishlist.find(item => item.id === productId);

        const sizeSelect = document.getElementById(`size-${productId}`);
        const selectedSize = sizeSelect.value;

        if (!selectedSize) {
            alert("Please select a shoe size first!");
            return;
        }

        let cart = JSON.parse(localStorage.getItem("pailaCart")) || [];

        const existingItem = cart.find(item =>
            item.id === product.id && item.size === selectedSize
        );

        if (existingItem) {
            existingItem.quantity++;
        } else {
            cart.push({
                id: product.id,
                name: product.name,
                price: Number(product.price),
                image: product.image,
                size: selectedSize,
                quantity: 1
            });
        }

        localStorage.setItem("pailaCart", JSON.stringify(cart));

        updateBagCount();

        alert(product.name + " added to your bag!");

    }

});

// INITIAL DISPLAY
displayWishlist();
updateBagCount();
