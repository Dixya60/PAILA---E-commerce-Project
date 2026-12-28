
console.log("PAILA SHOP JS IS LOADED");

// ======================================
// 1. PRODUCT DATA
// ======================================

const products = [
  // SNEAKERS
  {
    id: "ridge", name: "RIDGE", category: "Sneakers",
    price: 4500, salePrice: 4000,
    image: "Images/Products/sneaker_front.png",
    backImage: "Images/Products/sneaker_back.png",
    description: "A sporty sneaker for everyday wear."
  },
  {
    id: "red", name: "RED", category: "Sneakers",
    price: 4200, salePrice: 3570,
    image: "Images/Products/redsneaker_front.png",
    backImage: "Images/Products/redsneaker_back.png",
    description: "A bold sneaker for a sporty everyday look."
  },
  {
    id: "motion", name: "MOTION", category: "Sneakers",
    price: 3900, salePrice: null,
    image: "Images/Products/Puma_front.png",
    backImage: "Images/Products/Puma_back.png",
    description: "A versatile sneaker for casual outfits."
  },
  {
    id: "urbanx", name: "URBAN X", category: "Sneakers",
    price: 3500, salePrice: 2975,
    image: "Images/Products/ATR_front.png",
    backImage: "Images/Products/ATR_back.png",
    description: "A modern sneaker for daily activities."
  },

  // CASUAL SHOES
  {
    id: "comfy", name: "COMFY", category: "Casual Shoes",
    price: 2500, salePrice: 2200,
    image: "Images/Products/crocks_front.png",
    backImage: "Images/Products/crocks_back.png",
    description: "A simple casual shoe for everyday use."
  },
  {
    id: "classic", name: "CLASSIC", category: "Casual Shoes",
    price: 4800, salePrice: null,
    image: "Images/Products/brown_front.png",
    backImage: "Images/Products/brown_back.png",
    description: "A timeless shoe with a classic look."
  },
  {
    id: "citywalk", name: "CITY WALK", category: "Casual Shoes",
    price: 2800, salePrice: 2380,
    image: "Images/Products/mensscandal_front.png",
    backImage: "Images/Products/mensscandal_back.png",
    description: "A casual style for everyday outings."
  },
  {
    id: "urban", name: "URBAN", category: "Casual Shoes",
    price: 3200, salePrice: null,
    image: "Images/Products/redboot_front.png",
    backImage: "Images/Products/redboot_back.png",
    description: "A clean, versatile casual shoe."
  },

  // FLATS & EVERYDAY
  {
    id: "ease", name: "EASE", category: "Flats & Everyday",
    price: 1800, salePrice: 1500,
    image: "Images/Products/flatheel_front.png",
    backImage: "Images/Products/flatheel_back.png",
    description: "An easy-to-style flat for everyday wear."
  },
  {
    id: "softstep", name: "SOFT STEP", category: "Flats & Everyday",
    price: 2000, salePrice: null,
    image: "Images/Products/supersoft_front.png",
    backImage: "Images/Products/supersoft_back.png",
    description: "A simple flat for relaxed daily outfits."
  },
  {
    id: "breeze", name: "BREEZE", category: "Flats & Everyday",
    price: 2200, salePrice: 1870,
    image: "Images/Products/office_front.png",
    backImage: "Images/Products/office_back.png",
    description: "A versatile flat with an easy everyday style."
  },
  {
    id: "daylight", name: "DAYLIGHT", category: "Flats & Everyday",
    price: 1900, salePrice: null,
    image: "Images/Products/action_front.png",
    backImage: "Images/Products/action_back.png",
    description: "A simple flat that pairs with everyday outfits."
  },

  // HEELS
  {
    id: "elegance", name: "ELEGANCE", category: "Heels",
    price: 3800, salePrice: 3300,
    image: "Images/Products/black_heels_front.png",
    backImage: "Images/Products/black_heels_back.png",
    description: "An elegant heel for special occasions."
  },
  {
    id: "grace", name: "GRACE", category: "Heels",
    price: 4200, salePrice: null,
    image: "Images/Products/womenformal_front.png",
    backImage: "Images/Products/womenformal_back.png",
    description: "A classic heel for a polished look."
  },
  {
    id: "luna", name: "LUNA", category: "Heels",
    price: 3500, salePrice: 2975,
    image: "Images/Products/cherry_red_heel_front.png",
    backImage: "Images/Products/cherry_red_heel_back.png",
    description: "A stylish heel for parties and celebrations."
  },
  {
    id: "belle", name: "BELLE", category: "Heels",
    price: 3900, salePrice: null,
    image: "Images/Products/transparent_heels_front.png",
    backImage: "Images/Products/transparent_heels_back.png",
    description: "A dressy heel for special occasions."
  }
];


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

let wishlist = JSON.parse(localStorage.getItem("pailaWishlist")) || [];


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
  return "Rs. " + price.toLocaleString("en-IN");
}


// ======================================
// 5. DISPLAY PRODUCTS
// ======================================

function renderProducts(productList = products) {

  if (!productSections) {
    console.error("Product container not found!");
    return;
  }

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
            item => item.id === product.id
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

                <h3>${product.name}</h3>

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

  const sortedProducts = [...products];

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
}

if (sortProducts) {
  sortProducts.addEventListener("change", sortProductList);
}


// ======================================
// 7. OPEN PRODUCT DETAILS
// ======================================

function openProductDetails(productId) {

  selectedProduct = products.find(
    product => product.id === productId
  );

  if (!selectedProduct || !productOverlay) {
    console.error("Product popup or product not found!");
    return;
  }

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

  if (quantity) {
    quantity.value = 1;
  }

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
// 8. FRONT AND BACK IMAGE SWITCHING
// ======================================

function changeProductView(view) {

  if (!selectedProduct || !detailImage) return;

  if (view === "front") {
    detailImage.src = selectedProduct.image;
  }

  else if (view === "back") {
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
// 9. DISPLAY SHOE SIZES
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
// 10. SELECT SHOE SIZE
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
// 11. CLOSE PRODUCT DETAILS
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
// 12. ADD TO CART
// ======================================

if (addToCart) {

  addToCart.addEventListener("click", function () {

    if (!selectedProduct) return;

    if (!selectedSize) {

      if (selectionError) {
        selectionError.textContent = "Please select a shoe size.";
      }

      return;
    }

    const selectedQuantity = Number(quantity.value);

    if (!Number.isInteger(selectedQuantity) || selectedQuantity < 1) {

      if (selectionError) {
        selectionError.textContent = "Please enter a valid quantity.";
      }

      return;
    }

    const existingItem = cart.find(item =>
      item.id === selectedProduct.id &&
      item.size === selectedSize
    );

    if (existingItem) {

      existingItem.quantity += selectedQuantity;

    } else {

      cart.push({
        id: selectedProduct.id,
        name: selectedProduct.name,
        price: getPrice(selectedProduct),
        image: selectedProduct.image,
        size: selectedSize,
        quantity: selectedQuantity
      });

    }

    updateCart();
    closeProductDetails();

    alert("Product added to your bag!");

  });

}


// ======================================
// 13. UPDATE CART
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
// 14. REMOVE CART ITEM
// ======================================

if (cartItems) {

  cartItems.addEventListener("click", function (event) {

    const button = event.target.closest(".remove-item");

    if (!button) return;

    const productId = button.dataset.id;
    const productSize = button.dataset.size;

    cart = cart.filter(item =>
      !(item.id === productId && item.size === productSize)
    );

    updateCart();

  });

}


// ======================================
// 15. OPEN AND CLOSE CART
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
// 16. PRODUCT CARD CLICK AND WISHLIST
// ======================================

if (productSections) {

  productSections.addEventListener("click", function (event) {

    // WISHLIST BUTTON
    const wishlistButton = event.target.closest(".wishlist-icon");

    if (wishlistButton) {

      event.preventDefault();
      event.stopPropagation();

      const productId = wishlistButton.dataset.id;

      const existingItem = wishlist.find(
        item => item.id === productId
      );

      if (existingItem) {

        wishlist = wishlist.filter(
          item => item.id !== productId
        );

        wishlistButton.textContent = "♡";
        wishlistButton.classList.remove("saved");

      } else {

        const product = products.find(
          item => item.id === productId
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

      localStorage.setItem(
        "pailaWishlist",
        JSON.stringify(wishlist)
      );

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
// 17. INITIAL DISPLAY
// ======================================

renderProducts();
updateCart();

console.log("Total products:", products.length);
console.log("PAILA products displayed successfully!");
