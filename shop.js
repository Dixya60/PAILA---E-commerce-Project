
console.log("PAILA SHOP JS IS LOADED");

// ======================================
// 1. PRODUCT DATA FROM DATABASE
// ======================================

const products = window.PAILA_PRODUCTS || [];

function requireLogin(action) {

    if (window.PAILA_LOGGED_IN) {
        return true;
    }

    let message = "";

    if (action === "wishlist") {
        message = "Please log in to add products to your Wishlist.\n\nDo you want to go to the login page?";
    } else if (action === "cart") {
        message = "Please log in to add products to your Bag.\n\nDo you want to go to the login page?";
    }

    if (confirm(message)) {
        window.location.href = "login.php";
    }

    return false;
}

console.log("Products loaded:", products.length);


// ======================================
// 2. SELECT HTML ELEMENTS
// ======================================

const productSections = document.getElementById("productSections");
const productTotal = document.getElementById("productTotal");
const sortProducts = document.getElementById("sortProducts");

const productOverlay = document.getElementById("productOverlay");
const detailImage = document.getElementById("detailImage");
const detailSale = document.getElementById("detailSale");
const imageError = document.getElementById("imageError");
const detailCategory = document.getElementById("detailCategory");
const detailName = document.getElementById("detailName");
const detailDescription = document.getElementById("detailDescription");
const detailPrice = document.getElementById("detailPrice");
const sizeOptions = document.getElementById("sizeOptions");
const selectionError = document.getElementById("selectionError");
const quantity = document.getElementById("quantity");
const addToCart = document.getElementById("addToCart");
const closeProduct = document.getElementById("closeProduct");

const cartOverlay = document.getElementById("cartOverlay");
const cartItems = document.getElementById("cartItems");
const cartTotal = document.getElementById("cartTotal");
const cartButton = document.getElementById("cartButton");
const cartCount = document.getElementById("cartCount");
const closeCart = document.getElementById("closeCart");


// ======================================
// 3. VARIABLES
// ======================================

let selectedProduct = null;
let selectedSize = null;

let cart = JSON.parse(localStorage.getItem("pailaCart")) || [];
let wishlist = [];


// ======================================
// 4. PRICE FUNCTIONS
// ======================================

function getPrice(product) {
    return product.salePrice || product.price;
}

function getDiscount(product) {

    if (!product.salePrice) return 0;

    return Math.round(
        ((product.price - product.salePrice) / product.price) * 100
    );
}

function formatPrice(price) {
    return "Rs. " + Number(price).toLocaleString("en-IN");
}


// ======================================
// 5. DISPLAY PRODUCTS
// ======================================

function renderProducts(productList = products) {

    if (!productSections) return;

    productSections.innerHTML = "";

    const categories = [
        "Sneakers",
        "Casual Shoes",
        "Flats & Everyday",
        "Heels"
    ];

    categories.forEach(category => {

        const categoryProducts = productList.filter(
            product => product.category === category
        );

        if (categoryProducts.length === 0) return;

        const section = document.createElement("section");
        section.className = "product-section";

        section.innerHTML = `
            <div class="category-heading">
                <h2>${category}</h2>
                <span>${categoryProducts.length} Products</span>
            </div>

            <div class="product-grid">

                ${categoryProducts.map(product => {

                    const discount = getDiscount(product);

                    const isSaved = wishlist.some(
                        item => item.id == product.id
                    );

                    return `
                        <article class="product-card" data-id="${product.id}">

                            <div class="product-image-box">

                                <button
                                    class="wishlist-icon ${isSaved ? "saved" : ""}"
                                    type="button"
                                    data-id="${product.id}"
                                    aria-label="${isSaved ? "Remove from" : "Add to"} wishlist"
                                >
                                    ${isSaved ? "♥" : "♡"}
                                </button>

                                ${discount > 0 ? `
                                    <span class="sale-badge">${discount}% OFF</span>
                                ` : ""}

                                <img
                                    src="${product.image}"
                                    alt="${product.name}"
                                    loading="lazy"
                                    onerror="this.style.display='none';"
                                >

                                <button class="view-details" type="button">
                                    VIEW DETAILS
                                </button>

                            </div>

                            <div class="product-details">

                                <h3><a href="product.php?id=${product.id}" style="color:inherit;text-decoration:none;">${product.name}</a></h3>

                                <p class="product-category">
                                    ${product.category}
                                </p>

                                <div class="product-price">

                                    <span class="current-price">
                                        ${formatPrice(getPrice(product))}
                                    </span>

                                    ${discount > 0 ? `
                                        <span class="old-price">
                                            ${formatPrice(product.price)}
                                        </span>

                                        <span class="discount-text">
                                            ${discount}% OFF
                                        </span>
                                    ` : ""}

                                </div>

                            </div>

                        </article>
                    `;

                }).join("")}

            </div>
        `;

        productSections.appendChild(section);

    });

    if (productTotal) {
        productTotal.textContent = `${productList.length} products`;
    }
}


// ======================================
// 6. SORT PRODUCTS
// ======================================

function sortProductList() {

    const box = document.getElementById("searchProducts");
    const word = box ? box.value.trim().toLowerCase() : "";

    // keep only products matching the search word
    const sortedProducts = products.filter(product =>
        product.name.toLowerCase().includes(word) ||
        product.category.toLowerCase().includes(word)
    );

    const sortValue = sortProducts ? sortProducts.value : "featured";

    if (sortValue === "low") {
        sortedProducts.sort((a, b) => getPrice(a) - getPrice(b));
    }
    else if (sortValue === "high") {
        sortedProducts.sort((a, b) => getPrice(b) - getPrice(a));
    }
    else if (sortValue === "discount") {
        sortedProducts.sort((a, b) => getDiscount(b) - getDiscount(a));
    }

    renderProducts(sortedProducts);

    if (sortedProducts.length === 0) {
        productSections.innerHTML = "<p>No products found.</p>";
    }
}

document.getElementById("searchProducts")
    ?.addEventListener("input", sortProductList);

if (sortProducts) {
    sortProducts.addEventListener("change", sortProductList);
}


// ======================================
// 7. LOAD WISHLIST FROM MYSQL
// ======================================

async function loadWishlist() {

    if (!window.PAILA_LOGGED_IN) {

        wishlist = [];
        sortProductList();
        return;
    }

    try {

        const response = await fetch("get_wishlist.php");
        const result = await response.json();

        if (result.success) {
            wishlist = result.items || [];
        } else {
            wishlist = [];
            console.error(result.message);
        }

    } catch (error) {

        console.error("Wishlist loading error:", error);
        wishlist = [];

    }

    sortProductList();
}


// ======================================
// 8. OPEN PRODUCT DETAILS
// ======================================

function openProductDetails(productId) {

    selectedProduct = products.find(
        product => product.id == productId
    );

    if (!selectedProduct || !productOverlay) return;

    selectedSize = null;

    detailImage.src = selectedProduct.image;
    detailImage.alt = selectedProduct.name;

    if (imageError) {
        imageError.style.display = "none";
    }

    detailImage.onerror = function () {
        if (imageError) {
            imageError.style.display = "block";
        }
    };

    detailCategory.textContent = selectedProduct.category;
    detailName.textContent = selectedProduct.name;
    detailDescription.textContent = selectedProduct.description;

    const discount = getDiscount(selectedProduct);

    if (selectedProduct.salePrice) {

        detailPrice.innerHTML = `
            <span class="current-price">
                ${formatPrice(selectedProduct.salePrice)}
            </span>

            <span class="old-price">
                ${formatPrice(selectedProduct.price)}
            </span>

            <span class="discount-text">
                ${discount}% OFF
            </span>
        `;

        if (detailSale) {
            detailSale.textContent = `${discount}% OFF`;
            detailSale.style.display = "block";
        }

    } else {

        detailPrice.innerHTML = `
            <span class="current-price">
                ${formatPrice(selectedProduct.price)}
            </span>
        `;

        if (detailSale) {
            detailSale.style.display = "none";
        }

    }

    if (quantity) quantity.value = 1;

    if (selectionError) {
        selectionError.textContent = "";
    }

    document.querySelectorAll(".view-button").forEach(button => {

        button.classList.toggle(
            "active",
            button.dataset.view === "front"
        );

    });

    displaySizes();

    productOverlay.classList.add("open");
}


// ======================================
// 9. FRONT AND BACK IMAGE SWITCHING
// ======================================

function changeProductView(view) {

    if (!selectedProduct || !detailImage) return;

    if (view === "front") {
        detailImage.src = selectedProduct.image;
    } else if (view === "back") {
        detailImage.src = selectedProduct.backImage;
    }

    if (imageError) {
        imageError.style.display = "none";
    }

    document.querySelectorAll(".view-button").forEach(button => {

        button.classList.toggle(
            "active",
            button.dataset.view === view
        );

    });

}

document.querySelectorAll(".view-button").forEach(button => {

    button.addEventListener("click", function () {
        changeProductView(this.dataset.view);
    });

});


// ======================================
// 10. DISPLAY SHOE SIZES
// ======================================

function displaySizes() {

    if (!sizeOptions) return;

    const sizes = [36, 37, 38, 39, 40, 41, 42];

    sizeOptions.innerHTML = sizes.map(size => `
        <button
            type="button"
            class="size-choice"
            data-size="${size}">
            ${size}
        </button>
    `).join("");

}


// ======================================
// 11. SELECT SHOE SIZE
// ======================================

if (sizeOptions) {

    sizeOptions.addEventListener("click", function (event) {

        const button = event.target.closest(".size-choice");

        if (!button) return;

        selectedSize = button.dataset.size;

        document.querySelectorAll(".size-choice").forEach(sizeButton => {
            sizeButton.classList.remove("selected");
        });

        button.classList.add("selected");

        if (selectionError) {
            selectionError.textContent = "";
        }

    });

}


// ======================================
// 12. CLOSE PRODUCT DETAILS
// ======================================

function closeProductDetails() {

    if (productOverlay) {
        productOverlay.classList.remove("open");
    }

}

if (closeProduct) {
    closeProduct.addEventListener("click", closeProductDetails);
}

if (productOverlay) {

    productOverlay.addEventListener("click", function (event) {

        if (event.target === productOverlay) {
            closeProductDetails();
        }

    });

}


// ======================================
// 13. ADD TO BAG (MYSQL)
// ======================================

if (addToCart) {

    addToCart.addEventListener("click", async function () {

        if (!requireLogin("cart")) return;

        if (!selectedProduct) return;

        if (!selectedSize) {

            if (selectionError) {
                selectionError.textContent = "Please select a shoe size.";
            }

            return;
        }

        const selectedQuantity = Number(quantity.value);

        if (!Number.isInteger(selectedQuantity) ||
            selectedQuantity < 1 ||
            selectedQuantity > 99) {

            if (selectionError) {
                selectionError.textContent = "Please enter a valid quantity.";
            }

            return;
        }

        try {

            const formData = new FormData();

            formData.append("product_id", selectedProduct.id);
            formData.append("size", selectedSize);
            formData.append("quantity", selectedQuantity);

            const response = await fetch("add_to_cart.php", {
                method: "POST",
                body: formData
            });

            const result = await response.json();

            if (result.success) {

                closeProductDetails();

                alert("Product added to your bag!");

            } else {

                alert(result.message);

            }

        } catch (error) {

            console.error("Bag error:", error);
            alert("Something went wrong. Please try again.");

        }

    });

}


// ======================================
// 14. UPDATE BAG (EXISTING DEMO OVERLAY)
// ======================================

function updateCart() {

    localStorage.setItem("pailaCart", JSON.stringify(cart));

    if (!cartItems || !cartTotal || !cartCount) return;

    const totalQuantity = cart.reduce(
        (total, item) => total + item.quantity,
        0
    );

    const totalPrice = cart.reduce(
        (total, item) => total + item.price * item.quantity,
        0
    );

    cartCount.textContent = totalQuantity;

    if (cart.length === 0) {

        cartItems.innerHTML = `
            <p class="empty-cart">
                Your bag is currently empty.
            </p>
        `;

    } else {

        cartItems.innerHTML = cart.map(item => `

            <div class="cart-item">

                <img src="${item.image}" alt="${item.name}">

                <div>
                    <h3>${item.name}</h3>
                    <p>Size: ${item.size}</p>
                    <p>Quantity: ${item.quantity}</p>
                    <p>${formatPrice(item.price * item.quantity)}</p>
                </div>

                <button
                    type="button"
                    class="remove-item"
                    data-id="${item.id}"
                    data-size="${item.size}">
                    Remove
                </button>

            </div>

        `).join("");

    }

    cartTotal.textContent = formatPrice(totalPrice);

}


// ======================================
// 15. REMOVE BAG ITEM
// ======================================

if (cartItems) {

    cartItems.addEventListener("click", function (event) {

        const button = event.target.closest(".remove-item");

        if (!button) return;

        const productId = button.dataset.id;
        const productSize = button.dataset.size;

        cart = cart.filter(item =>
            !(item.id == productId && item.size === productSize)
        );

        updateCart();

    });

}


// ======================================
// 16. OPEN AND CLOSE BAG
// ======================================

if (cartButton) {

    cartButton.addEventListener("click", function () {

        if (cartOverlay) {
            cartOverlay.classList.add("open");
        }

    });

}

if (closeCart) {

    closeCart.addEventListener("click", function () {

        if (cartOverlay) {
            cartOverlay.classList.remove("open");
        }

    });

}

if (cartOverlay) {

    cartOverlay.addEventListener("click", function (event) {

        if (event.target === cartOverlay) {
            cartOverlay.classList.remove("open");
        }

    });

}


// ======================================
// 17. PRODUCT CARD CLICK AND WISHLIST
// ======================================

if (productSections) {

    productSections.addEventListener("click", async function (event) {

        // WISHLIST BUTTON

        const wishlistButton = event.target.closest(".wishlist-icon");

        if (wishlistButton) {

            event.preventDefault();
            event.stopPropagation();

            if (!requireLogin("wishlist")) return;

            const productId = wishlistButton.dataset.id;

            const existingItem = wishlist.find(
                item => item.id == productId
            );

            try {

                const formData = new FormData();
                formData.append("product_id", productId);

                let response;

                if (existingItem) {

                    response = await fetch("remove_from_wishlist.php", {
                        method: "POST",
                        body: formData
                    });

                } else {

                    response = await fetch("add_to_wishlist.php", {
                        method: "POST",
                        body: formData
                    });

                }

                const result = await response.json();

                if (!result.success) {
                    alert(result.message);
                    return;
                }

                if (existingItem) {

                    wishlist = wishlist.filter(
                        item => item.id != productId
                    );

                    wishlistButton.textContent = "♡";
                    wishlistButton.classList.remove("saved");

                } else {

                    const product = products.find(
                        item => item.id == productId
                    );

                    if (!product) return;

                    wishlist.push({
                        id: product.id,
                        name: product.name,
                        price: getPrice(product),
                        image: product.image
                    });

                    wishlistButton.textContent = "♥";
                    wishlistButton.classList.add("saved");

                }

            } catch (error) {

                console.error("Wishlist error:", error);
                alert("Something went wrong. Please try again.");

            }

            return;
        }

        // VIEW PRODUCT DETAILS

        const button = event.target.closest(".view-details");
        const card = event.target.closest(".product-card");

        if (button || card) {

            const cardElement = button
                ? button.closest(".product-card")
                : card;

            if (cardElement) {
                openProductDetails(cardElement.dataset.id);
            }

        }

    });

}


// ======================================
// 18. INITIAL DISPLAY
// ======================================

loadWishlist();
updateCart();

console.log("Total products:", products.length);
console.log("PAILA products displayed successfully!");
