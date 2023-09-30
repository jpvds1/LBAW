# ER: Requirements Specification Component

> Project vision.

## A1: TeamUP

> Goals, business context and environment.  
> Motivation.  
> Main features.  
> User profiles.


---


## A2: Actors and User stories

> Brief presentation of the artifact goals.


### 1. Actors

> Diagram identifying actors and their relationships.  
> Table identifying actors, including a brief description.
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

#### Table 1: TeamUp actors description

</center>


### 2. User Stories

> User stories organized by actor.  
> For each actor, a table containing a line for each user story, and for each user story: an identifier, a name, a priority, and a description (following the recommended pattern).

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
<td>Nome</td>
<td>High</td>
<td>Description cisasasdasmodna asdjinasd asdjn</td>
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
<td>US1</td>
<td>Nome</td>
<td>High</td>
<td>Description cisasasdasmodna asdjinasd asdjn</td>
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
<td>US1</td>
<td>Nome</td>
<td>High</td>
<td>Description cisasasdasmodna asdjinasd asdjn</td>
</tr>

</table>

<p style="text-align: center"> Table 4: Authenticated User Stories

#### 2.4. Project Coordinator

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
<td>Nome</td>
<td>High</td>
<td>Description cisasasdasmodna asdjinasd asdjn</td>
</tr>

</table>

<p style="text-align: center"> Table 5: Project Coordinator User Stories

#### 2.5. Project Member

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
<td>Nome</td>
<td>High</td>
<td>Description cisasasdasmodna asdjinasd asdjn</td>
</tr>

</table>


<p style="text-align: center"> Table 6: Project Member User Stories

### 3. Supplementary Requirements

> Section including business rules, technical requirements, and restrictions.  
> For each subsection, a table containing identifiers, names, and descriptions for each requirement.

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
<td>BR</td>
<td>Nome</td>
<td>Description cisasasdasmodna asdjinasd asdjn</td>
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

---


## A3: Information Architecture

> Brief presentation of the artifact goals.
