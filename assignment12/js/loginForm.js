/*
  loginForm.js - Login screen

  Sends the email and password to controllers/loginProc.php with Fetch.
  PHP checks the password against the stored hash and, on success, saves the
  user's name and status in the session. This file then moves the browser
  to the welcome page. On failure it shows the messages PHP sent back.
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

/* Wipe per-field messages and red outlines. */
function clearFieldErrors() {
  document.querySelectorAll("[id^='error_']").forEach((box) => {
    box.textContent = "";
  });
  document.querySelectorAll("#loginForm .form-control").forEach((field) => {
    field.classList.remove("is-invalid");
  });
}

/* Put each PHP error message under the matching input. */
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

/* Form submit: Fetch POST the credentials as JSON. */
async function login(event) {
  event.preventDefault(); // Stay on this page; Fetch sends the data.

  const acknowledgment = document.querySelector("#acknowledgment");
  showMessage(acknowledgment, "", false);
  clearFieldErrors();

  const payload = {
    email: document.querySelector("#email").value.trim(),
    password: document.querySelector("#password").value
  };

  try {
    const response = await fetch("controllers/loginProc.php", {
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

    if (data.error) {
      showMessage(acknowledgment, data.message, true);
      showFieldErrors(data.errors);
      return;
    }

    // The session is set on the server; load the welcome page.
    window.location.href = data.redirect;
  } catch (error) {
    console.error(error);
    showMessage(acknowledgment, "Could not log in. Please try again later.", true);
  }
}

const loginForm = document.querySelector("#loginForm");
if (loginForm) {
  loginForm.addEventListener("submit", login);
}
