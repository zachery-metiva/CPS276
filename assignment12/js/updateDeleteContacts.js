/*
  updateDeleteContacts.js - Update/Delete Contacts screen

  This page is also the contact list.
    Page load       -> Fetch GET controllers/listContacts.php, build one row per contact
    Update (a row)  -> Fetch POST controllers/updateContact.php with that row's values and id
    Delete (a row)  -> Fetch POST controllers/deleteContact.php with that row's id
  After a successful update or delete the table is reloaded from MySQL.
  Each <tr> keeps the contact id in data-id.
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

/* Highlight invalid inputs in one table row after a failed update. */
function showRowFieldErrors(tr, errors) {
  tr.querySelectorAll("input[type='text']").forEach((input) => {
    input.classList.remove("is-invalid");
  });
  if (!errors) {
    return;
  }
  for (const fieldName in errors) {
    const field = tr.querySelector("input[name='" + fieldName + "']");
    if (field) {
      field.classList.add("is-invalid");
    }
  }
}

/* Read one table row's inputs plus the contact id stored on the <tr>. */
function getRowData(tr) {
  return {
    id: tr.dataset.id,
    first_name: tr.querySelector("input[name='first_name']").value.trim(),
    last_name: tr.querySelector("input[name='last_name']").value.trim(),
    address: tr.querySelector("input[name='address']").value.trim(),
    city: tr.querySelector("input[name='city']").value.trim(),
    state: tr.querySelector("input[name='state']").value.trim(),
    zip_code: tr.querySelector("input[name='zip_code']").value.trim(),
    phone: tr.querySelector("input[name='phone']").value.trim(),
    email: tr.querySelector("input[name='email']").value.trim()
  };
}

/* Build one editable <input type="text"> cell. name matches the JSON key. */
function createInputCell(name, value) {
  const td = document.createElement("td");
  const input = document.createElement("input");
  input.type = "text";
  input.classList.add("form-control");
  input.name = name;
  input.value = value; // assigning .value is safe (not innerHTML)
  td.append(input);
  return td;
}

/* Build a table cell that holds an Update or Delete button. */
function createButtonCell(label, className, buttonClass) {
  const td = document.createElement("td");
  const button = document.createElement("button");
  button.type = "button";
  button.textContent = label;
  button.classList.add("btn", "btn-sm", buttonClass, className);
  td.append(button);
  return td;
}

/* Build the rows from the JSON contacts array. */
function renderContacts(contacts) {
  const tbody = document.querySelector("#contactsTableBody");
  const panel = document.querySelector("#contactsPanel");
  const listMessage = document.querySelector("#listMessage");

  tbody.innerHTML = ""; // Clear old rows so a reload does not duplicate them.

  if (!contacts || contacts.length === 0) {
    showMessage(listMessage, "There are no records to display", false);
    panel.classList.add("d-none"); // Hide the empty table
    return;
  }

  panel.classList.remove("d-none");

  contacts.forEach((contact) => {
    const tr = document.createElement("tr");
    tr.dataset.id = contact.id;
    tr.append(createInputCell("first_name", contact.first_name));
    tr.append(createInputCell("last_name", contact.last_name));
    tr.append(createInputCell("address", contact.address));
    tr.append(createInputCell("city", contact.city));
    tr.append(createInputCell("state", contact.state));
    tr.append(createInputCell("zip_code", contact.zip_code));
    tr.append(createInputCell("phone", contact.phone));
    tr.append(createInputCell("email", contact.email));
    tr.append(createButtonCell("Update", "update-btn", "btn-primary"));
    tr.append(createButtonCell("Delete", "delete-btn", "btn-danger"));
    tbody.append(tr);
  });
}

/* Fetch GET every contact. keepMessage true leaves the success/error sentence in place. */
async function loadContacts(keepMessage) {
  const listMessage = document.querySelector("#listMessage");
  if (!keepMessage) {
    showMessage(listMessage, "Loading contacts...", false);
  }

  try {
    const response = await fetch("controllers/listContacts.php");
    if (!response.ok) {
      throw new Error("Network response was not ok");
    }

    const data = await response.json();
    if (data.error) {
      showMessage(listMessage, data.message, true);
      return;
    }

    if (!keepMessage) {
      showMessage(listMessage, "", false);
    }
    renderContacts(data.contacts);
  } catch (error) {
    console.error(error);
    showMessage(listMessage, "Could not load the contacts. Please try again later.", true);
  }
}

/* Update button on one row. */
async function updateContact(tr) {
  const listMessage = document.querySelector("#listMessage");
  showRowFieldErrors(tr, {});

  try {
    const response = await fetch("controllers/updateContact.php", {
      method: "POST",
      headers: {
        "Content-Type": "application/json"
      },
      body: JSON.stringify(getRowData(tr))
    });

    if (!response.ok) {
      throw new Error("Network response was not ok");
    }

    const data = await response.json();
    if (data.error) {
      showRowFieldErrors(tr, data.errors);
      showMessage(listMessage, data.message, true);
      return; // Keep the typed values; do not rebuild the table.
    }

    await loadContacts(true);
    showMessage(listMessage, data.message, false);
  } catch (error) {
    console.error(error);
    showMessage(listMessage, "Could not update the contact. Please try again later.", true);
  }
}

/* Delete button on one row: send only that row's id. */
async function deleteContact(tr) {
  const listMessage = document.querySelector("#listMessage");

  try {
    const response = await fetch("controllers/deleteContact.php", {
      method: "POST",
      headers: {
        "Content-Type": "application/json"
      },
      body: JSON.stringify({ id: tr.dataset.id })
    });

    if (!response.ok) {
      throw new Error("Network response was not ok");
    }

    const data = await response.json();
    if (data.error) {
      showMessage(listMessage, data.message, true);
      return;
    }

    await loadContacts(true);
    // An empty table already shows "There are no records to display".
    if (document.querySelector("#contactsTableBody").children.length > 0) {
      showMessage(listMessage, data.message, false);
    }
  } catch (error) {
    console.error(error);
    showMessage(listMessage, "Could not delete the contact. Please try again later.", true);
  }
}

/* One listener on the tbody handles every Update/Delete button (event delegation). */
function handleRowAction(event) {
  const button = event.target.closest("button");
  if (!button) {
    return;
  }
  const tr = button.closest("tr");

  if (button.classList.contains("update-btn")) {
    updateContact(tr);
  }
  if (button.classList.contains("delete-btn")) {
    deleteContact(tr);
  }
}

const contactsTableBody = document.querySelector("#contactsTableBody");
if (contactsTableBody) {
  contactsTableBody.addEventListener("click", handleRowAction);
  loadContacts(false);
}
