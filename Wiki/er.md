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

- User (visitor)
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
- Delete account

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
|------------|--------------|
| Administrator | Authenticated user that is responsible for the supervision and moderation of projects |
| Visitor | Generic user that can register itself or log in to the system | 
| Authenticated | User that can participate in projects, becoming a project member, or create projects, becoming a project coordinator |
| Project Coordinator | Authenticated user that can manage their projects members. (Promoting, depromoting or removing them from the project) |
| Project Member | Authenticated user that participates in project development, therefore being able to view project information, check items on the to do list, etc... |
| OAuth API | API that allows users to register and login with their Google account |

#### Table 1: TeamUp actors description

</center>


### 2. User Stories

For The TeamUp system, consider the user stories presented in the following sections.

#### 2.1. Administrator

<table>
<tr>

<td>

**Identifier**
</td>
<td>

**Name**
</td>
<td>

**Priority**
</td>
<td>

**Description**
</td>
</tr>

<tr>
<td>US1</td> 
<td>Browse Projects</td>
<td>Medium</td>
<td>As an administrator, I want to browse projects, so that I can view all the projects in the system, in orther to manage them effectively.</td>
</tr>

<tr>
<td>US2</td> 
<td>View Project Details</td>
<td>Medium</td>
<td>As an administrator, I want to view the detials of a project, so that I can access all the information related to said project and manage it more effectively.</td>
</tr>

<tr>
<td>US3</td> 
<td>Ban Users</td>
<td>Low</td>
<td>As an administrator, I want to be able to ban a user, so that I can keep the behavior on the website appropriate.</td>
</tr>

</table>

<p style="text-align: center"> Table 2: Administrator User Stories

#### 2.2. Visitor

<table>
<tr>

<td>

**Identifier**
</td>
<td>

**Name**
</td>
<td>

**Priority**
</td>
<td>

**Description**
</td>
</tr>

<tr>
<td>US4</td>
<td>Authentication</td>
<td>High</td>
<td>As a user, I want to be able to authenticate into the website, so that I can browse the projects I am a part of.</td>
</tr>

<tr>
<td>US5</td>
<td>Registration</td>
<td>High</td>
<td>As a user, I want to be able to register an account into the system, so that I can authenticate myself and access the features of the system.</td>
</tr>

<tr>
<td>US6</td>
<td>Recover Password</td>
<td>Low</td>
<td>As a user, I want to be able to recover my password, so that I can access my account in case I forget or lose my password.</td>
</tr>

<tr>
<td>US7</td>
<td>Register with Google Api</td>
<td>Low</td>
<td>As a user, I want to register a new account linked to my Google account, so that I can login with my Google account.</td>
</tr>

<tr>
<td>US8</td>
<td>Login with Google Api</td>
<td>Low</td>
<td>As a user, I want to login into the website with my Google account, so that I can browse the projects I am a part of.</td>
</tr>

</table>

<p style="text-align: center"> Table 3: Visitor User Stories

#### 2.3. Authenticated

<table>
<tr>

<td>

**Identifier**
</td>
<td>

**Name**
</td>
<td>

**Priority**
</td>
<td>

**Description**
</td>
</tr>

<tr>
<td>US9</td>
<td>Create Project</td>
<td>High</td>
<td>As an authenticated user, I want to be able to create a new project, so that I can organize my work and collaborate with my team.</td>
</tr>

<tr>
<td>US10</td>
<td>View Project</td>
<td>High</td>
<td>As an authenticated user, I want to view my projects, so that I can keep track of their progress and stay up-to-date with their status.</td>
</tr>

<tr>
<td>US11</td>
<td>Mark Project As Favorite</td>
<td>Medium</td>
<td>As an authenticated user, I want to mark projects as favorites, so that I can easily access them later. </td>
</tr>

<tr>
<td>US12</td>
<td>Logout</td>
<td>Medium</td>
<td>As an authenticated user, I want to log out of my account, so that I can protect my privacy and security.</td>
</tr>


<tr>
<td>US13</td>
<td>Manage Project Invitation</td>
<td>Low</td>
<td>As an authenticated user, I want to manage project invitations, so that I can accept or deny invitations from other users. </td>
</tr>

<tr>
<td>US14</td>
<td>Home Page</td>
<td>Low</td>
<td>As an authenticated user, I want to be able to go to a home page, so that I can access different parts of the system more easily. </td>
</tr>

<tr>
<td>US15</td>
<td>About Page</td>
<td>Low</td>
<td>As an authenticated user, I want to be able to see the about page, so that I can read up on the description of the website.</td>
</tr>

<tr>
<td>US16</td>
<td>Services Page</td>
<td>Low</td>
<td>As an authenticated user, I want to be able to consult the services information, so that I can see what services the website provides.</td>
</tr>

<tr>
<td>US17</td>
<td>FAQ Page</td>
<td>Low</td>
<td>As an authenticated user, I want to be able to access a FAQ page, so that I can get answers to commonly asked questions.</td>
</tr>

<tr>
<td>US18</td>
<td>Contacts Page</td>
<td>Low</td>
<td>As an authenticated user, I want to be able to access a list of contacts, so that I can get in contact with the creators of the website.</td>
</tr>

<tr>
<td>US19</td>
<td>Edit Profile Page</td>
<td>Low</td>
<td>As an authenticated user, I want to be able to change the details of my profile, so that I can keep it up-to-date with relevant information.</td>
</tr>

<tr>
<td>US20</td>
<td>Statistics Page</td>
<td>Low</td>
<td>As an authenticated user, I want to be able to look at my statistics, so that I can keep track of my progress.</td>
</tr>

<tr>
<td>US21</td>
<td>View Profile Page</td>
<td>Low</td>
<td>As an authenticated user, I want to have access to a profile page, so that I can view my personal information, preferences, and settings.</td>
</tr>

<tr>
<td>US22</td>
<td>View Other's Profile Page</td>
<td>Low</td>
<td>As an authenticated user, I want to view other users’ profile pages, so that I can learn more about their skills, interests, and projects.</td>
</tr>

<tr>
<td>US23</td>
<td>Filter Projects</td>
<td>Low</td>
<td>As an authenticated user, I want to have the ability to filter the projects I belong to, so that I can easily find and access the projects im looking for, more easily.</td>
</tr>

<tr>
<td>US24</td>
<td>Main Features Page</td>
<td>Low</td>
<td>As an authenticated user, I want to have access to a main features page, so that I can explore and use the different functionalities and services offered by the website.</td>
</tr>

<tr>
<td>US25</td>
<td>Delete Account</td>
<td>Low</td>
<td>As an authenticated user, I want to be able to delete my own account, so that I can permanently remove my personal data and information from the website.</td>
</tr>

<tr>
<td>US26</td>
<td>Follow User</td>
<td>Low</td>
<td>As an authenticated user, I want to have the ability to follow other users, so that I can stay updated on their activities and projects.</td>
</tr>

<tr>
<td>US27</td>
<td>Accept Follow Request</td>
<td>Low</td>
<td>As an authenticated user, I want to accept follow requests sent by other users, so that I can expand my social network and connect with more people who share my interests or goals.</td>
</tr>

<tr>
<td>US28</td>
<td>Unfollow</td>
<td>Low</td>
<td>As an authenticated user, I want to be able to unfollow users I follow, so that I can manage my follows.</td>
</tr>

<tr>
<td>US29</td>
<td>Started Following Notification</td>
<td>Low</td>
<td>As an authenticated user, I want to receive a notification when another user follows me, so that I can stay up-to-date with who's following my account.</td>
</tr>

<tr>
<td>US30</td>
<td>Follow Request Notification</td>
<td>Low</td>
<td>As an authenticated user, I want to receive a notification when another user requests to follow me, so that I know when I have a request to accept or deny.</td>
</tr>

<tr>
<td>US31</td>
<td>Accept Follow Request Notification</td>
<td>Low</td>
<td>As an authenticated user, I want to receive a notification when another user accepts one of my follow requests, so that I can start following their activities and projects.</td>
</tr>

<tr>
<td>US32</td>
<td>Unfollow Notification</td>
<td>Low</td>
<td>As an authenticated user, I want to receive a notification when another user unfollows me, so that I can be aware of the changes in my social network.</td>
</tr>

<tr>
<td>US33</td>
<td>Users Follow Page</td>
<td>Low</td>
<td>As an authenticated user, I want to see another user follow page, so that I can discover new people who have similar interests or goals as the user I am interested in.</td>
</tr>

<tr>
<td>US34</td>
<td>Follow Page</td>
<td>Low</td>
<td>As an authenticated user, I want to view my follow page, so that I can see who has similiar interests to mine.</td>
</tr>

<tr>
<td>US35</td>
<td>Private Message</td>
<td>Low</td>
<td>As an authenticated user, I want to be able to send private messages to other users, so that I can communicate with them directly and privately about any topic or issue.</td>
</tr>

<tr>
<td>US36</td>
<td>Message Status</td>
<td>Low</td>
<td>As an authenticated user, I want to be able to check the status of a message, so that I can know if the message has been successfully sent, delivered, or read by the recipient.</td>
</tr>

<tr>
<td>US37</td>
<td>Ban Notification</td>
<td>Low</td>
<td>As an authenticated user, I want to receive a notification in case I’m banned, so that I can know the reason and duration of the ban and appeal if necessary.</td>
</tr>

<tr>
<td>US38</td>
<td>Private Profile</td>
<td>Low</td>
<td>As an authenticated user, I want to be able to set my profile as private, so that only the members of the projects I am involved in or followers can see my personal information and activity.</td>
</tr>

<tr>
<td>US39</td>
<td>Public Profile</td>
<td>Low</td>
<td>As an authenticated user, I want to be able to set my profile as public, so that anyone can see my personal information and activity.</td>
</tr>

<tr>
<td>US40</td>
<td>Profile Picture</td>
<td>Low</td>
<td>As an authenticated user, I want to have a profile picture so that I can personalize my online presence and make it easier for others to identify me.</td>
</tr>

<tr>
<td>US41</td>
<td>Project Categories</td>
<td>Low</td>
<td>As an authenticated user, I want to view the category of each project I belong to, so that I can easily recognize the projects I intend to work on.</td>
</tr>

</table>

<p style="text-align: center"> Table 4: Authenticated User Stories

#### 2.4. Project Member

<table>
<tr>

<td>

**Identifier**
</td>
<td>

**Name**
</td>
<td>

**Priority**
</td>
<td>

**Description**
</td>
</tr>

<tr>
<td>US42</td>
<td>Create Task</td>
<td>High</td>
<td>As a project member, I want to be able to create tasks, so that I can organize the work and keep track of everyone's progress.</td>
</tr>

<tr>
<td>US43</td>
<td>Manage Tasks</td>
<td>High</td>
<td>As a project member, I want to manage tasks, so that I can update them and keep them up-to-date.</td>
</tr>

<tr>
<td>US44</td>
<td>View Task Details</td>
<td>High</td>
<td>As a project member, I want to be able to view task details, so that I can get more information about the tasks assigned to me and understand their requirements better.</td>
</tr>

<tr>
<td>US45</td>
<td>Complete an Assigned Task</td>
<td>High</td>
<td>As a project member, I want to be able to complete an assigned task, so that I can keep track of my progress and ensure that the project is moving forward.</td>
</tr>

<tr>
<td>US46</td>
<td>Search Tasks</td>
<td>High</td>
<td>As a project member, I want to be able to search for tasks, so that I can quickly find the tasks I need to work on and stay organized.</td>
</tr>

<tr>
<td>US47</td>
<td>Assign Users to Tasks</td>
<td>Medium</td>
<td>As a project member, I want to be able to assign users to tasks, so that I delegate work, and collaborate with my team more effectively.</td>
</tr>

<tr>
<td>US48</td>
<td>Comment on Task</td>
<td>Medium</td>
<td>As a project member, I want to be able to comment on a task, so that I can provide additional information, ask questions, and collaborate with my team more effectively.</td>
</tr>

<tr>
<td>US49</td>
<td>Leave Project</td>
<td>Medium</td>
<td>As a project member, I want to be able to leave a project, so that I can discontinue my involvement in said project.</td>
</tr>

<tr>
<td>US50</td>
<td>View Project Team</td>
<td>Medium</td>
<td>As a project member, I want to be able to view the project team, so that I can see who is working on the project and their roles.</td>
</tr>

<tr>
<td>US51</td>
<td>View Team Members Profiles</td>
<td>Medium</td>
<td>As a project member, I want to be able to view a profiles of team members, so that I can get to know my team members better and understand their roles and responsibilities.</td>
</tr>

<tr>
<td>US52</td>
<td>View Project Timeline</td>
<td>Low</td>
<td>As a project member, I want to be able to view the timeline of a project, so that I can understand and keep track of the project schedule and deadlines.</td>
</tr>

<tr>
<td>US53</td>
<td>Browse the Project Message Chat</td>
<td>Low</td>
<td>As a project member, I want to be able to browse the project message chat, so that I can view and participate in discussions related to the project.</td>
</tr>

<tr>
<td>US54</td>
<td>Post Message to Project Chat</td>
<td>Low</td>
<td>As a project member, I want to be able to post messages to the project chat, so that I can communicate with other team members and share information related to the project.</td>
</tr>

<tr>
<td>US55</td>
<td>Edit Post</td>
<td>Low</td>
<td>As a project member who has posted before, I want to be able to edit a post I've made, so that I can correct any mistakes or update the information in my post.</td>
</tr>

<tr>
<td>US56</td>
<td>Delete Post</td>
<td>Low</td>
<td>As a project member who has posted before, I want to be able to delete a post I’ve made, so that I can remove any outdated or incorrect information from the chat.</td>
</tr>

<tr>
<td>US57</td>
<td>Delete Own Comments</td>
<td>Low</td>
<td>As a project member who has commented before, I want to be able to delete the comments I’ve made, so that I can correct my mistakes or avoid misunderstandings.</td>
</tr>

<tr>
<td>US58</td>
<td>Search Projects</td>
<td>Low</td>
<td>As a project member, I want to be able to search for projects, so that I can easily find the project I’m looking for.</td>
</tr>

<tr>
<td>US59</td>
<td>Checklist</td>
<td>Low</td>
<td>As a project member, I want to have a checklist, so that I can keep track of my tasks and progress.</td>
</tr>

<tr>
<td>US60</td>
<td>Filter Tasks</td>
<td>Low</td>
<td>As a project member, I want to be able to filter tasks, so that I can focus on the most relevant or urgent tasks for me.</td>
</tr>

<tr>
<td>US61</td>
<td>Filter Tasks by priority</td>
<td>Low</td>
<td>As a project member, I want to filter tasks by priority, so that I can prioritize the most important or urgent tasks for me and my project.</td>
</tr>

<tr>
<td>US62</td>
<td>Delete Task</td>
<td>Low</td>
<td>As a project member, I want to have the ability to delete a task I’ve made, so that I can remove unnecessary or outdated tasks from my project.</td>
</tr>

<tr>
<td>US63</td>
<td>Media On Posts</td>
<td>Low</td>
<td>As a project member, I want the ability to attach photos and videos to posts, so that I can share visual information or feedback with other project members.</td>
</tr>

<tr>
<td>US64</td>
<td>Files On Posts</td>
<td>Low</td>
<td>As a project member, I want to have the ability to attach files to a post, so that I can share documents or resources with other project members. </td>
</tr>

<tr>
<td>US65</td>
<td>Dates On Posts</td>
<td>Low</td>
<td>As a project member, I want to be able to check the date of a post, so that I can keep track of the progress of the project.</td>
</tr>

<tr>
<td>US66</td>
<td>Dates On Comments</td>
<td>Low</td>
<td>As a project member, I want to be able to see when a comment was made, so that I can keep track of the progress of the project.</td>
</tr>

<tr>
<td>US67</td>
<td>Backboard</td>
<td>Low</td>
<td>As a project member, I want to have access to a project backboard, so that I can more easily see what tasks have been done and are yet to be done.</td>
</tr>

<tr>
<td>US68</td>
<td>Backboard Timeline</td>
<td>Low</td>
<td>As a project member, I want to have a timeline in the project backboard, so that I can visualize the milestones, deadlines, and dependencies of the project tasks in a more iteractive manner.</td>
</tr>

<tr>
<td>US69</td>
<td>Coordinator Notification</td>
<td>Low</td>
<td>As a project member, I want to receive a notification in case I’m promoted to a coordinator, so that I keep myself informed about my current status on the project.</td>
</tr>

<tr>
<td>US70</td>
<td>Notification of Completed Task in Participating Task</td>
<td>Low</td>
<td>As a project member, I want to receive a notification when a task I participate in gets completed, so that I can stay up-to-date with the progress of the project and adjust my plans if needed.</td>
</tr>

<tr>
<td>US71</td>
<td>Task Assignment Notification</td>
<td>Low</td>
<td>As a project member, I want to receive a notification whenever I get assigned a task, so that I can stay informed about my responsibilities and adjust my plans acordingly.</td>
</tr>

<tr>
<td>US72</td>
<td>Change Coordinator Notification</td>
<td>Low</td>
<td>As a project member, I want to receive a notification when there is a change in project coordinator, so that I can stay informed about the new point of contact for the project.</td>
</tr>


</table>


<p style="text-align: center"> Table 6: Project Member User Stories


#### 2.5. Project Coordinator

<table>
<tr>

<td>

**Identifier**
</td>
<td>

**Name**
</td>
<td>

**Priority**
</td>
<td>

**Description**
</td>
</tr>

<tr>
<td>US73</td>
<td>Add User to Project</td>
<td>High</td>
<td>As a project coordinator, I want to be able to add an user to a project, so that I delegate work to new team members.</td>
</tr>

<tr>
<td>US74</td>
<td>Assign New Coordinator</td>
<td>Medium</td>
<td>As a project coordinator, I want to be able to assign new coordinators, so that other members are also able to delegate tasks and responsibilities to other team members.</td>
</tr>

<tr>
<td>US75</td>
<td>Edit Project Details</td>
<td>Medium</td>
<td>As a project coordinator, I want to be able to edit project details, so that I can keep the project information up-to-date and accurate.</td>
</tr>

<tr>
<td>US76</td>
<td>Assign Task to Member</td>
<td>Medium</td>
<td>As a project coordinator, I want to be able to assign tasks to members, so that I can delegate work and ensure that the project is moving forward efficiently.</td>
</tr>

<tr>
<td>US77</td>
<td>Remove Project Member</td>
<td>Medium</td>
<td>As a project coordinator, I need to be able to remove project members, so that I can manage the project team effectively.</td>
</tr>

<tr>
<td>US78</td>
<td>Archive Project</td>
<td>Medium</td>
<td>As a project coordinator, I want to be able to archive a project, so that I can keep track of completed projects and their details.</td>
</tr>

<tr>
<td>US79</td>
<td>Notification of Completed Task in Managed Project</td>
<td>Medium</td>
<td>As a project coordinator, I want to receive a notification when a task, belonging to a project I manage, gets completed, so that I can stay up-to-date with the progress of the project and take necessary actions if needed.</td>
</tr>

<tr>
<td>US80</td>
<td>Notification of Accepted Invitation to Project</td>
<td>Medium</td>
<td>As a project coordinator, I want to receive a notification when an invitation to the project has been accepted, so that I can keep track of new members joining the project and delegate work as needed.</td>
</tr>

<tr>
<td>US81</td>
<td>Manage Members Permissions</td>
<td>Low</td>
<td>As a project coordinator, I want to be able to manage members’ permissions, so that I can control who has access to the project and what they can do.</td>
</tr>

<tr>
<td>US82</td>
<td>Invite to Project by Email</td>
<td>Low</td>
<td>As a project coordinator, I want to be able to invite members to the project by email, so that I can easily add new members to the project and keep them informed about project updates.
</td>
</tr>

<tr>
<td>US83</td>
<td>View Project Statistics</td>
<td>Low</td>
<td>As a project coordinator, I want to be able to look at the statistics of a project, so that I can keep track of its progress.</td>
</tr>

<tr>
<td>US84</td>
<td>Delete Comments</td>
<td>Low</td>
<td>As a project coordinator, I want to have the ability to delete others’ comments, so that I can maintain the quality and relevance of the project discussion.</td>
</tr>

<tr>
<td>US85</td>
<td>Remove Tasks</td>
<td>Low</td>
<td>As a project coordinator, I want to have the ability to remove any task on the project, so that I can ensure the project is up to date and aligned with the project goals and scope.</td>
</tr>

<tr>
<td>US86</td>
<td>Step Down</td>
<td>Low</td>
<td>As a project coordinator, I want to be able to step down as a coordinator, so that I can transfer the responsibility and authority of managing the project to another qualified member.</td>
</tr>

<tr>
<td>US87</td>
<td>Coordinator Backboard</td>
<td>Low</td>
<td>As a project coordinator, I want to have access to a project backboard, so that I can assign tasks and check the progess of the project more easily.</td>
</tr>

<tr>
<td>US88</td>
<td>Manage Invites</td>
<td>Low</td>
<td>As a project coordinator, I want to be able to manage the invitations I’ve sent, so that I can see who has accepted, declined, or ignored my invitations and take appropriate actions accordingly.</td>
</tr>

<tr>
<td>US89</td>
<td>Remove Invites</td>
<td>Low</td>
<td>As a project coordinator, I want to have the ability to remove invitations I’ve sent, so that I can cancel or modify the invitations if I made a mistake or changed my mind.</td>
</tr>

</table>

<p style="text-align: center"> Table 5: Project Coordinator User Stories

### 3. Supplementary Requirements

This section contains business rules, technical requirements and other non-functional requirements on the project.

#### 3.1. Business rules

<table>
<tr>

<td>

**Identifier**
</td>
<td>

**Name**
</td>
<td>

**Description**
</td>
</tr>

<tr>
<td>BR1</td>
<td>Media Types</td>
<td>The available media types are images in 'PNG', 'JPG' and 'JPEG', videos in 'MP4' and files  'TXT' and 'PDF'.</td>
</tr>

<tr>
<td>BR2</td>
<td>Dates</td>
<td>The date of each post and comment must always be less or equal to the current date.</td>
</tr>

<tr>
<td>BR3</td>
<td>Profiles</td>
<td>Private profiles are only visible to administrators and followers.</td>
</tr>

<tr>
<td>BR4</td>
<td>Deleted User</td>
<td>The history of the user(projects, tasks and others) must be maintained when the user is deleted to preserve information.</td>
</tr>

<tr>
<td>BR5</td>
<td>Coordinator</td>
<td>If a user is a project coordinator, he can´t leave the project, he must first demote to project member.</td>
</tr>

<tr>
<td>BR6</td>
<td>Demote from Coordinator</td>
<td>If a user is the only project coordinator, he can´t step down to project member without first promoting a member to coordinator.</td>
</tr>

<tr>
<td>BR7</td>
<td>Banned/Deleted Coordinator</td>
<td>If there is a project with only one coordinator and he gets banned or deletes his account, there is a random member that will be promoted to coordinator.</td>
</tr>

<tr>
<td>BR8</td>
<td>Task Commenting Privileges</td>
<td>Any project member, whether they have created a task or not, or have been assigned to it, is allowed to comment on that task.</td>
</tr>

<tr>
<td>BR9</td>
<td>Administrator Account</td>
<td>Administrator accounts are independent of the user accounts, i.e. they cannot create or participate in projects.</td>
</tr>



</table>

<p style="text-align: center"> Table 7: TeamUp Business Rules 

#### 3.2. Technical requirements

<table>
<tr>
<td>

**Identifier**
</td>
<td>

**Name**
</td>
<td>

**Description**
</td>
</tr>
<tr>

<td>TR01</td>
<td>Availability</td>
<td>The system must be available 99 percent of the time in each 24-hour period.</td>
</tr>

<tr>
<td>TR02</td>
<td>Accessibility</td>
<td>The system must ensure that everyone can access the pages, regardless of whether they have any handicap or not, or the web browser they use.</td>
</tr>
<tr>
<td>

**TR03**
</td>
<td>

**Usability**
</td>
<td>

**The system should prioritize simplicity and ease of use. The TeamUp system should offer an intuitive learning curve, enabling project members to optimize their time utilization effectively.**
</td>
</tr>

<tr>
<td>TR04</td>
<td>Performance</td>
<td>The system should deliver responsive performance, ensuring that users' interactions with the product are not hindered by slow response times.</td>
</tr>

<tr>
<td>TR05</td>
<td>Web application</td>
<td>The system should be implemented as a web application using HTML, CSS, JavaScript and PHP.</td>
</tr>
<tr>

<td>

**TR06**
</td>
<td>

**Portability**
</td>
<td>

**The server-side system should exhibit cross-platform compatibility, catering to various platforms such as Linux and Mac OS. Given its role as a project management application, the TeamUp system should be inherently platform-agnostic, ensuring a seamless user experience across all environments.**
</td>
</tr>
<tr>

<td>TR07</td>
<td>Database</td>
<td>The system should store data in a reliable and non-redundant database.</td>
</tr>
<tr>
<td>

**TR08**
</td>
<td>

**Security**
</td>
<td>

**The system shall enforce stringent security measures to safeguard information from unauthorized access, thereby guaranteeing the confidentiality of project-related data, accessible solely to authorized project members.**
</td>
</tr>
<tr>
<td>TR09</td>
<td>Robustness</td>
<td>The system must be prepared to handle and continue operating when runtime errors occur.</td>
</tr>
<tr>
<td>TR10</td>
<td>Scalability</td>
<td>The system must be prepared to deal with the growth in the number of users, and the number os projects to be stored.</td>
</tr>
<tr>
<td>TR11</td>
<td>Ethics</td>
<td>The system must respect the ethical principles in software development (for example, personal user details, or usage data, should not be collected nor shared without full acknowledgement and authorization from its owner).</td>
</tr>
</table>

<p style="text-align: center"> Table 8: TeamUp Technical Requirements 

The most critical technical requirements chosen were:
- Usability: Given its role as a project management system, it is imperative that the system offers a user-friendly and intuitive interface.
- Portability: As a project management system, it is essential that it demonstrates compatibility across various operating systems.
- Security: Ensuring data integrity is of utmost importance, as the system will handle sensitive project information. Robust security measures must be in place to prevent unauthorized access to project data.

#### 3.3. Restrictions

<table>
<tr>

<td>

**Identifier**
</td>
<td>

**Name**
</td>
<td>

**Description**
</td>
</tr>

<tr>
<td>R01</td>
<td>Deadline</td>
<td>The system needs to be operational by the semester's end</td>
</tr>

<tr>
<td>R02</td>
<td>Database</td>
<td>The database management system used should be PostgreSQL</td>
</tr>

<tr>
<td>R03</td>
<td>Server Language</td>
<td>The programming language used on the server should be PHP</td>
</tr>

<tr>
<td>R04</td>
<td>Virtualizition environment</td>
<td>The virtualization enviroment should be Docker</td>
</tr>

<tr>
<td>R05</td>
<td>Framework</td>
<td>The server web framework should be Laravel</td>
</tr>

<tr>
<td>R06</td>
<td>Web Server</td>
<td>The web server should be NGINX</td>
</tr>

<tr>
<td>R07</td>
<td>Client Languages</td>
<td>The client languages should be HTML, CSS and JavaScript</td>
</tr>


</table>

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

9. Menu with each "area" of the project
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