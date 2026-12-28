
console.log("PAILA BAG JS IS LOADED");

// GET CART FROM LOCAL STORAGE

let cart = JSON.parse(localStorage.getItem("pailaCart")) || [];
const cartCount = document.getElementById("cartCount");

const bagItems = document.getElementById("bagItems");
const bagSubtotal = document.getElementById("bagSubtotal");
const bagTotal = document.getElementById("bagTotal");
const checkoutButton = document.getElementById("checkoutButton");

function formatPrice(price) {
  return "Rs. " + price.toLocaleString("en-IN");
}

// DISPLAY BAG ITEMS

function displayBag() {
    if (cartCount) {
    cartCount.textContent = cart.reduce(
        (total, item) => total + item.quantity, 0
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

// UPDATE CART

function saveBag() {

  localStorage.setItem("pailaCart", JSON.stringify(cart));

  displayBag();

}

// HANDLE BUTTON CLICKS

bagItems.addEventListener("click", function(event) {

  const button = event.target.closest("button");

  if (!button) return;

  const id = button.dataset.id;
  const size = button.dataset.size;

  const item = cart.find(
    product => product.id === id && product.size === size
  );

  if (!item) return;

  if (button.classList.contains("increase")) {

    item.quantity++;

  }

  else if (button.classList.contains("decrease")) {

    item.quantity--;

    if (item.quantity < 1) {
      cart = cart.filter(product =>
        !(product.id === id && product.size === size)
      );
    }

  }

  else if (button.classList.contains("remove-item")) {

    cart = cart.filter(product =>
      !(product.id === id && product.size === size)
    );

  }

  saveBag();

});

// CHECKOUT BUTTON

if (checkoutButton) {
  checkoutButton.addEventListener("click", function() {

    if (cart.length === 0) {
      alert("Your shopping bag is empty!");
      return;
    }

    alert("Your bag is ready! Checkout page will be added next.");

  });
}

// INITIAL DISPLAY

displayBag();

