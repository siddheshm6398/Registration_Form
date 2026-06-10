document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("registrationForm");
    const pages = [
        document.getElementById("form-data-pg1"),
        document.getElementById("form-data-pg2"),
        document.getElementById("form-data-pg3")
    ];

    // Elements for page navigation
    const next1 = document.getElementById("pg1-next");
    const prev2 = document.getElementById("pg2-prev");
    const next2 = document.getElementById("pg2-next");
    const prev3 = document.getElementById("pg3-prev");

    // "Others" profession logic
    const otherContainer = document.getElementById("other-profession-container");
    const otherInput = document.getElementById("other_profession");
    const professionRadios = document.querySelectorAll('input[name="profession"]');

    // --- 1. Multi-step Page Navigation ---
    function switchPage(fromPageIdx, toPageIdx) {
        pages[fromPageIdx].classList.add("hidden");
        pages[toPageIdx].classList.remove("hidden");
    }

    next1.addEventListener("click", function (e) {
        e.preventDefault();
        if (validatePage1()) switchPage(0, 1);
    });

    prev2.addEventListener("click", function (e) {
        e.preventDefault();
        switchPage(1, 0);
    });

    next2.addEventListener("click", function (e) {
        e.preventDefault();
        if (validatePage2()) switchPage(1, 2);
    });

    prev3.addEventListener("click", function (e) {
        e.preventDefault();
        switchPage(2, 1);
    });

    // --- 2. Conditional "Others" Input Show/Hide ---
    professionRadios.forEach(radio => {
        radio.addEventListener("change", function () {
            if (this.id === "prof-others") {
                otherContainer.classList.remove("d-none");
                otherInput.required = true;
            } else {
                otherContainer.classList.add("d-none");
                otherInput.required = false;
                otherInput.value = ""; // Clear out input
            }
        });
    });

    // --- 3. Client-Side Basic Validation Functions ---
    function validatePage1() {
        let isValid = true;
        const requiredInputs = pages[0].querySelectorAll("input[required], select[required]");

        requiredInputs.forEach(input => {
            const errorSpan = input.parentElement.querySelector(".error-message");
            if (!input.value.trim() || (input.pattern && !new RegExp(input.pattern).test(input.value))) {
                if (errorSpan) errorSpan.textContent = input.title || "This field is required.";
                isValid = false;
            } else {
                if (errorSpan) errorSpan.textContent = "";
            }
        });
        return isValid;
    }

    function validatePage2() {
        const checkedRadio = document.querySelector('input[name="profession"]:checked');
        const groupContainer = document.querySelector(".radio-group-container");
        const errorSpan = groupContainer.querySelector(".text-center .error-message");

        if (!checkedRadio) {
            errorSpan.textContent = "Please select your professional representation.";
            return false;
        }
        errorSpan.textContent = "";

        if (checkedRadio.value === "Others" && !otherInput.value.trim()) {
            otherInput.parentElement.querySelector(".error-message").textContent = "Please specify your profession.";
            return false;
        }
        return true;
    }

    // --- 4. Form AJAX Submission (The API Connection) ---
    form.addEventListener("submit", function (e) {
        e.preventDefault();

        const agreementCheckbox = document.getElementById("agreement");
        const agreementError = agreementCheckbox.parentElement.nextElementSibling;

        if (!agreementCheckbox.checked) {
            agreementError.textContent = "You must accept the conditions to proceed.";
            return;
        }
        agreementError.textContent = "";

        // Collect all data into FormData format
        const formData = new FormData(form);

        // Target your PHP processing script URL
        const backendApiUrl = "submit.php";

        // Display basic loading state
        const alertBox = document.getElementById("formAlert");
        alertBox.style.display = "block";
        alertBox.className = "alert alert-info";
        alertBox.textContent = "Processing registration, please wait...";

        fetch(backendApiUrl, {
            method: "POST",
            body: formData
        })
            .then(response => {
                // Read response status code
                if (!response.ok) {
                    return response.json().then(err => { throw err; });
                }
                return response.json();
            })
            .then(data => {
                if (data.status === "success") {
                    // Hide loading alert box
                    alertBox.style.display = "none";
                    form.style.display = "none";
                    // Populate and reveal your dynamic outcome window
                    document.getElementById("success-message").textContent = data.message;
                    document.getElementById("registration-id").textContent = data.registration_id;
                    document.getElementById("qr-image").src =
                        "data:image/png;base64," + data.qr_code;
                    document.getElementById("result-container").style.display = "block";
                } else {
                    throw data;
                }
            })
            .catch(error => {
                alertBox.className = "alert alert-danger";
                // Check if backend singled out a targeted conflict field (e.g. mob_num duplicated)
                if (error.target === "mob_num") {
                    alertBox.textContent = error.message;
                    // Walk user back to step 1 to fix the specific error
                    switchPage(2, 0);
                } else {
                    alertBox.textContent = error.message || "An unexpected system exception occurred.";
                }
            });
    });
});