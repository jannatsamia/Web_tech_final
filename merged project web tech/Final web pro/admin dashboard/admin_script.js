let approveButtons = document.querySelectorAll(".approve-btn");

approveButtons.forEach(function (button) {

    button.addEventListener("click", function () {

        if (button.innerHTML === "Approved") {
            alert("This booking is already approved.");
            return;
        }
        let row = button.closest("tr");
        let status = row.querySelector(".status");
        status.innerHTML = "Approved";

        status.classList.remove("pending");
        status.classList.add("approved");

        button.innerHTML = "Approved";
        let pending = document.getElementById("pendingBookings");

        pending.innerHTML = Number(pending.innerHTML) - 1;

        alert("Booking approved successfully!");
    });
});


let addButton = document.getElementById("addDestination");

if (addButton) {
    addButton.addEventListener("click", function () {
        let name = document.getElementById("destinationName");
        let location = document.getElementById("destinationLocation");

        if (name.value.trim() === "" || location.value.trim() === "") {
            alert("Please enter destination name and location.");
            return;
        }

        let table = document.getElementById("destinationTable");

        let row = document.createElement("tr");
        row.innerHTML =
            "<td>" + name.value + "</td>" +
            "<td>" + location.value + "</td>" +
            '<td><button class="delete-btn">Delete</button></td>';
        table.appendChild(row);

        let total = document.getElementById("totalDestinations");

        total.innerHTML = Number(total.innerHTML) + 1;
        name.value = "";

        location.value = "";


        alert("Destination added successfully!");

    });

}


let destinationTable = document.getElementById("destinationTable");

if (destinationTable) {
    destinationTable.addEventListener("click", function (event) {
        if (event.target.classList.contains("delete-btn")) {

            let confirmDelete = confirm(
                "Are you sure you want to delete this destination?"
            );


            if (confirmDelete) {
                event.target.closest("tr").remove();
                let total = document.getElementById("totalDestinations");
                total.innerHTML = Number(total.innerHTML) - 1;
                alert("Destination deleted successfully!");
            }
        }
    });
}
