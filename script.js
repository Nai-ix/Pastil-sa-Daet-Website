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
const backToTop = document.querySelector(".back-to-top");

if (backToTop) {
    const navbarOffcanvas = document.querySelector("#offcanvasNavbar");
    const deliveryAppsLink = document.querySelector(".delivery-apps-link");
    let isOffcanvasOpen = false;

    // Update its visibility based on scrolling, the menu, and the delivery link.
    const updateBackToTopVisibility = () => {
        let overlapsDeliveryLink = false;

        if (deliveryAppsLink) {
            // Temporarily show it so its position on the page can be measured.
            const backToTopWasHidden = backToTop.classList.contains("d-none");
            backToTop.classList.remove("d-none");
            const backToTopBounds = backToTop.getBoundingClientRect();

            // Restore its previous hidden state after measuring.
            if (backToTopWasHidden) {
                backToTop.classList.add("d-none");
            }

            // Check whether the two elements overlap on screen.
            const deliveryLinkBounds = deliveryAppsLink.getBoundingClientRect();
            overlapsDeliveryLink =
                deliveryLinkBounds.left < backToTopBounds.right &&
                deliveryLinkBounds.right > backToTopBounds.left &&
                deliveryLinkBounds.top < backToTopBounds.bottom &&
                deliveryLinkBounds.bottom > backToTopBounds.top;
        }

        // Hide it near the top, while the mobile menu is open, or when it overlaps the link.
        const shouldHide = window.scrollY < 200 || isOffcanvasOpen || overlapsDeliveryLink;
        backToTop.classList.toggle("d-none", shouldHide);
    };

    // Update when the page scrolls or the window is resized.
    window.addEventListener("scroll", updateBackToTopVisibility, { passive: true });
    window.addEventListener("resize", updateBackToTopVisibility, { passive: true });

    if (navbarOffcanvas) {
        // Hide the back-to-top link while the Bootstrap offcanvas menu is open.
        navbarOffcanvas.addEventListener("show.bs.offcanvas", () => {
            isOffcanvasOpen = true;
            updateBackToTopVisibility();
        });

        navbarOffcanvas.addEventListener("hidden.bs.offcanvas", () => {
            isOffcanvasOpen = false;
            updateBackToTopVisibility();
        });
    }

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
    if (!(toggle instanceof HTMLButtonElement)) {
        return;
    }

    // Read the password input's ID from data-password-target.
    const targetId = toggle.dataset.passwordTarget;
    const passwordInput = targetId ? document.getElementById(targetId) : null;

    if (!(passwordInput instanceof HTMLInputElement)) {
        throw new Error("Password toggle target is missing or is not an input.");
    }

    // Toggle the input type and update the accessible label.
    toggle.addEventListener("click", () => {
        const shouldShowPassword = passwordInput.type === "password";
        passwordInput.type = shouldShowPassword ? "text" : "password";
        toggle.textContent = shouldShowPassword ? "Hide" : "Show";
        toggle.setAttribute("aria-label", shouldShowPassword ? "Hide password" : "Show password");
        toggle.setAttribute("aria-pressed", String(shouldShowPassword));
    });
});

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
    const validatePasswordMatch = () => {
        const passwordsMatch =
            !confirmPassword.value || confirmPassword.value === accountPassword.value;
        confirmPassword.setCustomValidity(passwordsMatch ? "" : "Passwords do not match.");
    };

    accountPassword.addEventListener("input", validatePasswordMatch);
    confirmPassword.addEventListener("input", validatePasswordMatch);

    // Explain that the details were not sent because no backend is connected yet.
    createAccountForm.addEventListener("submit", (event) => {
        event.preventDefault();
        createAccountStatus.textContent =
            "Account creation is not connected yet. Your details were not sent.";
        createAccountStatus.hidden = false;
    });
}
