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
    document.getElementById('createmessageform').addEventListener('submit', function (event) {
      event.preventDefault();

      const formData = new FormData(event.target);

      // Create an XMLHttpRequest object
      const xhr = new XMLHttpRequest();

      // Set up the request
      xhr.open('POST', event.target.action, true);
      xhr.setRequestHeader('X-CSRF-TOKEN', formData.get('_token')); // Include CSRF token

      // Define a callback function to handle the response
      xhr.onload = async function () {
          if (xhr.status >= 200 && xhr.status < 300) {
              // Success: handle the response data
              try {
                  const data = JSON.parse(xhr.responseText);

                  // Check if the 'message' property is present in the response
                  if (data && data.message && data.message.content) {
                      const newMessage = data.message;

                      // Fetch the sender's username
                      const senderUsername = await fetchSenderUsername(newMessage.sender);

                      // Create HTML elements for the new message
                      const messagesContainer = document.getElementById('messages');
                      const newMessageElement = document.createElement('div');
                      newMessageElement.classList.add('message');

                      // Build the HTML content for the new message
                      newMessageElement.innerHTML = `
                          <p>${senderUsername}</p>
                          <p>${newMessage.content}</p>
                          <p>${newMessage.date}</p>
                          <p>${newMessage.read ? 'Read' : 'Unread'}</p>
                      `;

                      // Add the new message element to the messages container
                      messagesContainer.appendChild(newMessageElement);

                      // Clear the input field
                      event.target.querySelector('input[name="message"]').value = '';
                  } else {
                      console.error('Unexpected response format:', data);
                  }
              } catch (error) {
                  console.error('Error parsing JSON response:', error);
              }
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
}

async function handleSearch(value, type) {
  await search(value, type);
}


init()