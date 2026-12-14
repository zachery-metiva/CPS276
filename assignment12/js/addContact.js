/*
  addContact.js - Add Contact screen

  Flow:
    Submit
      -> Fetch JSON to controllers/addContact.php
      -> PHP reports every field error in one response (empty and format)
      -> errors: show each message under its field and keep what was typed
      -> success: show "Contact Information Added" and clear the form

  JSON keys are first_name, zip_code, etc. The MySQL columns are fname, zip.
*/

/* Show a sentence in green (success) or red (error). */
function showMessage(element, text, isError) {
  if (!element) {
    return;
  }
  element.textContent = text; // text, not HTML, so user data cannot inject tags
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
  document.querySelectorAll("#contactForm .form-control, #contactForm .form-select").forEach((field) => {
    field.classList.remove("is-invalid");
  });
}

/* Put PHP error messages under the matching inputs. */
function showFieldErrors(errors) {
  clearFieldErrors();
  if (!errors) {
    return;
  }
  // errors looks like { city: "You must enter a valid city." }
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
    address: document.querySelector("#address").value.trim(),
    city: document.querySelector("#city").value.trim(),
    state: document.querySelector("#state").value,
    zip_code: document.querySelector("#zip_code").value.trim(),
    phone: document.querySelector("#phone").value.trim(),
    email: document.querySelector("#email").value.trim()
  };
}

/* Form submit: Fetch POST the contact as JSON. */
async function addContact(event) {
  event.preventDefault(); // Stay on this page. Without this, the browser reloads.

  const acknowledgment = document.querySelector("#acknowledgment");
  showMessage(acknowledgment, "", false);
  clearFieldErrors();

  const payload = getFormData();

  try {
    const response = await fetch("controllers/addContact.php", {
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
      showFieldErrors(data.errors); // The typed values stay in the form.
      return;
    }

    // Success: blank form for the next contact, message stays visible.
    document.querySelector("#contactForm").reset();
    clearFieldErrors();
  } catch (error) {
    console.error(error);
    showMessage(acknowledgment, "Could not add the contact. Please try again later.", true);
  }
}

const contactForm = document.querySelector("#contactForm");
if (contactForm) {
  contactForm.addEventListener("submit", addContact);
}
