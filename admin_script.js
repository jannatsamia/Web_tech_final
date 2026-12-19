// Add destination: simple browser-side check, then the form is sent to admin.php (saved in database)
let addForm = document.getElementById("addDestinationForm");

if (addForm) {
    addForm.addEventListener("submit", function (event) {
        let name = document.getElementById("destinationName");
        let location = document.getElementById("destinationLocation");

        if (name.value.trim() === "" || location.value.trim() === "") {
            event.preventDefault();
            alert("Please enter destination name and location.");
        }
    });
}

// Delete destination: ask before sending the form
let destinationTable = document.getElementById("destinationTable");

if (destinationTable) {
    destinationTable.addEventListener("submit", function (event) {
        if (event.target.classList.contains("delete-form")) {
            let confirmDelete = confirm("Are you sure you want to delete this destination?");
            if (!confirmDelete) {
                event.preventDefault();
            }
        }
    });
}
