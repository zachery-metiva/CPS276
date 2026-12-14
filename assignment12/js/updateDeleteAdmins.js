/*
  updateDeleteAdmins.js - Update/Delete Admins screen (admins only)

    Page load       -> Fetch GET controllers/listAdmins.php, build one row per account
    Update (a row)  -> Fetch POST controllers/updateAdmin.php with names, email, status, and id
    Delete (a row)  -> Fetch POST controllers/deleteAdmin.php with that row's id
  Passwords are never sent to this page, and updating an account leaves its password unchanged.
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
  tr.querySelectorAll(".form-control, .form-select").forEach((field) => {
    field.classList.remove("is-invalid");
  });
  if (!errors) {
    return;
  }
  for (const fieldName in errors) {
    const field = tr.querySelector("[name='" + fieldName + "']");
    if (field) {
      field.classList.add("is-invalid");
    }
  }
}

/* Read one table row plus the account id stored on the <tr>. */
function getRowData(tr) {
  return {
    id: tr.dataset.id,
    first_name: tr.querySelector("input[name='first_name']").value.trim(),
    last_name: tr.querySelector("input[name='last_name']").value.trim(),
    email: tr.querySelector("input[name='email']").value.trim(),
    status: tr.querySelector("select[name='status']").value
  };
}

/* Build one editable <input type="text"> cell. */
function createInputCell(name, value) {
  const td = document.createElement("td");
  const input = document.createElement("input");
  input.type = "text";
  input.classList.add("form-control");
  input.name = name;
  input.value = value;
  td.append(input);
  return td;
}

/* Build the status dropdown cell with the account's current status selected. */
function createStatusCell(value) {
  const td = document.createElement("td");
  const select = document.createElement("select");
  select.classList.add("form-select");
  select.name = "status";

  ["staff", "admin"].forEach((status) => {
    const option = document.createElement("option");
    option.value = status;
    option.textContent = status.charAt(0).toUpperCase() + status.slice(1);
    option.selected = status === value;
    select.append(option);
  });

  td.append(select);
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

/* Build the rows from the JSON admins array. */
function renderAdmins(admins) {
  const tbody = document.querySelector("#adminsTableBody");
  const panel = document.querySelector("#adminsPanel");
  const listMessage = document.querySelector("#listMessage");

  tbody.innerHTML = "";

  if (!admins || admins.length === 0) {
    showMessage(listMessage, "There are no records to display", false);
    panel.classList.add("d-none");
    return;
  }

  panel.classList.remove("d-none");

  admins.forEach((admin) => {
    const tr = document.createElement("tr");
    tr.dataset.id = admin.id;
    tr.append(createInputCell("first_name", admin.first_name));
    tr.append(createInputCell("last_name", admin.last_name));
    tr.append(createInputCell("email", admin.email));
    tr.append(createStatusCell(admin.status));
    tr.append(createButtonCell("Update", "update-btn", "btn-primary"));
    tr.append(createButtonCell("Delete", "delete-btn", "btn-danger"));
    tbody.append(tr);
  });
}

/* Fetch GET every account. keepMessage true leaves the success/error sentence in place. */
async function loadAdmins(keepMessage) {
  const listMessage = document.querySelector("#listMessage");
  if (!keepMessage) {
    showMessage(listMessage, "Loading admins...", false);
  }

  try {
    const response = await fetch("controllers/listAdmins.php");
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
    renderAdmins(data.admins);
  } catch (error) {
    console.error(error);
    showMessage(listMessage, "Could not load the admins. Please try again later.", true);
  }
}

/* Update button on one row. */
async function updateAdmin(tr) {
  const listMessage = document.querySelector("#listMessage");
  showRowFieldErrors(tr, {});

  try {
    const response = await fetch("controllers/updateAdmin.php", {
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
      return;
    }

    await loadAdmins(true);
    showMessage(listMessage, data.message, false);
  } catch (error) {
    console.error(error);
    showMessage(listMessage, "Could not update the admin. Please try again later.", true);
  }
}

/* Delete button on one row: send only that row's id. */
async function deleteAdmin(tr) {
  const listMessage = document.querySelector("#listMessage");

  try {
    const response = await fetch("controllers/deleteAdmin.php", {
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

    await loadAdmins(true);
    if (document.querySelector("#adminsTableBody").children.length > 0) {
      showMessage(listMessage, data.message, false);
    }
  } catch (error) {
    console.error(error);
    showMessage(listMessage, "Could not delete the admin. Please try again later.", true);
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
    updateAdmin(tr);
  }
  if (button.classList.contains("delete-btn")) {
    deleteAdmin(tr);
  }
}

const adminsTableBody = document.querySelector("#adminsTableBody");
if (adminsTableBody) {
  adminsTableBody.addEventListener("click", handleRowAction);
  loadAdmins(false);
}
