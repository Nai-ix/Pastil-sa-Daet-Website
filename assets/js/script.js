<<<<<<< HEAD
// ==================== Reusable Radio Filter ====================
// Toggle matching items and optional empty-state message when a radio filter changes.
const setupRadioFilter = ({ inputName, itemSelector, datasetKey, emptySelector }) => {
    const filters = document.querySelectorAll(`input[name="${inputName}"]`);
    const items = document.querySelectorAll(itemSelector);
    const emptyState = emptySelector ? document.querySelector(emptySelector) : null;

    if (!filters.length || !items.length) {
        return;
    }

    filters.forEach((filter) => {
        filter.addEventListener("change", () => {
            let visibleCount = 0;

            items.forEach((item) => {
                const isVisible = filter.value === "all" || item.dataset[datasetKey] === filter.value;
                item.classList.toggle("d-none", !isVisible);

                if (isVisible) {
                    visibleCount += 1;
                }
            });

            if (emptyState) {
                emptyState.hidden = visibleCount > 0;
            }
        });
    });
};

setupRadioFilter({
    inputName: "menu-category",
    itemSelector: ".menu-item[data-category]",
    datasetKey: "category",
    emptySelector: "#menu-empty-state"
});

setupRadioFilter({
    inputName: "order-status",
    itemSelector: ".order-record[data-order-status]",
    datasetKey: "orderStatus",
    emptySelector: "#orders-empty-state"
});

setupRadioFilter({
    inputName: "faq-category",
    itemSelector: ".faq-item[data-faq-category]",
    datasetKey: "faqCategory",
    emptySelector: "#faq-empty-state"
});

setupRadioFilter({
    inputName: "news-category",
    itemSelector: ".news-item[data-news-category]",
    datasetKey: "newsCategory",
    emptySelector: "#news-empty-state"
});

// ==================== Back-to-Top Button ====================
// Get the back-to-top link; not every page includes one.
=======
const categoryFilters = document.querySelectorAll('input[name="menu-category"]');
const menuItems = document.querySelectorAll(".menu-item[data-category]");
const emptyState = document.querySelector("#menu-empty-state");

// Category filter
categoryFilters.forEach((filter) => {
    filter.addEventListener("change", () => {
        let visibleCount = 0;

        menuItems.forEach((item) => {
            const isVisible = filter.value === "all" || item.dataset.category === filter.value;
            item.classList.toggle("d-none", !isVisible);

            if (isVisible) {
                visibleCount += 1;
            }
        });

        emptyState.hidden = visibleCount > 0;
    });
});

// Back to top
>>>>>>> backEnd/master
const backToTop = document.querySelector(".back-to-top");

if (backToTop) {
    const navbarOffcanvas = document.querySelector("#offcanvasNavbar");
    const deliveryAppsLink = document.querySelector(".delivery-apps-link");
    let isOffcanvasOpen = false;

<<<<<<< HEAD
    // Update its visibility based on scrolling, the menu, and the delivery link.
=======
>>>>>>> backEnd/master
    const updateBackToTopVisibility = () => {
        let overlapsDeliveryLink = false;

        if (deliveryAppsLink) {
<<<<<<< HEAD
            // Temporarily show it so its position on the page can be measured.
=======
>>>>>>> backEnd/master
            const backToTopWasHidden = backToTop.classList.contains("d-none");
            backToTop.classList.remove("d-none");
            const backToTopBounds = backToTop.getBoundingClientRect();

<<<<<<< HEAD
            // Restore its previous hidden state after measuring.
=======
>>>>>>> backEnd/master
            if (backToTopWasHidden) {
                backToTop.classList.add("d-none");
            }

<<<<<<< HEAD
            // Check whether the two elements overlap on screen.
=======
>>>>>>> backEnd/master
            const deliveryLinkBounds = deliveryAppsLink.getBoundingClientRect();
            overlapsDeliveryLink =
                deliveryLinkBounds.left < backToTopBounds.right &&
                deliveryLinkBounds.right > backToTopBounds.left &&
                deliveryLinkBounds.top < backToTopBounds.bottom &&
                deliveryLinkBounds.bottom > backToTopBounds.top;
        }

<<<<<<< HEAD
        // Hide it near the top, while the mobile menu is open, or when it overlaps the link.
=======
>>>>>>> backEnd/master
        const shouldHide = window.scrollY < 200 || isOffcanvasOpen || overlapsDeliveryLink;
        backToTop.classList.toggle("d-none", shouldHide);
    };

<<<<<<< HEAD
    // Update when the page scrolls or the window is resized.
=======
>>>>>>> backEnd/master
    window.addEventListener("scroll", updateBackToTopVisibility, { passive: true });
    window.addEventListener("resize", updateBackToTopVisibility, { passive: true });

    if (navbarOffcanvas) {
<<<<<<< HEAD
        // Hide the back-to-top link while the Bootstrap offcanvas menu is open.
=======
>>>>>>> backEnd/master
        navbarOffcanvas.addEventListener("show.bs.offcanvas", () => {
            isOffcanvasOpen = true;
            updateBackToTopVisibility();
        });

        navbarOffcanvas.addEventListener("hidden.bs.offcanvas", () => {
            isOffcanvasOpen = false;
            updateBackToTopVisibility();
        });
    }

<<<<<<< HEAD
    // Set the correct visibility as soon as the page loads.
    updateBackToTopVisibility();
}

// ==================== Contact Form ====================
// Set up the contact form only on pages where it exists.
const contactForm = document.querySelector("#contact-form");

if (contactForm instanceof HTMLFormElement) {
    const contactFormStatus = contactForm.querySelector("#contact-form-status");

    if (!(contactFormStatus instanceof HTMLElement)) {
        throw new Error("Contact form status element is missing.");
    }

    // Prevent normal submission because no contact service is connected yet.
    contactForm.addEventListener("submit", (event) => {
        event.preventDefault();
        contactFormStatus.textContent =
            "Your message was not sent. The contact service is not connected yet.";
        contactFormStatus.hidden = false;
    });
}

// ==================== Password Visibility Toggle ====================
// Get all Show/Hide password buttons on the sign-in and create-account pages.
const passwordToggles = document.querySelectorAll(".signin-password-toggle[data-password-target]");

passwordToggles.forEach((toggle) => {
    // Confirm the element is a button before using its button properties.
=======
    updateBackToTopVisibility();
}

const passwordToggles = document.querySelectorAll(".signin-password-toggle[data-password-target]");

passwordToggles.forEach((toggle) => {
>>>>>>> backEnd/master
    if (!(toggle instanceof HTMLButtonElement)) {
        return;
    }

<<<<<<< HEAD
    // Read the password input's ID from data-password-target.
=======
>>>>>>> backEnd/master
    const targetId = toggle.dataset.passwordTarget;
    const passwordInput = targetId ? document.getElementById(targetId) : null;

    if (!(passwordInput instanceof HTMLInputElement)) {
        throw new Error("Password toggle target is missing or is not an input.");
    }

<<<<<<< HEAD
    // Toggle the input type and update the accessible label.
=======
>>>>>>> backEnd/master
    toggle.addEventListener("click", () => {
        const shouldShowPassword = passwordInput.type === "password";
        passwordInput.type = shouldShowPassword ? "text" : "password";
        toggle.textContent = shouldShowPassword ? "Hide" : "Show";
        toggle.setAttribute("aria-label", shouldShowPassword ? "Hide password" : "Show password");
        toggle.setAttribute("aria-pressed", String(shouldShowPassword));
    });
});

<<<<<<< HEAD
// ==================== Sign-In Form ====================
// Set up the sign-in form only on pages where it exists.
const signinForm = document.querySelector("#signin-form");

if (signinForm instanceof HTMLFormElement) {
    const signinStatus = signinForm.querySelector("#signin-status");

    if (!(signinStatus instanceof HTMLElement)) {
        throw new Error("Sign-in form status element is missing.");
    }

    // Explain that the details were not sent because no backend is connected yet.
    signinForm.addEventListener("submit", (event) => {
        event.preventDefault();
        signinStatus.textContent =
            "Sign-in is not connected yet. Your account details were not sent.";
        signinStatus.hidden = false;
    });
}

// ==================== Create-Account Form ====================
// Set up the create-account form only on pages where it exists.
const createAccountForm = document.querySelector("#create-account-form");

if (createAccountForm instanceof HTMLFormElement) {
    const createAccountStatus = createAccountForm.querySelector("#create-account-status");
    const accountPassword = createAccountForm.querySelector("#create-account-password");
    const confirmPassword = createAccountForm.querySelector("#create-account-confirm-password");

    if (!(createAccountStatus instanceof HTMLElement)) {
        throw new Error("Create account form status element is missing.");
    }

    if (!(accountPassword instanceof HTMLInputElement) || !(confirmPassword instanceof HTMLInputElement)) {
        throw new Error("Create account password fields are missing.");
    }

    // Show a validation error when the password fields do not match.
=======
// --- Customer accounts ---

const AUTH_URL = "../include/customer-auth.php";

async function sendAuth(data) {
    const response = await fetch(AUTH_URL, {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(data)
    });
    return response.json();
}

// Sign-in form
function connectAuthForm(form, action, nextPage, extra = {}) {
    if (!(form instanceof HTMLFormElement)) return;
    const status = form.querySelector(".signin-status");
    const button = form.querySelector(".signin-submit");

    form.addEventListener("submit", async (event) => {
        event.preventDefault();
        button.disabled = true;
        status.hidden = true;
        try {
            const result = await sendAuth({ ...Object.fromEntries(new FormData(form)), ...extra, action });
            if (result.success) {
                window.location.href = nextPage;
                return;
            }
            status.textContent = result.message;
        } catch (error) {
            status.textContent = "Could not connect. Check that Apache and MySQL are running.";
        }
        status.hidden = false;
        button.disabled = false;
    });
}

connectAuthForm(document.querySelector("#signin-form"), "login", "menu.php");
connectAuthForm(document.querySelector("#forgot-form"), "forgot", "reset-link-sent.html");

const createAccountForm = document.querySelector("#create-account-form");

if (createAccountForm instanceof HTMLFormElement) {
    const accountPassword = createAccountForm.querySelector("#create-account-password");
    const confirmPassword = createAccountForm.querySelector("#create-account-confirm-password");

>>>>>>> backEnd/master
    const validatePasswordMatch = () => {
        const passwordsMatch =
            !confirmPassword.value || confirmPassword.value === accountPassword.value;
        confirmPassword.setCustomValidity(passwordsMatch ? "" : "Passwords do not match.");
    };

    accountPassword.addEventListener("input", validatePasswordMatch);
    confirmPassword.addEventListener("input", validatePasswordMatch);
<<<<<<< HEAD

    // Explain that the details were not sent because no backend is connected yet.
    createAccountForm.addEventListener("submit", (event) => {
        event.preventDefault();
        createAccountStatus.textContent =
            "Account creation is not connected yet. Your details were not sent.";
        createAccountStatus.hidden = false;
    });
}
=======
    connectAuthForm(createAccountForm, "register", "account-created.html");
}

const resetForm = document.querySelector("#reset-form");

if (resetForm instanceof HTMLFormElement) {
    const token = new URLSearchParams(window.location.search).get("token") || "";
    const newPassword = resetForm.querySelector("#reset-password");
    const repeatPassword = resetForm.querySelector("#reset-confirm-password");
    const checkMatch = () => {
        const matches = !repeatPassword.value || repeatPassword.value === newPassword.value;
        repeatPassword.setCustomValidity(matches ? "" : "Passwords do not match.");
    };
    newPassword.addEventListener("input", checkMatch);
    repeatPassword.addEventListener("input", checkMatch);
    connectAuthForm(resetForm, "reset", "sign-in.php?reset=1", { token });
}

// Password changed message
const signinNotice = document.querySelector("#signin-status");

if (signinNotice && new URLSearchParams(window.location.search).has("reset")) {
    signinNotice.textContent = "Password changed. You can sign in now.";
    signinNotice.hidden = false;
}

// Sign-in and sign-out link
const signInLinks = document.querySelectorAll("a.sign-in-btn");

if (signInLinks.length) {
    fetch(AUTH_URL, { cache: "no-store" })
        .then((response) => response.json())
        .then(({ name }) => {
            if (!name) return;
            signInLinks.forEach((link) => {
                link.textContent = "Sign out";
                link.title = "Signed in as " + name;
                link.addEventListener("click", async (event) => {
                    event.preventDefault();
                    await sendAuth({ action: "logout" });
                    window.location.href = "index.php";
                });
            });
        })
        .catch(() => {});
}

// Menu photo preview
document.addEventListener("click", (event) => {
    const photo = event.target.closest("img.card-img-top.menu");
    if (!photo) return;

    const viewer = document.createElement("dialog");
    viewer.className = "photo-viewer";

    const full = document.createElement("img");
    full.src = photo.src;
    full.alt = photo.alt;
    viewer.append(full);

    viewer.addEventListener("click", () => viewer.close());
    viewer.addEventListener("close", () => viewer.remove());

    document.body.append(viewer);
    viewer.showModal();
});

// --- Add to Order ---

let cart = [];

document.getElementById("menu-items")?.addEventListener("click", (e) => {
    if (!e.target.closest(".add")) return;

    const card = e.target.closest(".menu-item");
    const id = card.querySelector("[data-id]").dataset.id;
    const name = card.querySelector(".card-title").textContent.trim();
    const priceText = card.querySelector(".pricerow p").textContent.trim();
    const price = parseFloat(priceText.replace("₱", "").replace(/,/g, ""));

    const existing = cart.find(item => item.id === id);
    if (existing) {
        existing.qty++;
    } else {
        cart.push({ id, name, price, qty: 1 });
    }

    renderOrder();
});

function escapeHtml(text) {
    const box = document.createElement("div");
    box.textContent = text;
    return box.innerHTML;
}

function renderOrder() {
    const summary = document.querySelector(".order-summary");
    const totalEl = document.querySelector(".order-total span:last-child");

    if (cart.length === 0) {
        summary.innerHTML = '<p class="text-grey mb-0">No items yet.</p>';
        totalEl.textContent = "₱0.00";
        updateOrderBar();
        return;
    }

    summary.innerHTML = cart.map(item => `
        <div class="order-item d-flex justify-content-between">
        <span>${escapeHtml(item.name)} × ${item.qty}</span>
        <span>₱${(item.price * item.qty).toFixed(2)}</span>
        </div>
    `).join("");

    const total = cart.reduce((sum, item) => sum + item.price * item.qty, 0);
    totalEl.textContent = `₱${total.toFixed(2)}`;
    updateOrderBar();
}

// Order bar
const orderBar = document.querySelector(".order-bar");
const orderPanel = document.querySelector(".order-panel");
let orderPanelVisible = false;

function updateOrderBar() {
    if (!orderBar) return;
    const count = cart.reduce((sum, item) => sum + item.qty, 0);
    const total = cart.reduce((sum, item) => sum + item.price * item.qty, 0);
    orderBar.querySelector(".order-bar-count").textContent = count + (count === 1 ? " item" : " items");
    orderBar.querySelector(".order-bar-total").textContent = `₱${total.toFixed(2)}`;
    orderBar.hidden = count === 0 || orderPanelVisible;
}

if (orderBar && orderPanel && "IntersectionObserver" in window) {
    new IntersectionObserver(entries => {
        orderPanelVisible = entries[0].isIntersecting;
        updateOrderBar();
    }).observe(orderPanel);
}

// Order again
const reorderData = document.querySelector("#reorder-data");

if (reorderData) {
    const { items, skipped, note: skippedNote } = JSON.parse(reorderData.textContent);
    cart = items;
    renderOrder();
    if (skipped) {
        const note = document.createElement("p");
        note.className = "small text-danger";
        note.setAttribute("role", "status");
        note.textContent = skippedNote || "Some items from that order are not available now, so they were not added.";
        document.querySelector(".order-summary").after(note);
    }
    history.replaceState(null, "", "menu.php");
}

// --- Service type ---

const timeLabel = document.getElementById("time-label");
const guestsField = document.getElementById("guests-field");

function updateService() {
    const checked = document.querySelector('input[name="service"]:checked');
    if (!checked || !timeLabel || !guestsField) return;
    const dineIn = checked.value === "dine-in";
    timeLabel.textContent = dineIn ? "Arrival time" : "Pick-up time";
    guestsField.hidden = !dineIn;
}

document.querySelectorAll('input[name="service"]').forEach(radio => radio.addEventListener("change", updateService));
updateService();

// --- Place Order ---

document.querySelector(".place-order-btn")?.addEventListener("click", (event) => {
    const orderButton = event.currentTarget;
    if (cart.length === 0) {
        alert("Your order is empty.");
        return;
    }

    const name = document.getElementById("name").value.trim();
    const mobile = document.getElementById("mobile-num").value.trim();
    const pickupTime = document.getElementById("pick-up-time").value;
    const service = document.querySelector('input[name="service"]:checked').value;

    const guests = parseInt(document.getElementById("guests")?.value, 10);

    if (!name || !mobile || !pickupTime) {
        alert("Please fill in all fields.");
        return;
    }

    if (service === "dine-in" && !(guests >= 1 && guests <= 20)) {
        alert("Enter the number of guests (1 to 20).");
        return;
    }

    orderButton.disabled = true;

    fetch("../include/place_order.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ items: cart, name, mobile, pickup_time: pickupTime, service, guests })
    })   
    .then(res => res.json())
    .then(data => {
        if (data.success) {
        cart = [];
        renderOrder();
        window.location.href = data.redirect || "order-placed.php";
        return;
        } else {
        alert(data.message || "Something went wrong.");
        }
    })
    .catch(() => alert("Network error. Try again."))
    .finally(() => { orderButton.disabled = false; });
});

// --- My Orders status filter ---

const orderFilters = document.querySelectorAll('input[name="order-status"]');

orderFilters.forEach((filter) => {
    filter.addEventListener("change", () => {
        let visibleCount = 0;
        document.querySelectorAll(".order-record").forEach((order) => {
            const isVisible = filter.value === "all" || order.dataset.orderStatus === filter.value;
            order.classList.toggle("d-none", !isVisible);
            if (isVisible) visibleCount += 1;
        });
        document.querySelector("#orders-empty-state").hidden = visibleCount > 0;
    });
});
>>>>>>> backEnd/master
