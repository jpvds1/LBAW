// Search
async function getAPIResult(type, search) {
  query = '';
  if (type == 'User' || type == 'Project') {
    query = '/search' + type + '?search' + type + '=' + search;
  }
  else {
    query = './search' + type + '?search' + type + '=' + search;
  }
  const response = await fetch(query);
  return response.text();
}

async function search(input, type) {
  document.querySelector('#resultSearch' + type).innerHTML = await getAPIResult(type, input)
}

async function fetchSenderUsername(senderId) {
  const response = await fetch(`/api/user/${senderId}`); // Adjust the API endpoint
  const userData = await response.json();
  return userData.user.username || 'Unknown Sender';
}

function init() {
  const searchBarMember = document.querySelector("#searchMember");
  const searchBarUser = document.querySelector("#searchUser");
  const searchBarProject = document.querySelector("#searchProject");
  const searchBarTask = document.querySelector("#searchTask");

  handleSearch('', 'Member');
  handleSearch('', 'User');
  handleSearch('', 'Project');
  handleSearch('', 'Task');

  if (searchBarUser) {
    searchBarUser.addEventListener('input', async function () {
      handleSearch(this.value, 'User');
    });
  }

  if (searchBarProject) {
    searchBarProject.addEventListener('input', async function () {
      handleSearch(this.value, 'Project');
    });
  }

  if (searchBarMember) {
    searchBarMember.addEventListener('input', async function () {
      handleSearch(this.value, 'Member');
    });
  }

  if (searchBarTask) {
    searchBarTask.addEventListener('input', async function () {
      console.log(this.value);
      handleSearch(this.value, 'Task');
    });
  }

  document.getElementById('createmessageform').addEventListener('submit', function (event) {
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

async function handleSearch(value, type) {
  await search(value, type);
}


init()