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
}

async function handleSearch(value, type) {
  await search(value, type);
}


init()