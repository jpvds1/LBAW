# PA: Product and Presentation

The TeamUP is a project management website that is dedicated to simplify the way teams collaborate, plan and execute projects. Our intuitive design and powerfull features will make team management effortless as team members will be able to share information and communicate with ease while keeping track of their tasks, ensuring the workflow is as straightforward as possible. 

## A9: Product

The Teamup product is the culmination of implementing the objectives set forth in the preceding stages. Leveraging PostgreSQL as the database, the Laravel framework, and PHP for dynamic pages, as well as Ajax for seamless interactivity, the system is designed to seamlessly integrate these technologies to deliver a robust and efficient solution.

The objective of this project is the development of a project management product that facilitates the efficient creation and development of projects. Designed for easy accessibility, this product is user-friendly, ensuring that anyone can utilize its features with ease.

### 1. Installation

The final version of the product can be found in the group's Git Lab repository [here](https://git.fe.up.pt/lbaw/lbaw2324/lbaw23145/-/tags).

The Docker command to start the image using the production database is:
```
docker run -it -p 8000:80 --name=lbaw23145 -e DB_DATABASE="lbaw23145" -e DB_SCHEMA="lbaw23145" -e DB_USERNAME="lbaw23145" -e DB_PASSWORD="PkNgQvgl" git.fe.up.pt:5050/lbaw/lbaw23145/lbaw23145
```

### 2. Usage

The final project is available at https://lbaw23145.lbaw.fe.up.pt (however you need to be connected to FEUP VPN)

mailtrap credentials:
email: cobena3802@arensus.com
pass: lbaw23145

#### 2.1. Administration Credentials

| Username | Password |
| -------- | -------- |
| user1@example.com   | 1234 |

<p style="text-align: center"> Table 1: TeamUP Administration Credentials  </p>

#### 2.2. User Credentials

| Username  | Password |
| --------- | -------- |
|EmilyJohnson23@gmail.com | MCS2fYrwcmkI43a |
|AlexSmith42@gmail.com | dgL0tuNDTtNti7T |


<p style="text-align: center">Table 2: TeamUP User Credentials </p>


### 3. Application Help

The Help-related features were integrated alongside the primary functionalities from the outset. They are accessible on static pages such as "About Us", "Features", "Contact Us", and "FAQ" (Frequently Asked Questions).

You can navigate to these pages via their URL paths, such as "/aboutus", "/mainfeatures", "/contactus", and "/faq" or by utilizing the dedicated "HELP" button strategically positioned within the topbar.

![help](https://cdn.discordapp.com/attachments/1187456503754530937/1187458279165677598/help.png?ex=6596f5b3&is=658480b3&hm=3310c684a0983684ff014e55f603c5f896bfa883fdc97d7bb2ffce8b9534eb2a&)

<p style="text-align: center"> Figure 1: TeamUP Static Pages </p>

On the "About us" page, there is a small description of the product, along with our objectives and motivations.

![aboutus](https://cdn.discordapp.com/attachments/1187456503754530937/1187456535614476418/aboutus.png?ex=6596f413&is=65847f13&hm=6634b3ebe8f5a6bf43ea12189b54528f095f43fc95fecf880a40fce292f0813b&)

<p style="text-align: center"> Figure 2: TeamUP About Us Static Page </p>

On the "FAQ" page there are some common asked questions and answers.

![faq](https://cdn.discordapp.com/attachments/1187456503754530937/1187456534645592064/faq.png?ex=6596f413&is=65847f13&hm=d6d570dd1ba403edbbd8029b5a3c2baef8372849146d61dcfb535f804966649f&)

<p style="text-align: center"> Figure 3: TeamUP FAQ Static Page </p>

On the "Contact us" page there is some information on how to contact each of the members of the group

![contactus](https://cdn.discordapp.com/attachments/1187456503754530937/1187458278691704964/contactus.png?ex=6596f5b3&is=658480b3&hm=e5b7e8b99e84e8cd3edf83b3555a3a73670c36b157030d201de72ec83d35b385&)

<p style="text-align: center"> Figure 4: TeamUP Contact Us Static Page </p>

On the "Features" page there is list of the implemented features of the website.

![features](https://cdn.discordapp.com/attachments/1187456503754530937/1187456535186649108/features.png?ex=6596f413&is=65847f13&hm=ba7a5b3a254eb5832af622ab91dc3091d421bb8f763bd8de43e836620b3e5031&)

<p style="text-align: center"> Figure 5: TeamUP Features Static Page </p>

### 4. Input Validation

For back-end input validation we took advantage of the Illuminate\Http\Request package to use the validate method to employ different types of form validation. We also took advantage of the Illuminate\Support\Facades\Validator to validate Urls, in case the user tries to input an invalid url, for example: ```user/trytobreak```

![](/Images/Backendformvalidation.png)
<p style="text-align: center"> Figure 6: Back-end Form Validation </p>


![](/Images/backendurlvalidation.png)
<p style="text-align: center"> Figure 7: Back-end Url Validation </p>

For front-end we used the ```required``` keywork on certain inputs so that the user could not so a certain action without filling some inputs, for example, a user cannot create an account if the boxes for username, email, password and confirm password are empty.

![](/Images/frontendvalidation.png)
<p style="text-align: center"> Figure 8: Front-end Validation </p>

### 5. Check Accessibility and Usability

Here is the [Accessibility Validation](): 13/18
And the [Usability Validation](): 17/28

### 6. HTML & CSS Validation

Here is the [HTML Validation]() and the [CSS Validation]()

### 7. Revisions to the Project

There were some changes to the project:

#### Database schema: 
* There are 4 new attributes in the users table: 'deleted', 'idGoogle', 'idGithub' and 'remember_token';
* New table for blocked users: 'Blocks';
* New table for user appeals: 'Appeals';
* 4 new notification types: 'direct_message', 'coordinator change demoted', 'coordinator change promoted' e 'invite';

#### Triggers
* Removed 6 triggers: check_coordinator(),task_assignement_authorization(), promote_to_coordinator_authorization(), coordinator_can_delete_project(), author_or_coordinator_can_delete_task(), delete_comments_on_task_delete(), post_fts();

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


### 8. Web Resources Specification

This sections identifies the web resources that were implemented in the prototype.

#### Module M01: Authentication

| Web Resource Reference | URL                            |
| ---------------------- | ------------------------------ |
| R101: Login Form | GET [/login](http://lbaw23145.lbaw.fe.up.pt/login) |
| R102: Login Action | POST /login |
| R103: Logout Action | GET [/logout](http://lbaw23145.lbaw.fe.up.pt/logout) |
| R104: Register Form | GET [/register](http://lbaw23145.lbaw.fe.up.pt/register) |
| R105: Register Action | POST /register |
| R106: Forgot Passowrd Form | GET [/forgotpassword](http://lbaw23145.lbaw.fe.up.pt/forgotpassword)|
| R107 Send Email Action | Post /send|
| R108 Reset Password Form | Get [/resetpassword]http://lbaw23145.lbaw.fe.up.pt/resetpassword)|
| R109 New password Action | Post /newpassword |

...

#### Module M02: User

| Web Resource Reference | URL                            |
| ---------------------- | ------------------------------ |
| R201: View User Home Page | GET [/home](http://lbaw23145.lbaw.fe.up.pt/home) |
| R202: View User Profile   | GET [/user/{id}](http://lbaw23145.lbaw.fe.up.pt/user/{id}) |
| R203: Edit User Profile Form | GET [/editprofile](http://lbaw23145.lbaw.fe.up.pt/) |
| R204: Edit User Profile Action | POST /editprofile |
| R205: Delete User Profile Action | POST /deleteprofile |
| R206: Appeal To Block Form | GET [/appealblock](http://lbaw23145.lbaw.fe.up.pt/appealblock) |
| R207: Appeal To Block Action | POST /appealblock |
| R208: View Followers and Following | GET [/user/{id}/followers](http://lbaw23145.lbaw.fe.up.pt/user/{id}/followers) |
| R210: Follow User Action | POST /user/{id}/follow |
| R211: Unfollow User Action | POST /user/{id}/unfollow |
| R212: Report User Action | POST /user/{id}/report | 
| R213: Report Project Action | POST /project/{idproject}/report |
| R214: Upload Image Action | POST /file/upload|
| R215: Get Notificactions | GET [/user/{id}/notifications](http://lbaw23145.lbaw.fe.up.pt/user/{id}/notifications) |
| R216: Delete Notification | POST /notification/delete/{idnotification} |
| R217: View Direct Messages | GET [/messages](http://lbaw23145.lbaw.fe.up.pt/messages) |
| R218: View Direct Messages with User | GET [/messages/{id}](http://lbaw23145.lbaw.fe.up.pt/messages/{id}) |
| R219: Create Direct Message Action | POST /messages/{id}/createmessage |
| R220: Delete Direct Message Action | POST /messages/{id}/deletemessage |
| R221: View About Us Page | GET [/aboutus](http://lbaw23145.lbaw.fe.up.pt/aboutus) |
| R222: View Main Features Page | GET [/mainfeatures](http://lbaw23145.lbaw.fe.up.pt/mainfeatures) |
| R223: View Contact Us Page | GET [/contactus](http://lbaw23145.lbaw.fe.up.pt/contactus) |
| R224: View FAQ Page | GET [/faq](http://lbaw23145.lbaw.fe.up.pt/faq) |


...

#### Module M03: Project

| Web Resource Reference | URL                            |
| ---------------------- | ------------------------------ |
| R301: Create Project Form | GET [/createproject](http://lbaw23145.lbaw.fe.up.pt/createproject) |
| R302: Create Project Action | POST /createproject |
| R303: View Project Details | GET [/project/{id}](http://lbaw23145.lbaw.fe.up.pt/project/{id}) |
| R304: Promote Member Action | POST /project/{idproject}/members/{iduser}/promote |
| R305: Demote Member Action | POST /project/{idproject}/members/{iduser}/demote |
| R306: Remove Member Action | POST /project/{idproject}/members/{iduser}/remove |
| R307: Add Member Action | POST /project/{idproject}/members/{iduser}/add |
| R308: Add Project to Favorite Action | POST /project/favorite|
| R309: Remove Project from Favorite Action | POST /project/unfavorite|
| R310: Delete Project Action | POST /project/{id}/delete|
| R311: Archive Project Action | POST project/{id}/archive| 
| R312: Edit Project Form | GET [/project/{id}/edit](http://lbaw23145.lbaw.fe.up.pt/project/{id}/edit)|
| R313: Edit Project Action | POST /project/{id}/edit |
| R314: View Project Logbook| GET [/project/{id}/logbook](http://lbaw23145.lbaw.fe.up.pt/project/{id}/logbook)|
| R315: View Project Forum | GET [/project/{id}/forum](http://lbaw23145.lbaw.fe.up.pt/project/{id}/forum)|
| R316: View Project Checklist | GET [/project/{id}/checklist](http://lbaw23145.lbaw.fe.up.pt/project/{id}/checklist) |
| R317: View Project Members | GET [/project/{id}/members](http://lbaw23145.lbaw.fe.up.pt/project/{id}/members) |
| R318: Leave Project Action | POST /project/{id}/members/leave | 
| R319: View Details After Invite | GET [/project/{idproject}/view](http://lbaw23145.lbaw.fe.up.pt/project/{idproject}/view) |
| R320: Invite User to Project Action | POST /project/{idproject}/members/{iduser}/invite |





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
| R408: Unassign Task Action | POST /project/{idproject}/task/{idtask}/unassign/{iduser} |
| R409: Complete Task Action | POST /task/complete |
| R410: Uncomplete Task Action | POST /task/uncomplete | 

...

#### Module M05: Comment

| Web Resource Reference | URL                            |
| ---------------------- | ------------------------------ |
| R501: Comment On Task Action | POST /project/{idproject}/task/{idtask}/comment |

...

#### Module M06: Post

| Web Resource Reference | URL                            |
| ---------------------- | ------------------------------ |
| R601: Create Post Action | POST /project/{idproject}/forum |
| R602: Delete Post Action | POST /project/{idproject}/forum/{idpost}/delete |

...



#### Module M07: Search

| Web Resource Reference | URL                            |
| ---------------------- | ------------------------------ |
| R701: Search Users | GET [/searchUser](http://lbaw23145.lbaw.fe.up.pt/searchUser) |
| R702: Search Projects | GET [/searchProject](http://lbaw23145.lbaw.fe.up.pt/searchProject) |
| R703: Search Task | GET [/project/{idproject}/searchTask](http://lbaw23145.lbaw.fe.up.pt/project/{idproject}/searchTask) |
| R704: Admin Search User | GET [/searchUser](http://lbaw23145.lbaw.fe.up.pt/searchUser)|
| R705: Admin Search Project | GET [/searchProject](http://lbaw23145.lbaw.fe.up.pt/searchProject) |
| R706: Search Project Member | GET [/project/{idproject}/searchMember](http://lbaw23145.lbaw.fe.up.pt/searchMember)|


...
#### Module M08: Administration

| Web Resource Reference | URL                            |
| ---------------------- | ------------------------------ |
| R801: View admin page | GET [/home](http://lbaw23145.lbaw.fe.up.pt/home)  |
| R802: Block User Action | POST /user/{id}/block |
| R803: Unblock User Action | POST /user/{id}/unblock  |
| R804: View All Users| GET [/admin/users](http://lbaw23145.lbaw.fe.up.pt/admin/users) |
| R804: View All Projects| GET [/admin/projects](http://lbaw23145.lbaw.fe.up.pt/admin/projects) |
| R804: View Reports | GET [/admin/reports](http://lbaw23145.lbaw.fe.up.pt/admin/reports) |
| R804: View Appeals | GET [/admin/appeals](http://lbaw23145.lbaw.fe.up.pt/admin/appeals) |
| R805: Delete an Appeal Action | POST /deleteappeal |
| R806: Delete a Report Action | POST /reports/{idreport}/delete |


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

- [Laravel](https://laravel.com/) for the server side management
- [Bootstrap](https://getbootstrap.com/) for the responsive design
- [Pusher](https://pusher.com/) for the notifications
- [Socialite](https://laravel.com/docs/10.x/socialite) for the external API authentication

#### 9.2 User Stories

Here are the user stories that were implemented in the prototype and some that were not implemented.

| US Identifier | Name | Module | Priority | Team Members | State |
| ------------- | ---- | ------ | -------- | ------------ | ----- |
| US01  | Authentication | M01 | High | Gonçalo Pinho, Maria Sofia Minnemann, João Dias da Silva, Bruno Drumond |  100%  |
| US02  | Registration | M01 | High | Gonçalo Pinho, Maria Sofia Minnemann, João Dias da Silva, Bruno Drumond |   100%  | 
| US15  | Logout | M02 | High |Gonçalo Pinho, Maria Sofia Minnemann, João Dias da Silva, Bruno Drumond| 100% |
| US16  | View Profile Page | M02 | High |Gonçalo Pinho, Maria Sofia Minnemann, João Dias da Silva, Bruno Drumond| 100% |
| US17  | Edit Profile Page | M02 | High |Gonçalo Pinho, Maria Sofia Minnemann, João Dias da Silva, Bruno Drumond| 100% |
| US13  | Create Project | M02 | High |Gonçalo Pinho, Maria Sofia Minnemann, João Dias da Silva, Bruno Drumond| 100% |
| US22  | Home Page | M02 | High |Gonçalo Pinho, Maria Sofia Minnemann, João Dias da Silva, Bruno Drumond| 100% |
| US14  | View Project | M02 | High |Gonçalo Pinho, Maria Sofia Minnemann, João Dias da Silva, Bruno Drumond| 100% |
| US39  | Admin Search Users | M07 | High |Gonçalo Pinho, Maria Sofia Minnemann, João Dias da Silva, Bruno Drumond| 100% |
| US40  | Admin Search Projects | M07 | High |Gonçalo Pinho, Maria Sofia Minnemann, João Dias da Silva, Bruno Drumond| 100% |
| US33  | Admin View All Projects Details | M08 | High |Gonçalo Pinho, Maria Sofia Minnemann, João Dias da Silva, Bruno Drumond| 100% |
| US34  | Admin View All Users | M08 | High |Gonçalo Pinho, Maria Sofia Minnemann, João Dias da Silva, Bruno Drumond| 100% |
| US42  | Create Task | M04 | High |Gonçalo Pinho, Maria Sofia Minnemann, João Dias da Silva, Bruno Drumond| 100% |
| US43  | Manage Task | M04 | High |Gonçalo Pinho, Maria Sofia Minnemann, João Dias da Silva, Bruno Drumond| 100% |
| US44  | View Task Details | M04 | High |Gonçalo Pinho, Maria Sofia Minnemann, João Dias da Silva, Bruno Drumond| 100% |
| US45  | Complete an Assigned Task | M04 | High |Gonçalo Pinho, Maria Sofia Minnemann, João Dias da Silva, Bruno Drumond| 100% |
| US47  | Search Tasks | M07 | High |Gonçalo Pinho, Maria Sofia Minnemann, João Dias da Silva, Bruno Drumond| 100% |
| US58  | Invite User to Project | M03 | High |Gonçalo Pinho, Maria Sofia Minnemann, João Dias da Silva, Bruno Drumond| 100% |
| US03  | Delete Account | M01 | Medium |Gonçalo Pinho, Maria Sofia Minnemann, João Dias da Silva, Bruno Drumond |  100%  |
| US04  | Recover Password | M01 | Medium |Gonçalo Pinho, Maria Sofia Minnemann, João Dias da Silva, Bruno Drumond|  100%  |
| US23  | Appeal Unblock | M02 | Medium |Gonçalo Pinho, Maria Sofia Minnemann, João Dias da Silva, Bruno Drumond| 100% |
| US28  | Filter Projects | M03 | Medium |Gonçalo Pinho, Maria Sofia Minnemann, João Dias da Silva, Bruno Drumond| 100% |
| US09  | About us Page | M02 | Medium |Gonçalo Pinho, Maria Sofia Minnemann, João Dias da Silva, Bruno Drumond| 100% |
| US10  | Features Page| M02 | Medium |Gonçalo Pinho, Maria Sofia Minnemann, João Dias da Silva, Bruno Drumond| 100% |
| US18  | Mark Project as Favorite | M02 | Medium |Gonçalo Pinho, Maria Sofia Minnemann, João Dias da Silva, Bruno Drumond|100% |
| US19  | Report User | M02 | Medium |Gonçalo Pinho, Maria Sofia Minnemann, João Dias da Silva, Bruno Drumond| 100% |
| US20  | Report Project | M02 | Medium |Gonçalo Pinho, Maria Sofia Minnemann, João Dias da Silva, Bruno Drumond| 100% |
| US24  | Personal Notifications | M02 | Medium |Gonçalo Pinho, Maria Sofia Minnemann, João Dias da Silva, Bruno Drumond| 100% |
| US21  | Profile Picture | M02 | Medium |Gonçalo Pinho, Maria Sofia Minnemann, João Dias da Silva, Bruno Drumond| 100% |
| US35  | Admin Filter Projects and Users | M08 | Medium |Gonçalo Pinho, Maria Sofia Minnemann, João Dias da Silva, Bruno Drumond| 100% |
| US39  | View All Reports | M08 | Medium |Gonçalo Pinho, Maria Sofia Minnemann, João Dias da Silva, Bruno Drumond| 100% |
| US35  | Admin Ban Users | M08 | Medium |Gonçalo Pinho, Maria Sofia Minnemann, João Dias da Silva, Bruno Drumond| 100% |
| US36  | Admin Delete Users | M08 | Medium |Gonçalo Pinho, Maria Sofia Minnemann, João Dias da Silva, Bruno Drumond| 100% |
| US38  | Admin Unban Users | M08 | Medium |Gonçalo Pinho, Maria Sofia Minnemann, João Dias da Silva, Bruno Drumond| 100% |
| US46  | Assign Users to Tasks | M04 | Medium |Gonçalo Pinho, Maria Sofia Minnemann, João Dias da Silva, Bruno Drumond| 100% |
| US47  | Comment on Tasks | M05 | Medium |Gonçalo Pinho, Maria Sofia Minnemann, João Dias da Silva, Bruno Drumond| 100% |
| US48  | Leave Project | M03 | Medium |Gonçalo Pinho, Maria Sofia Minnemann, João Dias da Silva, Bruno Drumond| 100% |
| US49  | View Project Team | M03 | Medium |Gonçalo Pinho, Maria Sofia Minnemann, João Dias da Silva, Bruno Drumond| 100% |
| US57  | Project notifications | M03 | Medium |Gonçalo Pinho, Maria Sofia Minnemann, João Dias da Silva, Bruno Drumond| 100% |
| US50  | View Team Member Profile | M03 | Medium |Gonçalo Pinho, Maria Sofia Minnemann, João Dias da Silva, Bruno Drumond| 100% |
| US59  | Assign new Coordinator | M03 | Medium |Gonçalo Pinho, Maria Sofia Minnemann, João Dias da Silva, Bruno Drumond| 100% |
| US61  | Edit Project Details | M03 | Medium |Gonçalo Pinho, Maria Sofia Minnemann, João Dias da Silva, Bruno Drumond| 100% |
| US62  | Remove Project Member | M03 | Medium |Gonçalo Pinho, Maria Sofia Minnemann, João Dias da Silva, Bruno Drumond| 100% |
| US63  | Archive Project | M03 | Medium |Gonçalo Pinho, Maria Sofia Minnemann, João Dias da Silva, Bruno Drumond| 100% |
| US05  | Register with Google Api | M01 | Low |Gonçalo Pinho, Maria Sofia Minnemann, João Dias da Silva, Bruno Drumond| 100% |
| US06  | Login with Google Api | M01 | Low |Gonçalo Pinho, Maria Sofia Minnemann, João Dias da Silva, Bruno Drumond| 100% |
| US07  | Register with GitHub API|  M01 | Low |Gonçalo Pinho, Maria Sofia Minnemann, João Dias da Silva, Bruno Drumond| 100% |
| US08  | Login with GitHub API| M01 | Low |Gonçalo Pinho, Maria Sofia Minnemann, João Dias da Silva, Bruno Drumond| 100% | 
| US11  | FAQ Page| M02 | Low |Gonçalo Pinho, Maria Sofia Minnemann, João Dias da Silva, Bruno Drumond| 100% |
| US12  | Contact Us Page | M02 | Low |Gonçalo Pinho, Maria Sofia Minnemann, João Dias da Silva, Bruno Drumond| 100% |
| US21  | Manage Project Invitation | M02 | Low |Gonçalo Pinho, Maria Sofia Minnemann, João Dias da Silva, Bruno Drumond| 100% |
| US24  | Statistics Page | M03 | Low |AA| 0% |
| US24  | View Other's Profile Page | M02 | Low |Gonçalo Pinho, Maria Sofia Minnemann, João Dias da Silva, Bruno Drumond| 100% |
| US29  | Follow User | M02 | Low |Gonçalo Pinho, Maria Sofia Minnemann, João Dias da Silva, Bruno Drumond| 100% |
| US30  | Unfollow User | M02 | Low |Gonçalo Pinho, Maria Sofia Minnemann, João Dias da Silva, Bruno Drumond| 100% |
| US31  | View Following Page | M02 | Low |Gonçalo Pinho, Maria Sofia Minnemann, João Dias da Silva, Bruno Drumond| 100% |
| US32  | View other user following Page | M02 | Low |Gonçalo Pinho, Maria Sofia Minnemann, João Dias da Silva, Bruno Drumond| 100% |
| US33  | Follow and unfollow notifications | M02 | Low |Gonçalo Pinho, Maria Sofia Minnemann, João Dias da Silva, Bruno Drumond| 100% |
| US35  | Private Messages | M02 | Low |Gonçalo Pinho, Maria Sofia Minnemann, João Dias da Silva, Bruno Drumond| 100% |
| US36  | Message Status | M02 | Low |AA| 0% |
| US37  | Project Categories | M03| Low |Gonçalo Pinho, Maria Sofia Minnemann, João Dias da Silva, Bruno Drumond| 100% |
| US37  | Admin Delete Projects | M08 | Low |Gonçalo Pinho, Maria Sofia Minnemann, João Dias da Silva, Bruno Drumond| 100% |
| US40  | View All Appeals | M08 | Low |Gonçalo Pinho, Maria Sofia Minnemann, João Dias da Silva, Bruno Drumond| 100% |
| US51  | View Project Timeline | M03 | Low |AA| 0% |
| US51  | Browse Project Forum | M06 | Low |Gonçalo Pinho, Maria Sofia Minnemann, João Dias da Silva, Bruno Drumond| 100% |
| US52  | Make a Post in the Forum | M06 | Low |Gonçalo Pinho, Maria Sofia Minnemann, João Dias da Silva, Bruno Drumond| 100% |
| US53  | Edit Post | M03 | Low |AA| 0% |
| US53  | Delete Post | M03 | Low |Gonçalo Pinho, Maria Sofia Minnemann, João Dias da Silva, Bruno Drumond| 100% |
| US54  | Checklist | M03 | Low |AA| 0% |
| US55  | Filter Task | M04 | Low |Gonçalo Pinho, Maria Sofia Minnemann, João Dias da Silva, Bruno Drumond| 100% |
| US55  | Delete Task | M04 | Low |Gonçalo Pinho, Maria Sofia Minnemann, João Dias da Silva, Bruno Drumond| 100% |
| US56  | Media on Posts | M06 | Low |AA| 0% |
| US56  | Files on Posts | M06 | Low |AA| 0% |
| US56  | Dates on Posts | M06 | Low |Gonçalo Pinho, Maria Sofia Minnemann, João Dias da Silva, Bruno Drumond| 100% |
| US57  | Dates on Comments | M05 | Low |Gonçalo Pinho, Maria Sofia Minnemann, João Dias da Silva, Bruno Drumond| 100% |
| US57  | Backboard | M03 | Low |AA| 0% |
| US60  | Demote Coordinator | M03 | Low |Gonçalo Pinho, Maria Sofia Minnemann, João Dias da Silva, Bruno Drumond| 100% |
| US64  | Step Down | M03 | Low |Gonçalo Pinho, Maria Sofia Minnemann, João Dias da Silva, Bruno Drumond| 100% |
| US65  | Logbook | M03f | Low |Gonçalo Pinho, Maria Sofia Minnemann, João Dias da Silva, Bruno Drumond| 100% |

---


## A10: Presentation
 
This section has the presentation of the product and the video presentation

### 1. Product presentation

TeamUp is a Project Management Website that is dedicated to simplify the way teams collaborate, plan and execute projects. Our intuitive design and powerfull features will make team management effortless as team members will be able to share information and communicate with ease while keeping track of their tasks, ensuring the workflow is as straightforward as possible.

TeamUp is made with HTML for the structure, CSS for the styling, Javascript for the interactivity, PHP for the dynamic pages, Laravel for the server side management, Bootstrap for the responsive design, PostgreSQL for the database, Ajax for seamless interactivity, Pusher for the notifications and Socialite for the external API authentication.

URL to the product: http://lbaw23145.lbaw.fe.up.pt



### 2. Video presentation

![video_screenshot](https://cdn.discordapp.com/attachments/1187456503754530937/1187544092029227118/image.png?ex=6597459f&is=6584d09f&hm=b8aa81acad818a7483fbe8dc8b7b6011dcaacc791b4b8cbfbdefbe43e9609d4e&)

You can find the video presentation [here](https://git.fe.up.pt/lbaw/lbaw2324/lbaw23145/-/blob/main/video/teamup_video.mp4?ref_type=heads)


---


## Revision history


***
GROUP23145, 21/12/2023

* Bruno Pinto da Silva Drumond - up201202666@up.pt
* Gonçalo Pedro Nadais de Pinho - up202108672@up.pt
* João Pacheco Veiga Dias da Silva - up202108713@up.pt
* Maria Sofia Vasconcelos e Sousa Minnemann - up202007342@up.pt (Editor)
