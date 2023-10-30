var total_rows = 1;

function addToLocalStorage(id) {
  var storedElements = JSON.parse(localStorage.getItem('addedElements')) || [];
  storedElements.push(id);
  localStorage.setItem('addedElements', JSON.stringify(storedElements));
  console.log('Added to local storage: ' + id);
}

function removeFromLocalStorage(id) {
  var storedElements = JSON.parse(localStorage.getItem('addedElements')) || [];
  var index = storedElements.indexOf(id);
  if (index !== -1) {
    storedElements.splice(index, 1);
    localStorage.setItem('addedElements', JSON.stringify(storedElements));
    console.log('Removed from local storage: ' + id);
  }
}

function createElementsFromLocalStorage() {
  var storedElements = JSON.parse(localStorage.getItem('addedElements')) || [];
  var container = document.getElementById("add-manajemen"); // Assuming you have a container element

  storedElements.forEach(function(elementId) {
    container.innerHTML += `
    <div class="card-footer text-dark mb-3">
      <h4 class="card-title">Data Manajemen Perusahaan ${elementId}</h4>
    </div>
    <!-- ... (rest of your HTML) ... -->
  `;
  });
}

// Call createElementsFromLocalStorage when the page loads
$(document).ready(function() {
  createElementsFromLocalStorage();
});

$(document).on('click', '.add-manajemen', function() {
  var table = document.getElementById("add-manajemen");
  var id = total_rows + 1;

  // Create a new div element
  var newDiv = document.createElement("div");
  newDiv.id = id; // Give the element an ID

  newDiv.innerHTML = `
  <div class="card-footer text-dark mb-3">
    <h4 class="card-title">Data Manajemen Perusahaan ${id}</h4>
  </div>
  <!-- ... (rest of your HTML) ... -->
  `;

  // Append the new div to the file-add div
  table.appendChild(newDiv);

  total_rows++;

  // Add the element's ID to local storage
  addToLocalStorage(newDiv.id);
});

// Function to remove elements that were added before the page was refreshed
function decrementIdsInLocalStorage() {
  var storedElements = JSON.parse(localStorage.getItem('addedElements')) || [];
  var updatedElements = [];

  storedElements.forEach(function(elementId) {
    var numericId = parseInt(elementId);
    if (!isNaN(numericId)) {
      numericId--;
      updatedElements.push(numericId.toString());
    } else {
      updatedElements.push(elementId); // Keep non-numeric IDs unchanged
    }
  });

  localStorage.setItem('addedElements', JSON.stringify(updatedElements));
}

$(document).on('click', '.remove-manajemen', function() {
  // Get the last dynamically added file input
  var lastFileInput = $('#add-manajemen').children().last();

  // Remove the last file input
  lastFileInput.remove();

  // Decrease the total_rows count
  if (total_rows > 1) {
    total_rows--;
  }
  decrementIdsInLocalStorage();
});