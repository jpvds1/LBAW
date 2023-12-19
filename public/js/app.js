// Search Bar
const searchBarMember = document.querySelector("#searchMember");
const searchBarUser = document.querySelector("#searchUser");
const searchBarProject = document.querySelector("#searchProject");
const searchBarTask = document.querySelector("#searchTask");

// Check Boxes
/*
const blockedCheckBox = document.querySelector("#blocked");
const unblockedCheckBox = document.querySelector("#unblocked");
const assignedCheckBox = document.querySelector("#assigned");
const unassignedCheckBox = document.querySelector("#unassigned");
const finishedCheckBox = document.querySelector("#finished");
const unfinishedCheckBox = document.querySelector("#unfinished");
const inprogressCheckBox = document.querySelector("#inprogress");
const idleCheckBox = document.querySelector("#idle");
const favoriteCheckBox = document.querySelector("#favorite");
const notfavoriteCheckBox = document.querySelector("#notfavorite");
const archivedCheckBox = document.querySelector("#archived");
const openCheckBox = document.querySelector("#open");
const businessCheckBox = document.querySelector("#business");
const productdevelopmentCheckBox = document.querySelector("#productdevelopment");
const servicedevelopmentCheckBox = document.querySelector("#servicedevelopment");
const researchCheckBox = document.querySelector("#research");
const managementCheckBox = document.querySelector("#management");
const notdefinedCheckBox = document.querySelector("#notdefined");
*/

// Get Filters Map
function getProjectFilters() {
  filters = new Map();
  /*
  filters.set('archived', archivedCheckBox.checked);
  filters.set('open', openCheckBox.checked);
  filters.set('business', businessCheckBox.checked);
  filters.set('product development', productdevelopmentCheckBox.checked);
  filters.set('service development', servicedevelopmentCheckBox.checked);
  filters.set('research', researchCheckBox.checked);
  filters.set('management', managementCheckBox.checked);
  filters.set('not defined', notdefinedCheckBox.checked);
  filters.set('favorite', favoriteCheckBox.checked);
  filters.set('not favorite', notfavoriteCheckBox.checked);
  */
  filters.set('archived', true);
  filters.set('open', true);
  filters.set('business', true);
  filters.set('product development', true);
  filters.set('service development', true);
  filters.set('research', true);
  filters.set('management', true);
  filters.set('not defined', true);
  filters.set('favorite', true);
  filters.set('not favorite', true);
  return filters;
}

function getTaskFilters() {
  filters = new Map();
  /*
  filters.set('assigned', assignedCheckBox.checked);
  filters.set('unassigned', unassignedCheckBox.checked);
  filters.set('unfinished', unfinishedCheckBox.checked);
  filters.set('finished', finishedCheckBox.checked);
  filters.set('in progress', inprogressCheckBox.checked);
  filters.set('idle', idleCheckBox.checked);
  */
  filters.set('assigned', true);
  filters.set('unassigned', true);
  filters.set('unfinished', true);
  filters.set('finished', true);
  filters.set('in progress', true);
  filters.set('idle', true);
  return filters;
}

function getUserFilters() {
  filters = new Map();
  /*
  filters.set('blocked', blockedCheckBox.checked);
  filters.set('unblocked', unblockedCheckBox.checked);
  */
  filters.set('blocked', true);
  filters.set('unblocked', true);

  return filters;
}

// Methods
async function getAPIResult(type, search, filters) {

  let query = '';

  if (filters) {
    const filtersObject = {};
    filters.forEach((value, key) => {
      filtersObject[key] = value;
    });

    const filtersJson = JSON.stringify(filtersObject);

    console.log(filtersJson);

    if (type == 'User' || type == 'Project') {
      query = '/search' + type + '?search' + type + '=' + search + '&filters=' + filtersJson;
    }
    else {
      query = './search' + type + '?search' + type + '=' + search + '&filters=' + filtersJson;
    }
  }
  else {
    if (type == 'User' || type == 'Project') {
      query = '/search' + type + '?search' + type + '=' + search;
    }
    else {
      query = './search' + type + '?search' + type + '=' + search;
    }
  }

  const response = await fetch(query);
  return response.text();
}

async function search(input, type, filters) {
  document.querySelector('#resultSearch' + type).innerHTML = await getAPIResult(type, input, filters)
}

async function fetchSenderUsername(senderId) {
  const response = await fetch(`/api/user/${senderId}`); // Adjust the API endpoint
  const userData = await response.json();
  return userData.user.username || 'Unknown Sender';
}

function init() {

  handleSearch('', 'Member');
  handleSearch('', 'User');
  handleSearch('', 'Project');
  handleSearch('', 'Task');

  if (searchBarUser) {
    searchBarUser.addEventListener('input', async function () {
      handleSearch(this.value, 'User', getUserFilters());
    });
  }

  if (searchBarProject) {
    searchBarProject.addEventListener('input', async function () {
      handleSearch(this.value, 'Project', getProjectFilters());
    });
  }

  if (searchBarMember) {
    searchBarMember.addEventListener('input', async function () {
      filters = [];
      handleSearch(this.value, 'Member', filters);
    });
  }

  if (searchBarTask) {
    searchBarTask.addEventListener('input', async function () {
      handleSearch(this.value, 'Task', getTaskFilters());
    });
  }
  const createMessageForm = document.getElementById('createmessageform');
  if (createMessageForm) {
    createMessageForm.addEventListener('submit', function (event) {
      event.preventDefault();

      const formData = new FormData(event.target);

      // Create an XMLHttpRequest object
      const xhr = new XMLHttpRequest();

      // Set up the request
      xhr.open('POST', event.target.action, true);
      xhr.setRequestHeader('X-CSRF-TOKEN', formData.get('_token')); // Include CSRF token

      // Define a callback function to handle the response
      xhr.onload = function () {
        if (xhr.status >= 200 && xhr.status < 300) {
          // Success: append the new message to the messages container
          const data = JSON.parse(xhr.responseText);
          const messagesContainer = document.getElementById('messages');
          messagesContainer.insertAdjacentHTML('beforeend', data.html);

          // Clear the input field
          event.target.querySelector('input[name="message"]').value = '';
        } else {
          // Error: handle the error
          console.error('Error:', xhr.statusText);
        }
      };

      // Define a callback function to handle network errors
      xhr.onerror = function () {
        console.error('Network error');
      };

      // Send the request with the form data
      xhr.send(formData);
    });
  }
}

async function handleSearch(value, type, filters) {
  await search(value, type, filters);
}

// Check Box Event Listeners
/*
if (blockedCheckBox) {
  blockedCheckBox.addEventListener('change', async function (event) {
    handleSearch(searchBarUser.value, 'User', getUserFilters());
  });
}

if (unblockedCheckBox) {
  unblockedCheckBox.addEventListener('change', async function (event) {
    handleSearch(searchBarUser.value, 'User', getUserFilters());
  });
}

if (assignedCheckBox) {
  assignedCheckBox.addEventListener('change', async function (event) {
    handleSearch(searchBarTask.value, 'Task', getTaskFilters());
  });
}

if (unassignedCheckBox) {
  unassignedCheckBox.addEventListener('change', async function (event) {
    handleSearch(searchBarTask.value, 'Task', getTaskFilters());
  });
}

if (finishedCheckBox) {
  finishedCheckBox.addEventListener('change', async function (event) {
    handleSearch(searchBarTask.value, 'Task', getTaskFilters());
  });
}

if (unfinishedCheckBox) {
  unfinishedCheckBox.addEventListener('change', async function (event) {
    handleSearch(searchBarTask.value, 'Task', getTaskFilters());
  });
}

if (inprogressCheckBox) {
  inprogressCheckBox.addEventListener('change', async function (event) {
    handleSearch(searchBarTask.value, 'Task', getTaskFilters());
  });
}

if (idleCheckBox) {
  idleCheckBox.addEventListener('change', async function (event) {
    handleSearch(searchBarTask.value, 'Task', getTaskFilters());
  });
}

if (favoriteCheckBox) {
  favoriteCheckBox.addEventListener('change', async function (event) {
    handleSearch(searchBarProject.value, 'Project', getProjectFilters());
  });
}

if (notfavoriteCheckBox) {
  notfavoriteCheckBox.addEventListener('change', async function (event) {
    handleSearch(searchBarProject.value, 'Project', getProjectFilters());
  });
}

if (archivedCheckBox) {
  archivedCheckBox.addEventListener('change', async function (event) {
    handleSearch(searchBarProject.value, 'Project', getProjectFilters());
  });
}

if (openCheckBox) {
  openCheckBox.addEventListener('change', async function (event) {
    handleSearch(searchBarProject.value, 'Project', getProjectFilters());
  });
}

if (businessCheckBox) {
  businessCheckBox.addEventListener('change', async function (event) {
    handleSearch(searchBarProject.value, 'Project', getProjectFilters());
  });
}

if (productdevelopmentCheckBox) {
  productdevelopmentCheckBox.addEventListener('change', async function (event) {
    handleSearch(searchBarProject.value, 'Project', getProjectFilters());
  });
}

if (servicedevelopmentCheckBox) {
  servicedevelopmentCheckBox.addEventListener('change', async function (event) {
    handleSearch(searchBarProject.value, 'Project', getProjectFilters());
  });
}

if (researchCheckBox) {
  researchCheckBox.addEventListener('change', async function (event) {
    handleSearch(searchBarProject.value, 'Project', getProjectFilters());
  });
}

if (managementCheckBox) {
  managementCheckBox.addEventListener('change', async function (event) {
    handleSearch(searchBarProject.value, 'Project', getProjectFilters());
  });
}

if (notdefinedCheckBox) {
  notdefinedCheckBox.addEventListener('change', async function (event) {
    handleSearch(searchBarProject.value, 'Project', getProjectFilters());
  });
}
*/
init()