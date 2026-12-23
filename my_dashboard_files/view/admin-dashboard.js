let destinationForm = document.getElementById("destinationForm");

destinationForm.addEventListener("submit", function (event) {

    let name = document.getElementById("destinationName");
    let location = document.getElementById("destinationLocation");
    let category = document.getElementById("destinationCategory");
    let price = document.getElementById("destinationPrice");

    let valid = true;

    document.querySelectorAll("#destinationForm .error").forEach(function (item) {
        item.innerHTML = "";
    });

    if (name.value.trim() === "") {
        document.getElementById("destinationNameError").innerHTML = "Destination name is required.";
        valid = false;
    } else if (!/^[A-Za-z' -]{3,100}$/.test(name.value.trim())) {
        document.getElementById("destinationNameError").innerHTML = "Name must be at least 3 letters.";
        valid = false;
    }

    if (location.value.trim().length < 3) {
        document.getElementById("destinationLocationError").innerHTML = "Location must be at least 3 characters.";
        valid = false;
    }

    if (category.value === "") {
        document.getElementById("destinationCategoryError").innerHTML = "Please select a category.";
        valid = false;
    }

    if (!/^[0-9]+$/.test(price.value.trim())) {
        document.getElementById("destinationPriceError").innerHTML = "Price must be a number.";
        valid = false;
    } else if (price.value < 500 || price.value > 100000) {
        document.getElementById("destinationPriceError").innerHTML = "Price must be between 500 and 100000.";
        valid = false;
    }

    if (valid === false) {
        event.preventDefault();
    }
});


