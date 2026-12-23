// AJAX without an API or JSON: send the form to the same PHP page,
// receive HTML, and replace only the parts that changed.
document.addEventListener("submit", function (event) {
    const form = event.target;
    const parts = form.getAttribute("data-ajax");

    if (!parts) {
        return;
    }
    event.preventDefault();

    const question = form.getAttribute("data-confirm");
    if (question && !confirm(question)) {
        return;
    }

    const data = new FormData(form);
    if (event.submitter && event.submitter.name) {
        data.set(event.submitter.name, event.submitter.value);
    }

    // getAttribute is needed because some forms have an input named "action"
    let url = form.getAttribute("action").split("#")[0];
    const options = { method: form.getAttribute("method").toUpperCase() };

    if (options.method === "GET") {
        url += "?" + new URLSearchParams(data).toString();
    } else {
        options.body = data;
    }

    fetch(url, options)
        .then(function (response) {
            if (!response.ok) {
                throw new Error("Error " + response.status);
            }
            return response.text();
        })
        .then(function (html) {
            const page = new DOMParser().parseFromString(html, "text/html");

            parts.split(",").forEach(function (selector) {
                const oldPart = document.querySelector(selector);
                const newPart = page.querySelector(selector);

                // Missing part usually means the session ended
                if (!oldPart || !newPart) {
                    window.location.reload();
                    return;
                }
                oldPart.replaceWith(newPart);
            });

            // Keep the search box and category buttons in step
            ["search", "category"].forEach(function (name) {
                if (data.has(name)) {
                    document.querySelectorAll('input[type="hidden"][name="' + name + '"]').forEach(function (input) {
                        input.value = data.get(name);
                    });
                }
            });
        })
        .catch(function (error) {
            alert("Request failed. " + error.message);
        });
});
