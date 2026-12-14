/*
  addAdmin.js - Add Admin screen (admins only)

  Flow:
    Submit
      -> Fetch JSON to controllers/addAdmin.php
      -> PHP validates, rejects a duplicate email, hashes the password, inserts
      -> errors: show each message under its field and keep what was typed
      -> success: show "Admin Information Added" and clear the form
*/

/* Show a sentence in green (success) or red (error). */
function showMessage(element, text, isError) {
  if (!element) {
    return;
  }
  element.textContent = text;
  element.classList.remove("text-danger", "text-success");
  if (text === "") {
    return;
  }
  element.classList.add(isError ? "text-danger" : "text-success");
}

/* Wipe per-field messages and red outlines on the form. */
function clearFieldErrors() {
  document.querySelectorAll("[id^='error_']").forEach((box) => {
    box.textContent = "";
  });
  document.querySelectorAll("#adminForm .form-control, #adminForm .form-select").forEach((field) => {
    field.classList.remove("is-invalid");
  });
}

/* Put PHP error messages under the matching inputs. */
function showFieldErrors(errors) {
  clearFieldErrors();
  if (!errors) {
    return;
  }
  for (const fieldName in errors) {
    const box = document.querySelector("#error_" + fieldName);
    const field = document.querySelector("#" + fieldName);
    if (box) {
      box.textContent = errors[fieldName];
    }
    if (field) {
      field.classList.add("is-invalid");
    }
  }
}

/* Read the form into a plain object. Keys must match PHP. */
function getFormData() {
  return {
    first_name: document.querySelector("#first_name").value.trim(),
    last_name: document.querySelector("#last_name").value.trim(),
    email: document.querySelector("#email").value.trim(),
    password: document.querySelector("#password").value,
    status: document.querySelector("#status").value
  };
}

/* Form submit: Fetch POST the new account as JSON. */
async function addAdmin(event) {
  event.preventDefault();

  const acknowledgment = document.querySelector("#acknowledgment");
  showMessage(acknowledgment, "", false);
  clearFieldErrors();

  const payload = getFormData();

  try {
    const response = await fetch("controllers/addAdmin.php", {
      method: "POST",
      headers: {
        "Content-Type": "application/json"
      },
      body: JSON.stringify(payload)
    });

    if (!response.ok) {
      throw new Error("Network response was not ok");
    }

    const data = await response.json();
    showMessage(acknowledgment, data.message, data.error);

    if (data.error) {
      showFieldErrors(data.errors);
      return;
    }

    document.querySelector("#adminForm").reset();
    clearFieldErrors();
  } catch (error) {
    console.error(error);
    showMessage(acknowledgment, "Could not add the admin. Please try again later.", true);
  }
}

const adminForm = document.querySelector("#adminForm");
if (adminForm) {
  adminForm.addEventListener("submit", addAdmin);
}
