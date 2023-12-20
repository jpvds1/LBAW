# PA: Product and Presentation

The TeamUP is a project management website that is dedicated to simplify the way teams collaborate, plan and execute projects. Our intuitive design and powerfull features will make team management effortless as team members will be able to share information and communicate with ease while keeping track of their tasks, ensuring the workflow is as straightforward as possible. 

## A9: Product

The Teamup product is the culmination of implementing the objectives set forth in the preceding stages. Leveraging PostgreSQL as the database, the Laravel framework, and PHP for dynamic pages, as well as Ajax for seamless interactivity, the system is designed to seamlessly integrate these technologies to deliver a robust and efficient solution.

The objective of this project is the development of a project management product that facilitates the efficient creation and development of projects. Designed for easy accessibility, this product is user-friendly, ensuring that anyone can utilize its features with ease.

### 1. Installation

The final version of the product can be found in the group's Git Lab repository:
METER LINK PARA A TAG PA NO FIM

The Docker command to start the image using the production database is:
```
METER O COMANDO
```

### 2. Usage

The final project is available at https://lbaw23145.lbaw.fe.up.pt

#### 2.1. Administration Credentials

> Administration URL: URL  

| Username | Password |
| -------- | -------- |
| user1@example.com   | 1234 |

<p style="text-align: center"> Table X: TeamUP Administration Credentials  </p>

#### 2.2. User Credentials

| Username  | Password |
| --------- | -------- |
| user 1    | password |
| user 1    | password |

<p style="text-align: center"> Table X: TeamUP User Credentials </p>


### 3. Application Help
about us concat us FAQ features

All features related to help can be found on the top header. There is the dropdown with the static pages "About us", "FAQ", "Contact us" and "Features" 

You can açsp access these pages using their url path, for example, "/about"

METER IMAGEM

<p style="text-align: center"> Figure X: TeamUP Static Pages </p>

On the "About us" page, there is a small description of the product, along with our objectives and motivations.

METER IMAGEM

<p style="text-align: center"> Figure X: TeamUP About Us Static Page </p>

On the "FAQ" page there are some common questions and answers.

METER IMAGEM

<p style="text-align: center"> Figure X: TeamUP FAQ Static Page </p>

On the "Contact us" page there is some information on how to contact the group

METER IMAGEM

<p style="text-align: center"> Figure X: TeamUP Contact Us Static Page </p>

On the "Features" page there is list of the implemented features.

METER IMAGEM

<p style="text-align: center"> Figure X: TeamUP Features Static Page </p>

MAYBE ERROR/SUCCESS MESSAGES???

### 4. Input Validation

> For back-end input validation we took advantage of the Illuminate\Http\Request package to use the validate method to employ different types of form validation. We also took advantage of the Illuminate\Support\Facades\Validator to validate Urls, in case the user tries to input an invalid url, for example: ```user/trytobreak```

![](/Images/Backendformvalidation.png)
<p style="text-align: center"> Figure 1: Back-end Form Validation </p>


![](/Images/backendurlvalidation.png)
<p style="text-align: center"> Figure 1: Back-end Url Validation </p>

> For front-end we used the ```required``` keywork on certain inputs so that the user could not so a certain action without filling some inputs, for example, a user cannot create an account if the boxes for username, email, password and confirm password are empty.

![](/Images/frontendvalidation.png)
<p style="text-align: center"> Figure 1: Front-end Validation </p>

### 5. Check Accessibility and Usability

> Provide the results of accessibility and usability tests using the following checklists. Include the results as PDF files in the group's repository. Add individual links to those files here.
>
> Accessibility: https://ux.sapo.pt/checklists/acessibilidade/  
> Usability: https://ux.sapo.pt/checklists/usabilidade/  

### 6. HTML & CSS Validation

> Provide the results of the validation of the HTML and CSS code using the following tools. Include the results as PDF files in the group's repository. Add individual links to those files here.
>   
> HTML: https://validator.w3.org/nu/  
> CSS: https://jigsaw.w3.org/css-validator/  

### 7. Revisions to the Project

> There were many revisions made:

#### Database schema: 
* There are 4 new attributes in the users table: 'deleted', 'idGoogle', 'idGithub' and 'remember_token';
* New table for blocked users: 'Blocks';
* New table for user appeals: 'Appeals';
* 4 new notification types: 'direct_message', 'coordinator change demoted', 'coordinator change promoted' e 'invite';

#### Triggers
O jpvds deu delete a alguns por isso ya dizer quais e que ele deu delete.

#### Routes
* **/deleteprofile**, to delete a user account;
* **/mainfeatures**, to display the main features page;
* **/aboutus**, to display the about us page;
* **/contactus**, to display the contact us page;
* **/faq**, to display the FAQs page;
* **/user/{id}/report**, to report a certain user;
* **/project/{id}/report**, to report a certain project;
* **/reports/{id}/delete**, to delete a certain report;
* **/admin/reports**, admin route that displays all reports.
* **/user/{id}/block**, to block a certain user.
* **/user/{id}/unblock**, to unblock a certain user;
* **/appealblock**, page to appeal a user block;
* **/admin/appeals**, admin route that displays all appeals;
* **/deleteappeal**, to delete an appeal;
* **/admin/appeals**, admin route that displays all appeals;
* **/project/favorite**, to favourite a project;
* **/project/unfavorite**, to unfavourite a project;
* **/user/{iduser}/notifications**, to show a user's notifications.
* **/notification/delete/{idnotification}**, to delete a certain notification.
* **/project/{idproject}/members/{iduser}/invite**, to invite a certain user to a project.
* **/project/{idproject}/members/{iduser}/add**, to accept a project invitation.
* **/project/{id}/delete**, to delete a project.
* **/project/{idproject}/task/{idtask}/comment**, create a comment on a task;
* **/project/{idproject}/members/leave**, to leave a project or remove a member from a project;
* **/project/{id}/members**, to display a projects team;
* **/project/{idproject}/members/leave**, to leave a project or remove a member from a project;
* **/project/{idproject}/members/{iduser}/promote**, to promote a user form member to coordinator;
* **/project/{idproject}/members/{iduser}/demote**, to demote a coordinator;
* **/project/{id}/edit**, to display and edit project details;
* **/project/{idproject}/task/{idtask}/assignt**, to assign a user to a task;
* **/project/{idproject}/task/{idtask}/unassign/{iduser}**, to remove a user from a task;
* **/project/{id}/archive**, to archive a project;
* **auth/oauthregister**, to register with an external API;
* **auth/google**, to authenticate with google;
* **auth/github**, to authenticate with github;
* **/user/{id}/followers**, to display user followers;
* **/user/{id}/following**, to display who is following a user;
* **/user/{id}/follow**, to follow a user;
* **/user/{id}/unfollow**, to unfollow a user;
* **/user/{id}/followers**, to display user followers;
* **/user/{id}/followers**, to display user followers;
* **/user/{id}/followers**, to display user followers;
* **/user/{id}/followers**, to display user followers;
* **/messages**, for all private messages;
* **/messages/{id}**, for specific private messages with a user;
* **/messages/{id}/createmessage**, to create a message in a conversation with another user;
* **/messages/{id}/deletemessage**, to delete a message;
* **/project/{id}/forum**, to display a project's forum and create a post;
* **/project/{idproject}/forum/{idpost}/delete**, to delete a post on a project forum.
* **/messages/{id}**, for specific private messages with a user;
* **/messages/{id}**, for specific private messages with a user;
* **/messages/{id}**, for specific private messages with a user;









### 8. Web Resources Specification

> Updated OpenAPI specification in YAML format to describe the final product's web resources.


This sections identifys the web resources that were implemented in the prototype.

#### Module M01: Authentication

| Web Resource Reference | URL                            |
| ---------------------- | ------------------------------ |
| R101: Login Form | GET [/login](http://lbaw23145.lbaw.fe.up.pt/login) |
| R102: Login Action | POST /login |
| R103: Logout Action | GET [/logout](http://lbaw23145.lbaw.fe.up.pt/logout) |
| R104: Register Form | GET [/register](http://lbaw23145.lbaw.fe.up.pt/register) |
| R105: Register Action | POST /register |
| R106: Forgot Passowrd Form | GET [/forgotpassword](METER LINK INTEIRO)|
| R107 Send Email Action | Post /send|
| R108 Reset Password Form | Get [/resetpassword](METER LINK INTEIRO)|
| R109 New password Action | Post /newpassword |

<p style="text-align: center"> Table X: TeamUP Authenticatoin implementation </p>
...

#### Module M02: User

| Web Resource Reference | URL                            |
| ---------------------- | ------------------------------ |
| R201: View User Home Page | GET [/home](http://lbaw23145.lbaw.fe.up.pt/home) |
| R202: View User Profile   | GET [/user/{id}](http://lbaw23145.lbaw.fe.up.pt/user/{id}) |
| R203: Edit User Profile Form | GET [/editprofile](http://lbaw23145.lbaw.fe.up.pt/) |
| R204: Edit User Profile Action | POST /editprofile |
| R205: Delete User Profile Action | POST /deleteprofile |
| R206: Appeal To Block Form | GET [/appealblock](METER LINK INTEIRO) |
| R207: Appeal To Block Action | POST /appealblock |
| R208: View Followers | GET [/user/{iduser}/followers](METER LINK INTEIRO) |
| R209: View Following | GET [/user/{iduser}/following](METER LINK INTEIRO) |
| R210: Follow User Action | POST /user/{iduser}/follow |
| R211: Unfollow User Action | POST /user/{iduser}/unfollow | post ou delete ?????
| R212: Report User Action | POST /user/{iduser}/report | 
| R213: Report Project Action | POST /project/{idproject}/report |
| R214: Upload Image Action | POST


...

#### Module M03: Project

| Web Resource Reference | URL                            |
| ---------------------- | ------------------------------ |
| R301: Create Project Form | GET [/createproject](http://lbaw23145.lbaw.fe.up.pt/createproject) |
| R302: Create Project Action | POST /createproject |
| R303: View Project Details | GET [/project/{idproject}](http://lbaw23145.lbaw.fe.up.pt/project/{id}) |
| R304: Promote Member Action | POST /project/{idproject}/members/{iduser}/promote |
| R305: Demote Member Action | POST /project/{idproject}/members/{iduser}/demote |
| R306: Remove Member Action | POST /project/{idproject}/members/{iduser}/remove |
| R307: Add Member Action | POST /project/{idproject}/members/{iduser}/add |
| R308: Add Project to Favorite Action | POST /project/favorite|
| R309: Remove Project from Favorite Action | POST /project/unfavorite|
| R310: Delete Project Action Post/delete??? | POST /project/{idproject}/delete|
| R311: Archive Project Action | POST project/{idproject}/archive| 
| R312: Edit Project Form | GET [/project/{idproject}/edit](METER LINK INTEIRO)|
| R313: Edit Project Action | POST /project/{idproject}/edit |
| R314: View Project Logbook| GET [/project/{id}/logbook](METER LINK INTEIRO)|
| R315: View Project Forum | GET [/project/{idproject}/forum](METER LINK INTEIRO)|
| R316: View Project Checklist | GET [/project/{idproject}/checklist](METER LINK INTEIRO) |
| R317: View Project Members | GET [/project/{idproject}/members](METER LINK INTEIRO) |
| R318: Leave Project Action | POST /project/{idproject}/members/leave | 





...

#### Module M04: Task

| Web Resource Reference | URL                            |
| ---------------------- | ------------------------------ |
| R401: View All Project Tasks | GET [/project/{id}/tasks](http://lbaw23145.lbaw.fe.up.pt/project/{id}/tasks) |
| R402: View Task Details | GET [/project/{idproject}/task/{idtask}](http://lbaw23145.lbaw.fe.up.pt/project/{id}/task/{idtask}) |
| R403: Create Task Form | GET [/project/{id}/createtask](http://lbaw23145.lbaw.fe.up.pt/project/{id}/createtask) |
| R404: Create Task Action | POST /project/{id}/createtask |
| R405: Edit Task Form | GET [/project/{idproject}/task/{idtask}/edit](http://lbaw23145.lbaw.fe.up.pt/project/{idproject}/task/{idtask}/edit) |
| R406: Edit Task Action | POST /project/{idproject}/task/{idtask}/edit |
| R407: Assign Task Action | POST /project/{idproject}/task/{idtask}/assign |
| R408: Unassign Task Action | POST /project/{idproject}/task/{idtask}/assign |
| R409: Complete Task on Checklist Action | POST /task/complete |
| R410: Uncomplete Task on Checklist | POST /task/uncomplete | 

...

#### Module M05: Comment

| Web Resource Reference | URL                            |
| ---------------------- | ------------------------------ |
| R501: Comment On Task Action | POST /project/{idproject}/task/{idtask}/comment |

...

#### Module M06: Post
??? deixo aqui ou meto nos projects 

| Web Resource Reference | URL                            |
| ---------------------- | ------------------------------ |
| R601: Create Post Action | POST /project/{idproject}/forum |
| R602: Delete Post Action | POST /project/{idproject}/forum/{idpost}/delete | post ou delete???

...



#### Module M07: Search

| Web Resource Reference | URL                            |
| ---------------------- | ------------------------------ |
| R701: Search Users | GET [/searchUser](http://lbaw23145.lbaw.fe.up.pt/searchUser) |
| R702: Search Projects | GET [/searchProject](http://lbaw23145.lbaw.fe.up.pt/searchProject) |
| R703: Search Task | GET [/project/{idproject}/searchTask](http://lbaw23145.lbaw.fe.up.pt/project/{idproject}/searchTask) |
| R704: Admin Search User | GET [/searchUser](METER LINK INTEIRO)|
| R705: Admin Search Project | GET [/searchProject](METER LINK INTEIRO) |
| R706: Search Project Member | GET [/project/{idproject}/searchMember](METER LINK INTEIRO)|


...
#### Module M08: Administration

| Web Resource Reference | URL                            |
| ---------------------- | ------------------------------ |
| R801: View admin page | GET [/home](http://lbaw23145.lbaw.fe.up.pt/home)  |
| R802: Block User Action | POST /user/{id}/block |
| R803: Unblock User Action | POST /user/{id}/unblock  |
| R804: View All Users| GET [/admin/users](METER LINK INTEIRO) |
| R804: View All Projects| GET [/admin/projects](METER LINK INTEIRO) |
| R804: View Reports | GET [/admin/reports](METER LINK INTEIRO) |
| R804: View Appeals | GET [/admin/appeals](METER LINK INTEIRO) |
| R805: Delete an Appeal Action | POST /deleteappeal | post ou delete ???
| R806: Delete a Report Acton | POST /reports/{idreport}/delete |


...

### Module M09: API

| Web Resource Reference | URL                            |
| ---------------------- | ------------------------------ |
| R901: Login With Google Form | GET [auth/google/call-back](METER LINK INTEIRO) |
| R902 Login With Google Action | POST auth/google/oauthregister |
| 903: idk q e isto | GET [auth/google](METER LINK INTEIRO)

...


### 9. Implementation Details

#### 9.1. Libraries Used

- Laravel  for the server side management
- Bootstrap 
- Pusher
- Integration
- Socialite

METER REFERENCIAS E DESCRIÇOES

> Include reference to all the libraries and frameworks used in the product.  
> Include library name and reference, description of the use, and link to the example where it's used in the product.  

#### 9.2 User Stories

> This subsection should include all high and medium priority user stories, sorted by order of implementation. Implementation should be sequential according to the order identified below. 
>
> If there are new user stories, also include them in this table. 
> The owner of the user story should have the name in **bold**.
> This table should be updated when a user story is completed and another one started. 

| US Identifier | Name | Module | Priority | Team Members | State |
| ------------- | ---- | ------ | -------- | ------------ | ----- |
| US01  | Authentication |  | High | |  100%  |
| US02  | Registration |  | High | |   100%  | 
| US03  | Delete Account |  | Medium | |  100%  |  TANTO USER CM ADMIN PODEM Q MODULE POR ????
| US04  | Recover Password |  | Medium |  100%  |
| US04  | Register with Google Api |  | Low |100% |
| US04  | Login with Google Api |  | Low | 100% |
| US04  | About us Page |  | Medium | 100% |
| US04  | Features |  | Medium | 100% |
| US04  | FAQ |  | Low | 100% |
| US04  | Contact us |  | Low | 100% |
| US04  | Create Project |  | High | 100% |
| US04  | View Project |  | High | 100% |
| US04  | Logout |  | High | 100% |
| US04  | View Profile Page |  | High | 100% |
| US04  | Edit Profile Page |  | High | 100% |
| US04  | Mark Project as Favorite |  | Medium | 100% |
| US04  | Delete Project |  | Low | 100% |
| US04  | Report User |  | Medium | 100% |
| US04  | Report Project |  | Medium | 100% |
| US04  | Profile Picture |  | Medium | 100% |
| US04  | Home Page |  | High | 100% |
| US04  | Appeal Unblock |  | Medium | 100% |
| US04  | View Other's Profile Page |  | Low | 100% |
| US04  | Follow User |  | Low | 100% |
| US04  | Unfollow User |  | Low | 100% |
| US04  | View Followers Page |  | Low | 100% |
| US04  | View Following Page |  | Low | 100% |
| US04  | View other user followers Page |  | Low | 100% |
| US04  | View other user following Page |  | Low | 100% |
| US04  | Project Categories |  | Low | 100% |
| US04  | Admin Browse Projects |  | High | 100% |
| US04  | Admin View All Projects Details |  | High | 100% |
| US04  | Admin View All Users |  | High | 100% |
| US04  | Admin Ban Users |  | Medium | 100% |
| US04  | Admin Delete Users |  | Medium | 100% |
| US04  | Admin Delete Projects |  | Low | 100% |
| US04  | Admin Unban Users |  | Medium | 100% |
| US04  | View All reports |  | Medium | 100% |
| US04  | View All Appeals |  | Low | 100% |
| US04  | Appeal to Ban |  | Low | 100% |
| US04  | Create Task |  | High | 100% |
| US04  | Manage Task |  | High | 100% |
| US04  | View Task Details |  | High | 100% |
| US04  | Complete an Assigned Task |  | High | 100% |
| US04  | Assign Users to TAsks |  | Medium | 100% |
| US04  | Comment on Tasks |  | Medium | 100% |
| US04  | Leave Project |  | Medium | 100% |
| US04  | View Project Team |  | Medium | 100% |
| US04  | View Team Member Profile |  | Medium | 100% |
| US04  | Browse Project Forum |  | Low | 100% |
| US04  | Make a Post in the Forum |  | Low | 100% |
| US04  | Delete Post |  | Low | 100% |
| US04  | Checklist |  | Low | 100% |
| US04  | Delete Task |  | Low | 100% |
| US04  | Dates on Posts |  | Low | 100% |
| US04  | Dates on Comments |  | Low | 100% |
| US04  | Add User to Project |  | High | 100% |
| US04  | Assign new Coordinator |  | Medium | 100% |
| US04  | Demote Coordinator |  | Low | 100% |
| US04  | Edit Project Details |  | Medium | 100% |
| US04  | Remove Project Member |  | Medium | 100% |
| US04  | Archive Project |  | Medium | 100% |
| US04  | Step Down |  | Low | 100% |
| US04  | Logbook |  | Low | 100% |















---


## A10: Presentation
 
> This artifact corresponds to the presentation of the product.

### 1. Product presentation

> Brief presentation of the product and its main features (2 paragraphs max).  
>
> URL to the product: http://lbawYYgg.lbaw.fe.up.pt  
>
> Slides used during the presentation should be added, as a PDF file, to the group's repository and linked to here.


### 2. Video presentation

> Screenshot of the video plus the link to the lbawYYgg.mp4 file.

> - Upload the lbawYYgg.mp4 file to Moodle.
> - The video must not exceed 2 minutes.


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