# EAP: Architecture Specification and Prototype

The TeamUP is a project management website that is dedicated to simplify the way teams collaborate, plan and execute projects. Our intuitive design and powerfull features will make team management effortless as team members will be able to share information and communicate with ease while keeping track of their tasks, ensuring the workflow is as straightforward as possible. 

## A7: Web Resources Specification

This OpenAPI (YAML) document outlines the architecture of the TeamUp web application, featuring an overview of modules, resource catalogs, and JSON response formats. It specifies web resources, their properties, and access permissions for the vertical prototype, serving as a comprehensive guide for development.

### 1. Overview

 This section provides an overview of the complete web application, identifying and briefly describing modules.

|Module Name|Description|
|-----------|-----------|
|M01: Authentication| Web resources related to the users authentication and registration, including login, logout, and registration.|
|M02: User| Web resources related to viewing the user information, manipulating their own notifications, reporting an user, the projects page and editing the user information.|
|M03: Project| Web resources related to creating a project, adding and removing members, viewing the project information and page, editing the project information, deleting the project, report project and archive the project.|
|M04: Task| Web resources related to creating a task, viewing the task information, managing the task, deleting the task and commenting on the task.|
|M05: Comment| Web resources related to creating a comment, viewing the comment information and deleting the comment.|
|M06: Post| Web resources related to creating a post, viewing the post information and deleting the post.|
|M07: Search| Web resources related to searching for a project, task and user.|
|M08: Adminnistration| Web resources related to the administration of the website, including the user management, project management and report management.|

<p style="text-align: center"> Table X: TeamUp Overview </p>

### 2. Permissions

Permissions used in the TeamUp web application.

|Identification| Permission|Description|
|--------------|-----------|-----------|
|VST| Visitor| Permissions of an unauthenticated user.|
|USR| User| Permissions of an authenticated user.|
|MBR| Member| Permissions of a member of a project.|
|OWN| Owner| Permissions of the owner of a profile, task or post.|
|CRD| Coordinator| Permissions of the coordinator of a project.|
|ADM| Administrator| Permissions of an administrator of the website.|

<p style="text-align: center"> Table X: TeamUp Permissions </p>


### 3. OpenAPI Specification

This section provides the OpenAPI specification of the TeamUp web application, including the web resources, their properties, and access permissions.


```yaml
openapi: 3.0.0

...
```

---


## A8: Vertical prototype

> Brief presentation of the artifact goals.

### 1. Implemented Features

#### 1.1. Implemented User Stories

> Identify the user stories that were implemented in the prototype.  

| User Story reference | Name                   | Priority                   | Description                   |
| -------------------- | ---------------------- | -------------------------- | ----------------------------- |
| US01                 | Name of the user story | Priority of the user story | Description of the user story |

...

#### 1.2. Implemented Web Resources

> Identify the web resources that were implemented in the prototype.  

> Module M01: Module Name  

| Web Resource Reference | URL                            |
| ---------------------- | ------------------------------ |
| R01: Web resource name | URL to access the web resource |

...

> Module M02: Module Name  

...

### 2. Prototype

> URL of the prototype plus user credentials necessary to test all features.  
> Link to the prototype source code in the group's git repository.  


---


## Revision history

Changes made to the first submission:
1. Item 1
1. ..

***
GROUPYYgg, DD/MM/20YY
 
* Group member 1 name, email (Editor)
* Group member 2 name, email
* ...