let id = 1; // يبدأ العد من 1

function addStudent() {
  const name = document.getElementById("name").value.trim();
  const age = document.getElementById("age").value.trim();

  const nameError = document.getElementById("nameError");
  const ageError = document.getElementById("ageError");

  nameError.textContent = "";
  ageError.textContent = "";


  if (!name) {
    nameError.textContent = "Student Name is Requires";
    return;
  }
  if (name.length <= 3) {
    nameError.textContent = "Name Length Must be greater than 3";
    return;
  }
  if (!age) {
    ageError.textContent = "Age is Requires";
    return;
  }
  if (age <= 18) {
    ageError.textContent = "Age Must be greater than 18";
    return;
  }

  // Add Row
  const table = document.getElementById("studentTable").getElementsByTagName("tbody")[0];
  const newRow = table.insertRow();

  newRow.insertCell(0).textContent = id++;
  newRow.insertCell(1).textContent = name;
  newRow.insertCell(2).textContent = age;

  const actionCell = newRow.insertCell(3);
  const deleteLink = document.createElement("a");
  deleteLink.textContent = "delete Student";
  deleteLink.onclick = function () {
    table.deleteRow(newRow.rowIndex - 1);
  };
  actionCell.appendChild(deleteLink);
 
  document.getElementById("name").value = "";
  document.getElementById("age").value = "";
}
