
const form = document.getElementById("hotelForm");

form.addEventListener("submit", function (event) {

    event.preventDefault();
    clearErrors();

    let hotelName = document.getElementById("hotelName");
    let email = document.getElementById("email");
    let password = document.getElementById("password");
    let phone = document.getElementById("phone");
    let hotelLink = document.getElementById("hotelLink");
    let license = document.getElementById("license");
    let address = document.getElementById("address");
    let postalCode = document.getElementById("postalCode");

    let valid = true;

    if (hotelName.value.trim() === "") {

        showError(hotelName, "hotelNameError", "Hotel name is required.");
        valid = false;

    } else if (hotelName.value.trim().length < 2) {

        showError(hotelName, "hotelNameError", "Hotel name must contain at least 2 characters.");
        valid = false;

    } else {

        showSuccess(hotelName);
    }

    if (email.value.trim() === "") {

        showError(email, "emailError", "Email is required.");
        valid = false;

    } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim())) {

        showError(email, "emailError", "Invalid email address.");
        valid = false;

    } else {

        showSuccess(email);
    }

    if (password.value === "") {

        showError(password, "passwordError", "Password is required.");
        valid = false;

    } else if (password.value.length < 8) {

        showError(password, "passwordError", "Password must be at least 8 characters.");
        valid = false;

    } else {

        showSuccess(password);
    }

    if (phone.value.trim() === "") {

        showError(phone, "phoneError", "Contact number is required.");
        valid = false;

    } else if (!/^01[3-9]\d{8}$/.test(phone.value.trim())) {

        showError(phone, "phoneError", "Enter a valid Bangladeshi phone number.");
        valid = false;

    } else {

        showSuccess(phone);
    }

    if (hotelLink.value.trim() !== "" &&
        !/^https?:\/\/.+\..+/.test(hotelLink.value.trim())) {

        showError(hotelLink, "hotelLinkError", "Enter a valid website link.");
        valid = false;

    } else if (hotelLink.value.trim() !== "") {

        showSuccess(hotelLink);
    }

    if (license.value.trim() === "") {

        showError(license, "licenseError", "Licence number is required.");
        valid = false;

    } else {

        showSuccess(license);
    }

    if (address.value.trim() === "") {

        showError(address, "addressError", "Address is required.");
        valid = false;

    } else if (address.value.trim().length < 10) {

        showError(address, "addressError", "Address must be at least 10 characters.");
        valid = false;

    } else {

        showSuccess(address);
    }

    if (postalCode.value.trim() === "") {

        showError(postalCode, "postalCodeError", "Postal code is required.");
        valid = false;

    } else if (!/^\d{4}$/.test(postalCode.value.trim())) {

        showError(postalCode, "postalCodeError", "Postal code must be 4 digits.");
        valid = false;

    } else {

        showSuccess(postalCode);
    }

    if (valid) {
        form.submit();   // sent to hotelreg.php (saved in database)
    }

});

function showError(input, errorId, message) {

    input.classList.add("errorBorder");
    input.classList.remove("successBorder");

    document.getElementById(errorId).innerHTML = message;
}


function showSuccess(input) {

    input.classList.remove("errorBorder");
    input.classList.add("successBorder");

}

function clearErrors() {

    let errors = document.querySelectorAll(".error");

    errors.forEach(function (item) {

        item.innerHTML = "";

    });

    let fields = document.querySelectorAll("input, textarea");

    fields.forEach(function (field) {

        field.classList.remove("errorBorder");
        field.classList.remove("successBorder");

    });

    document.getElementById("formMessage").textContent = "";

}


form.addEventListener("reset", function () {

    clearErrors();

});
