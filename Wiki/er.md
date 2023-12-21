# ER: Requirements Specification Component

## Product Vision

The TeamUP is a project management website that is dedicated to simplify the way teams collaborate, plan and execute projects. Our intuitive design and powerfull features will make team management effortless as team members will be able to share information and communicate with ease while keeping track of their tasks, ensuring the workflow is as straightforward as possible.   

## A1: TeamUP

### Goals, Business Context and Environment

TeamUP is a web-based project management tool that is designed to plan, execute and monitor projects efectively and with ease. It's primary goals are to enhance collaboration, streamline processes and facilitate a successful project completion.

A team of administrators is defined in order to manage the system and provide technical support to the different project teams using our platform.

Users are separated into groups with different functions and permissions. These groups comprise the administrators mentioned earlier, the project coordinator and the project members.

The website will have a simple, organized and intuitive design, regardless the device (pc, smartphone or tablet), that will provide a pleasent user experience and boost team productivity, allowing businesses to deliver projects efficiently and in time.

### Motivation

We are driven by the belief that effective project management is the cornerstone of success. We have projected TeamUp to empower teams and individuals, to simplify the complexities of project coordination and to foster seamless collaboration. Our motivation is to provide you with a platform that not only streamlines project management but also unites teams, enabling them to achieve their goals with ease. We are committed to ensuring that every user experiences the power of simplicity, accountability and efficient teamwork through TeamUp.

### User Profiles

- User
- Unauthenticated user
- Authenticated user
- Project coordinator
- Project member
- Administrator

### Main Features

**User**

- A user is the generic guest role, that only has access to features such as the following:
- Registration
- Login / Logout
- Recover password
- Delete 

**Unauthenticated User**

- A user is the generic guest role that can do the same that the generic user can, with the addition of the following features:
- View about page
- View services page
- View FAQ page
- View contacts page

**Authenticated User**

- The authenticated user is the generic recurrent role, having access to both the user featueres and to the following ones:
- View profile
- Edit profile
- Support profile picture
- Create project
- Search project
- Favorite project
- Follow users
- Unfollow users
- Send private messages
- View personal statistics
- Set private profile
- Set public profile
- View notifications
- Report user
- Report project

**Project Member**

- The project member is the generic role of an authenticated user belonging to any project. While enjoying the same privileges as an authenticated user, they additionally acquire access to the following features:
- View the project backboard
- Create tasks
- Delete tasks
- Manage tasks
- Filter tasks
- Search tasks
- Assign tasks
- View task details
- Complete assign task
- Post comment
- Delete comment
- Leave project
- View project team
- View project timeline
- Browse the project chat
- Make a post on the project chat
- Edit post
- Delete post


**Project Coordinator**

- The project coordinator is an elevated project member, granting them access to the same privileges as regular project members, as well as the following additional privileges:
- Manage project backboard
- Add project member
- Invite project member by email
- Remove project member
- Assign coordinator
- Edit project details
- Assign tasks
- Archive project
- Manage member permissions
- View project statistics
- Delete project
- Delete comment
- Delete task
- Manage invites

**Admin**

- The admin isnt considered a generic authenticated user, thus, their access is limited to the privileges associated with the user role, along with their unique privileges:
- View project details
- Ban user
- Delete user
- Delete project



## A2: Actors and User stories

Actors and user stories contain specifications regarding which users will utilize TeamUp and how they will utilize it, serving as an agile documentation of the project.


### 1. Actors

For the TeamUp system, the actors are represented in Figure 1 and described in Table 1.
<center>

![Actors](../Images/Actors.png)

#### FIgure 1: TeamUp actors



| Identifier | Description |
|------------|-------------|
| User | Generic user that can register itself or log in to the system can access login/register pages |
| Unauthenticated user | User that is not logged in can do the same that the generic user can and access the home page, about page, services page, FAQ page and contacts page |
| Authenticated | User that can participate in projects, becoming a project member, or create projects, becoming a project coordinator |
| Administrator | Authenticated user that is responsible for the supervision and moderation of projects |
| Project Coordinator | Authenticated user that can manage their projects members. (Promoting, depromoting or removing them from the project) |
| Project Member | Authenticated user that participates in project development, therefore being able to view project information, check items on the to do list, etc... |
| OAuth API | API that allows users to register and login with their Google or GitHub account |

#### Table 1: TeamUp actors description

</center>


### 2. User Stories

For The TeamUp system, consider the user stories presented in the following sections.


#### 2.2. User

| Identifier | Name | Priority | Description |
|------------|------|----------|-------------|
| US1        | Authentication | High     | As a user, I want to be able to authenticate into the website, so that I can browse the projects I am a part of. |
| US2        | Registration | High     | As a user, I want to be able to register an account into the system, so that I can authenticate myself and access the features of the system. |
|US3          | Delete Account | Medium     | As a user, I want to be able to delete my account, so that I can permanently remove my personal data and information from the website. |
| US4        | Recover Password | Medium      | As a user, I want to be able to recover my password, so that I can access my account in case I forget or lose my password. |
| US5        | Register with Google API   | Low      | As a user, I want to register a new account linked to my Google account, so that I can login with my Google account. |
| US6        | Login with Google API      | Low      | As a user, I want to log in to the website with my Google account, so that I can browse the projects I am a part of. |
| US7        | Register with GitHub API   | Low      | As a user, I want to register a new account linked to my GitHub account, so that I can login with my GitHub account. |
| US8        | Login with GitHub API      | Low      | As a user, I want to log in to the website with my GitHub account, so that I can browse the projects I am a part of. |


<p style="text-align: center"> Table 3: User User Stories

#### 2.2. Unauthenticated User

| Identifier | Name | Priority | Description |
|------------|------|----------|-------------|
| US9       | About Page | Medium      | As an unauthenticated user, I want to be able to see the about page, so that I can read up on the description of the website.              |
| US10       | Features Page | Medium      | As an unauthenticated user, I want to be able to consult the services information, so that I can see what services the website provides and main feautures.    |
| US11       | FAQ Page | Low      | As an unauthenticated user, I want to be able to access a FAQ page, so that I can get answers to commonly asked questions. |
| US12       | Contacts Page  | Low      | As an unauthenticated user, I want to be able to access a list of contacts, so that I can get in contact with the creators of the website. |


<p style="text-align: center"> Table 3: Unauthenticated User User Stories

#### 2.3. Authenticated User

| Identifier | Name | Priority | Description |
|------------|------|----------|-------------|
| US13        | Create Project | High     | As an authenticated user, I want to be able to create a new project, so that I can organize my work and collaborate with my team. |
| US14       | View Project  | High     | As an authenticated user, I want to view my projects, so that I can keep track of their progress and stay up-to-date with their status.    |
| US15       | Logout | High   | As an authenticated user, I want to log out of my account, so that I can protect my privacy and security. |
| US16       | View Profile Page | High      | As an authenticated user, I want to have access to a profile page, so that I can view my personal information, preferences, and settings.|
| US17       | Edit Profile Page | High      | As an authenticated user, I want to be able to change the details of my profile, so that I can keep it up-to-date with relevant information. |
| US18       | Mark Project As Favorite | Medium   | As an authenticated user, I want to mark projects as favorites, so that I can easily access them later. |
| US19       | Report User | Medium   | As an authenticated user, I want to be able to report a user, so that I can alert the administrators about inappropriate behavior. |
| US20       | Report Project | Medium   | As an authenticated user, I want to be able to report a project, so that I can alert the administrators about inappropriate content. |
| US21       | Manage Project Invitation | Low      | As an authenticated user, I want to manage project invitations, so that I can accept or deny invitations from other users.                |
| US22        | Profile Picure | Medium | As an authenticated user, I want to have a profile picture so that I can personalize my online presence and make it easier for others to identify me. |
| US23       | Home Page | High      | As an authenticated user, I want to be able to go to a home page, so that I can access different parts of the system more easily.          |
| US24        | Personal Notifications | Medium      | As an authenticated user, I want to receive notifications about my account, so that I can stay up-to-date with any changes or updates. |
| US25       | Appeal Unblock | Medium      | As an authenticated user, I want to be able to appeal my unblock, so that I can get my account back if I feel the ban was unjustified. |
| US26       | Statistics Page | Low      | As an authenticated user, I want to be able to look at my statistics, so that I can keep track of my progress.                            |
| US27       | View Other's Profile Page | Low      | As an authenticated user, I want to view other users’ profile pages, so that I can learn more about their skills, interests, and projects. |
| US28       | Filter Projects | Low      | As an authenticated user, I want to have the ability to filter the projects I belong to, so that I can easily find and access the projects I'm looking for. |
| US29       | Main Features Page | Low      | As an authenticated user, I want to have access to a main features page, so that I can explore and use the different functionalities and services offered by the website. |
| US30       | Delete Account | Low      | As an authenticated user, I want to be able to delete my own account, so that I can permanently remove my personal data and information from the website. |
| US31       | Follow User | Low      | As an authenticated user, I want to have the ability to follow other users, so that I can stay updated on their activities and projects. |
| US32       | Accept Follow Request | Low      | As an authenticated user, I want to accept follow requests sent by other users, so that I can expand my social network and connect with more people who share my interests or goals. |
| US33       | Unfollow | Low      | As an authenticated user, I want to be able to unfollow users I follow, so that I can manage my follows. |
| US34       | Started Following Notification | Low      | As an authenticated user, I want to receive a notification when another user follows me, so that I can stay up-to-date with who's following my account. |
| US35       | Follow Request Notification | Low      | As an authenticated user, I want to receive a notification when another user requests to follow me, so that I know when I have a request to accept or deny. |
| US36       | Accept Follow Request Notification | Low    | As an authenticated user, I want to receive a notification when another user accepts one of my follow requests, so that I can start following their activities and projects. |
| US37       | Unfollow Notification | Low      | As an authenticated user, I want to receive a notification when another user unfollows me, so that I can be aware of the changes in my social network. |
| US38       | Users Follow Page | Low      | As an authenticated user, I want to see another user's follow page, so that I can discover new people who have similar interests or goals as the user I am interested in. |
| US39       | Follow Page | Low      | As an authenticated user, I want to view my follow page, so that I can see who has similar interests to mine. |
| US40       | Private Message | Low      | As an authenticated user, I want to be able to send private messages to other users, so that I can communicate with them directly and privately about any topic or issue. |
| US41       | Message Status | Low      | As an authenticated user, I want to be able to check the status of a message, so that I can know if the message has been successfully sent, delivered, or read by the recipient. |
| US42       | Ban Notification | Low      | As an authenticated user, I want to receive a notification in case I’m banned, so that I can know the reason and duration of the ban and appeal if necessary. |
| US43       | Private Profile | Low      | As an authenticated user, I want to be able to set my profile as private, so that only the members of the projects I am involved in or followers can see my personal information and activity. |
| US44       | Public Profile  | Low      | As an authenticated user, I want to be able to set my profile as public, so that anyone can see my personal information and activity. |
| US45       | Profile Picture                 | Low      | As an authenticated user, I want to have a profile picture so that I can personalize my online presence and make it easier for others to identify me. |
| US46       | Project Categories | Low      | As an authenticated user, I want to view the category of each project I belong to, so that I can easily recognize the projects I intend to work on. |

<p style="text-align: center"> Table 4: Authenticated User Stories

#### 2.1. Administrator

| Identifier | Name | Priority | Description |
|------------|------|----------|-------------|
| US47        | Browse Projects | High   | As an administrator, I want to browse projects, so that I can view all the projects in the system, in order to manage them effectively. |
| US48        | View All Project Details  | High   | As an administrator, I want to view the details of any project, so that I can access all the information related to said project and manage it more effectively. |
| US49        | View all users | High      | As an administrator, I want to view all the users in the system, so that I can manage them effectively. |
| US50        | Ban Users | Medium      | As an administrator, I want to be able to ban a user, so that I can keep the behavior on the website appropriate. |
| US51        | Unban Users | Medium      | As an administrator, I want to be able to unban a user, so that I can give them a second chance if they have improved their behavior. |
| US52        | Delete Users | Medium      | As an administrator, I want to be able to delete a user, so that I can remove any unnecessary or inappropriate accounts from the system. |
| US53        | Delete Projects | Medium      | As an administrator, I want to be able to delete a project, so that I can remove any unnecessary or inappropriate projects from the system. |
| US54       | View Reports | Medium      | As an administrator, I want to be able to view reports, so that I can keep track of inappropriate behavior and take appropriate actions. |


<p style="text-align: center"> Table 2: Administrator User Stories


#### 2.4. Project Member

| Identifier | Name | Priority | Description |
|------------|-------|----------|------------|
| US55       | Create Task   | High     | As a project member, I want to be able to create tasks, so that I can organize the work and keep track of everyone's progress. |
| US56       | Manage Tasks  | High     | As a project member, I want to manage tasks, so that I can update them and keep them up-to-date. |
| US57       | View Task Details  | High     | As a project member, I want to be able to view task details, so that I can get more information about the tasks assigned to me and understand their requirements better. |
| US58       | Complete an Assigned Task | High     | As a project member, I want to be able to complete an assigned task, so that I can keep track of my progress and ensure that the project is moving forward. |
| US59       | Search Tasks | High     | As a project member, I want to be able to search for tasks, so that I can quickly find the tasks I need to work on and stay organized.|
| US60       | Assign Users to Tasks  | Medium   | As a project member, I want to be able to assign users to tasks, so that I can delegate work, and collaborate with my team more effectively. |
| US61       | Comment on Task  | Medium   | As a project member, I want to be able to comment on a task, so that I can provide additional information, ask questions, and collaborate with my team more effectively. |
| US62       | Leave Project  | Medium   | As a project member, I want to be able to leave a project, so that I can discontinue my involvement in said project. |
| US63       | View Project Team | Medium   | As a project member, I want to be able to view the project team, so that I can see who is working on the project and their roles. |
| US64       | View Team Members Profiles | Medium   | As a project member, I want to be able to view profiles of team members, so that I can get to know my team members better and understand their roles and responsibilities. |
| US65       | View Project Timeline | Low      | As a project member, I want to be able to view the timeline of a project, so that I can understand and keep track of the project schedule and deadlines. |
| US66       | Browse the Project Message Chat | Low      | As a project member, I want to be able to browse the project message chat, so that I can view and participate in discussions related to the project. |
| US67       | Post Message to Project Chat | Low      | As a project member, I want to be able to post messages to the project chat, so that I can communicate with other team members and share information related to the project. |
| US68       | Edit Post  | Low      | As a project member who has posted before, I want to be able to edit a post I've made, so that I can correct any mistakes or update the information in my post. |
| US69       | Delete Post | Low      | As a project member who has posted before, I want to be able to delete a post I’ve made, so that I can remove any outdated or incorrect information from the chat. |
| US70       | Delete Own Comments | Low      | As a project member who has commented before, I want to be able to delete the comments I’ve made, so that I can correct my mistakes or avoid misunderstandings. |
| US71       | Search Projects | Low      | As a project member, I want to be able to search for projects, so that I can easily find the project I’m looking for. |
| US72       | Checklist | Low      | As a project member, I want to have a checklist, so that I can keep track of my tasks and progress. |
| US73       | Filter Tasks | Low      | As a project member, I want to be able to filter tasks, so that I can focus on the most relevant or urgent tasks for me. |
| US74       | Filter Tasks by priority | Low      | As a project member, I want to filter tasks by priority, so that I can prioritize the most important or urgent tasks for me and my project. |
| US75       | Delete Task | Low      | As a project member, I want to have the ability to delete a task I’ve made, so that I can remove unnecessary or outdated tasks from my project. |
| US76       | Media On Posts | Low      | As a project member, I want the ability to attach photos and videos to posts, so that I can share visual information or feedback with other project members. |
| US77       | Files On Posts  | Low      | As a project member, I want to have the ability to attach files to a post, so that I can share documents or resources with other project members. |
| US78       | Dates On Posts | Low      | As a project member, I want to be able to check the date of a post, so that I can keep track of the progress of the project.|
| US79       | Dates On Comments  | Low      | As a project member, I want to be able to see when a comment was made, so that I can keep track of the progress of the project.  |
| US80       | Backboard | Low      | As a project member, I want to have access to a project backboard, so that I can more easily see what tasks have been done and are yet to be done. |
| US81       | Backboard Timeline | Low      | As a project member, I want to have a timeline in the project backboard, so that I can visualize the milestones, deadlines, and dependencies of the project tasks in a more iterative manner. |
| US82       | Coordinator Notification | Low      | As a project member, I want to receive a notification in case I’m promoted to a coordinator, so that I keep myself informed about my current status on the project. |
| US83       | Notification of Completed Task in Participating Task | Low  | As a project member, I want to receive a notification when a task I participate in gets completed, so that I can stay up-to-date with the progress of the project and adjust my plans if needed. |
| US84       | Task Assignment Notification | Low      | As a project member, I want to receive a notification whenever I get assigned a task, so that I can stay informed about my responsibilities and adjust my plans accordingly. |
| US85       | Change Coordinator Notification  | Low      | As a project member, I want to receive a notification when there is a change in project coordinator, so that I can stay informed about the new point of contact for the project. |



<p style="text-align: center"> Table 6: Project Member User Stories


#### 2.5. Project Coordinator

| Identifier | Name  | Priority | Description |
|------------|-------|----------|-------------|
| US86       | Add User to Project            | High  | As a project coordinator, I want to be able to add a user to a project, so that I can delegate work to new team members. |
| US87       | Assign New Coordinator  | Medium   | As a project coordinator, I want to be able to assign new coordinators, so that other members are also able to delegate tasks and responsibilities to other team members. |
| US88       | Edit Project Details | Medium   | As a project coordinator, I want to be able to edit project details, so that I can keep the project information up-to-date and accurate. |
| US89       | Assign Task to Member  | Medium   | As a project coordinator, I want to be able to assign tasks to members, so that I can delegate work and ensure that the project is moving forward efficiently.  |
| US90       | Remove Project Member | Medium   | As a project coordinator, I need to be able to remove project members, so that I can manage the project team effectively. |
| US91       | Archive Project | Medium   | As a project coordinator, I want to be able to archive a project, so that I can keep track of completed projects and their details. |
| US92       | Notification of Completed Task in Managed Project | Medium   | As a project coordinator, I want to receive a notification when a task, belonging to a project I manage, gets completed, so that I can stay up-to-date with the progress of the project and take necessary actions if needed.    |
| US93       | Notification of Accepted Invitation to Project | Medium   | As a project coordinator, I want to receive a notification when an invitation to the project has been accepted, so that I can keep track of new members joining the project and delegate work as needed. |
| US94       | Manage Members Permissions | Low      | As a project coordinator, I want to be able to manage members’ permissions, so that I can control who has access to the project and what they can do.|
| US95       | Invite to Project by Email | Low      | As a project coordinator, I want to be able to invite members to the project by email, so that I can easily add new members to the project and keep them informed about project updates. |
| US96       | View Project Statistics | Low      | As a project coordinator, I want to be able to look at the statistics of a project, so that I can keep track of its progress. |
| US97       | Delete Project | Low      | As a project coordinator, I want the ability to delete projects I've created, So that I can manage and maintain an organized project list. |
| US98       | Delete Comments | Low      | As a project coordinator, I want to have the ability to delete others’ comments, so that I can maintain the quality and relevance of the project discussion. |
| US99       | Remove Tasks  | Low      | As a project coordinator, I want to have the ability to remove any task on the project, so that I can ensure the project is up to date and aligned with the project goals and scope. |
| US100       | Step Down | Low      | As a project coordinator, I want to be able to step down as a coordinator, so that I can transfer the responsibility and authority of managing the project to another qualified member. |
| US101       | Coordinator Backboard | Low      | As a project coordinator, I want to have access to a project backboard, so that I can assign tasks and check the progress of the project more easily. |
| US102       | Logbook | Low | As a project coordinator, I want to have access to a logbook, so that I can keep track of the project's progress and updates. |
| US103       | Manage Invites | Low      | As a project coordinator, I want to be able to manage the invitations I’ve sent, so that I can see who has accepted, declined, or ignored my invitations and take appropriate actions accordingly. |
| US104       | Remove Invites  | Low      | As a project coordinator, I want to have the ability to remove invitations I’ve sent, so that I can cancel or modify the invitations if I made a mistake or changed my mind. |


<p style="text-align: center"> Table 5: Project Coordinator User Stories

### 3. Supplementary Requirements

This section contains business rules, technical requirements and other non-functional requirements on the project.

#### 3.1. Business rules

| Identifier | Name | Description |
|------------|------|-------------|
| BR1        | Media Types | The available media types are images in 'PNG', 'JPG', and 'JPEG', videos in 'MP4', and files 'TXT' and 'PDF'.  |
| BR2        | Dates | The date of each post and comment must always be less than or equal to the current date. |
| BR3        | Profiles | Private profiles are only visible to administrators and followers. |
| BR4        | Deleted User | The history of the user (projects, tasks, and others) must be maintained when the user is deleted to preserve information. |
| BR5        | Coordinator | If a user is a project coordinator, they can't leave the project; they must first demote to project member.|
| BR6        | Demote from Coordinator | If a user is the only project coordinator, they can't step down to project member without first promoting a member to coordinator. |
| BR7        | Banned/Deleted Coordinator  | If there is a project with only one coordinator and they get banned or delete their account, there is a random member that will be promoted to coordinator. |
| BR8        | Task Commenting Privileges   | Any project member, whether they have created a task or not, or have been assigned to it, is allowed to comment on that task. |
| BR9        | Administrator Account       | Administrator accounts are independent of the user accounts, i.e. they cannot create or participate in projects.        |


<p style="text-align: center"> Table 7: TeamUp Business Rules 

#### 3.2. Technical requirements

| Identifier | Name | Description |
|------------|------|-------------|
| TR01       | Availability | The system must be available 99 percent of the time in each 24-hour period. |
| TR02       | Accessibility | The system must ensure that everyone can access the pages, regardless of whether they have any handicap or not, or the web browser they |
| **TR03**   | **Usability** | **The system should prioritize simplicity and ease of use. The TeamUp system should offer an intuitive learning curve, enabling project members to optimize their time utilization effectively.** |
| TR04       | Performance | The system should deliver responsive performance, ensuring that users' interactions with the product are not hindered by slow response times. |
| TR05       | Web application | The system should be implemented as a web application using HTML, CSS, JavaScript and PHP. |
| **TR06**   | **Portability**   | **The server-side system should exhibit cross-platform compatibility, catering to various platforms such as Linux and Mac OS. Given its role as a project management application, the TeamUp system should be inherently platform-agnostic, ensuring a seamless user experience across all environments.** |
| TR07       | Database | The system should store data in a reliable and non-redundant database. |
| **TR08**   | **Security** | **The system shall enforce stringent security measures to safeguard information from unauthorized access, thereby guaranteeing the confidentiality of project-related data, accessible solely to authorized project members.** |
| TR09       | Robustness    | The system must be prepared to handle and continue operating when runtime errors occur. |
| TR10       | Scalability   | The system must be prepared to deal with the growth in the number of users, and the number of projects to be stored. |
| TR11       | Ethics        | The system must respect the ethical principles in software development (for example, personal user details, or usage data, should not be collected nor shared without full acknowledgment and authorization from its owner). |


<p style="text-align: center"> Table 8: TeamUp Technical Requirements 

The most critical technical requirements chosen were:
- Usability: Given its role as a project management system, it is imperative that the system offers a user-friendly and intuitive interface.
- Portability: As a project management system, it is essential that it demonstrates compatibility across various operating systems.
- Security: Ensuring data integrity is of utmost importance, as the system will handle sensitive project information. Robust security measures must be in place to prevent unauthorized access to project data.

#### 3.3. Restrictions
| Identifier | Name                   | Description                                            |
|------------|------------------------|--------------------------------------------------------|
| R01        | Deadline               | The system needs to be operational by the semester's end |
| R02        | Database               | The database management system used should be PostgreSQL |
| R03        | Server Language        | The programming language used on the server should be PHP |
| R04        | Virtualization Environment | The virtualization environment should be Docker    |
| R05        | Framework              | The server web framework should be Laravel             |
| R06        | Web Server             | The web server should be NGINX                         |
| R07        | Client Languages       | The client languages should be HTML, CSS and JavaScript |


<p style="text-align: center"> Table 9: TeamUp Restrictions




## A3: Information Architecture


This artifact provides a concise overview of the system's information architecture, aiming to identify, describe, and refine user requirements, test the user interface, and facilitate iterative design improvements for the upcoming product development.

### 1. Sitemap

The Image below represents the TeamUp system Sitemap of its pages. It represents how each page can be acceessed with a simple design.

<center>

![Sitemap.png](../Images/Sitemap.png)
#### FIgure 2: TeamUp Sitemap


</center>

### 2. Wireframes

The wireframes below represent the TeamUp system's pages, with a simple design and the main functionalities of the main pages.

#### UI03: Login Page

<center>

![Log_in_Page.png](../Images/Log_in_Page.png)
#### Figure 3: Login Page Wireframe

</center>

1. Login/Register options
2. Buttons to redirect to helpful pages

#### UI01: Home Page

<center>

![Home_Page.png](../Images/Home_Page.png)
#### Figure 4: Home Page Wireframe

</center>

3. Side bar menu with multiple options
4. Dropdown notifications menu
5. Filter menu for the project search bar
6. Project search bar
7. Button to create a new project
8. Acess to each individual project

#### UI15: Project Page

<center>

![Project_Page.png](../Images/Project_Page.png)
#### Figure 5: Project Page Wireframe

</center>

10. Button to edit the project, only accessable to project coordinators
11. Members List, redirects to the profile page of each member
12. Task overview menu, redirects to Tasks page

#### UI20: Tasks Page

<center>

![Tasks_Page.png](../Images/Tasks_Page.png)
#### Figure 6: Tasks Page Wireframe

</center>

13. Acess to each individual task
14. Task search bar
15. Button to create a new task
16. Filter options for the task search bar

---
## Revision history
Changes made to the first submission:
1. Changed some user stories
2. Added some user stories
3. Changed actors 


GROUP23145, 25/10/2023
***
* Bruno Pinto da Silva Drumond - up201202666@up.pt
* Gonçalo Pedro Nadais de Pinho - up202108672@up.pt
* João Pacheco Veiga Dias da Silva - up202108713@up.pt
* Maria Sofia Vasconcelos e Sousa Minnemann - up202007342@up.pt (Editor)
