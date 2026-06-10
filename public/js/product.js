document.addEventListener("DOMContentLoaded", function () {
    const productPage = document.getElementById("productPage");

    if (!productPage) {
        console.error("Product page not found");
        return;
    }

    // ✅ READ VARIANTS FROM DATA ATTRIBUTE
    const variants = JSON.parse(productPage.dataset.variants);

    let selectedSize = null;
    let selectedColor = null;
    let selectedVariant = null;

    const qtyInput = document.getElementById("quantity");
    const minusBtn = document.getElementById("qtyMinus");
    const plusBtn = document.getElementById("qtyPlus");
    const addToCartBtn = document.getElementById("addToCartBtn");
    const variantInput = document.getElementById("variant_id");
    const priceEl = document.getElementById("price");

    // SIZE BUTTONS
    document.querySelectorAll(".size-btn").forEach((btn) => {
        btn.addEventListener("click", function () {
            selectedSize = this.dataset.size;

            document
                .querySelectorAll(".size-btn")
                .forEach((b) => b.classList.remove("active"));

            this.classList.add("active");
            findVariant();
        });
    });

    // COLOR BUTTONS
    document.querySelectorAll(".color-btn").forEach((btn) => {
        btn.addEventListener("click", function () {
            selectedColor = this.dataset.color;

            document
                .querySelectorAll(".color-btn")
                .forEach((b) => b.classList.remove("active"));

            this.classList.add("active");
            findVariant();
        });
    });

    function findVariant() {
        if (!selectedSize || !selectedColor) return;

        selectedVariant = variants.find(
            (v) =>
                v.size_id == selectedSize &&
                v.color_id == selectedColor &&
                v.stock > 0,
        );

        if (selectedVariant) {
            variantInput.value = selectedVariant.id;
            priceEl.innerText =
                "$" + (selectedVariant.sale_price ?? selectedVariant.price);

            qtyInput.value = 1;
            addToCartBtn.disabled = false;
        } else {
            priceEl.innerText = "Out of stock";
            addToCartBtn.disabled = true;
        }
    }

    // QUANTITY -
    minusBtn.addEventListener("click", function () {
        let qty = parseInt(qtyInput.value);
        if (qty > 1) {
            qtyInput.value = qty - 1;
        }
    });

    // QUANTITY +
    plusBtn.addEventListener("click", function () {
        if (!selectedVariant) return;

        let qty = parseInt(qtyInput.value);

        if (qty < selectedVariant.stock) {
            qtyInput.value = qty + 1;
        }
    });
});
