# EBD: Database Specification Component

The TeamUP is a project management website that is dedicated to simplify the way teams collaborate, plan and execute projects. Our intuitive design and powerfull features will make team management effortless as team members will be able to share information and communicate with ease while keeping track of their tasks, ensuring the workflow is as straightforward as possible. 

## A4: Conceptual Data Model

A conceptual data model is a high-level representation of an organization's data structure, designed to capture the essential relationships, entities, and attributes without delving into specific technical details or implementation considerations.

### 1. Class diagram

The UML diagram represents all TeampUp classes, their attributes and domains, including the multiplicity of the relationship. 

<center>

![uml.drawio.svg](../Images/uml.drawio.svg)
#### Figure 7: TeamUp UML

</center>

### 2. Additional Business Rules
 
Restrictions and constraints:
- **BR10**. Each project must have at least one project coordinator
- **BR11**. A user can only create tasks in a project if he is a member of that project
- **BR12**. A user can only assign tasks to other users if he is the author of that task or a coordinator of that project
- **BR13**. A user can only complete tasks if he is a member of that project assigned to it
- **BR14**. A user cannot follow themselves
- **BR15**. A user cannot follow another user if he is already following that user
- **BR16**. A project coordinator is also a project member 
- **BR17**. A user can only promote another user to project coordinator if he is a project coordinator
- **BR18**. Only a project coordinator can demote themselves
- **BR19**. Only a project coordinator can remove a member from a project
- **BR20**. Only a project coordinator can archive a project
- **BR21**. Only a project coordinator can change the description of a project
- **BR22**. Only a project coordinator can add a member to a project

---


## A5: Relational Schema, validation and schema refinement

This part contains the relational Schema obtained from analyzing the UML, showing all te information related to it.

### 1. Relational Schema
 

| Relation reference | Relation Compact Notation  |
| ------------------ | ------------------------------------------------ |
| R01                | User(idUser **PK**, username **NN UNIQUE**, name, email **NN UNIQUE**, password **NN**, description, date_of_entry **NN CK** date_of_entry <= today, date_of_birth **NN CK** date_of_birth <= today , image, gender , private **NN DF** false, perms **NN CK** perms IN user_perms)|
| R02                | Follows(idTable_Follows, idFollow -> User **NN**, idFollowed -> User **NN**)|
| R03                | Project(idProject **PK**, name **NN**, archived **NN DF** false, category **CK** category IN list_category, description **NN** ,date_of_creation **NN CK** date_of_creation <= today)|
| R04                | Team(idTable_Team, idProject -> Project **NN**, idMember -> User**NN**)|
| R05                | Logbook(idLogbook **PK**,date **NN CK** date <=today,  actions **NN CK** actions IN list_actions, idProject -> Project **NN**)|
| R06                | Post(idPost **PK**, content **NN**, date **NN CK** date <= today, media, idAuthor -> User **NN**, idProject -> Project **NN**)|
| R07                | Task(idTask **PK**, name **NN**, description **NN**,status **NN CK** status in list_status **DF** unfinished, date **NN CK** date <=today , priority **NN CK** priority IN list_priority, idProject -> Project , idAuthor -> User **NN**)|
| R08                | Assigned(idTable_Assigned, idTask-> Task **NN**, idUser -> User **NN**)|
| R09                | Comment(idComment **PK**, content **NN**, date **NN CK** date <= today , idUser -> User **NN**, idTask -> Task **NN**)|
| R10                | Direct_Message(idDirect_Message **PK**, content **NN**, date **NN CK** date <= today, read **NN DF** false, sender -> User **NN** , receiver -> User **NN**)|
| R11                | Notification(idNotification **PK**, date **NN CK** date <=today, idNotified -> User **NN**, idProject -> Project **NN**, notification_type **NN CK** ( notification_type= 'follow request' AND idUser NOT NUll) OR  (notification_type= 'following' AND idUser NOT NUll) OR (notification_type= 'unfollow' AND idUser NOT NUll) OR (notification_type= 'ban' AND idProject NOT NUll) OR (notification_type= 'promoted' AND idProject NOT NUll) OR (notification_type= 'task assigned' AND idProject NOT NUll) OR (notification_type= 'coordinator change' AND idProject NOT NUll) OR (notification_type= 'completed task' AND idProject NOT NUll) OR (notification_type= 'accepted into project' AND idProject NOT NUll) ) |
| R12               | Report(idReport **PK**, reason **NN**, date **NN CK** date <= today, idReporter->User **NN**, idAdmin-> User,  report_type **NN CK** (report_type = 'user' AND idReported->User NOT NULL ) OR (report_type = 'project' and idProject-> Project NOT NULL ))|

<p style="text-align: center"> Table 10: TeamUp Relational Schema

where:
- **NN** - NOT NULL
- **CK** - CHECK
- **DF** -  DEFAULT
- **PK** - PRIMARY KEY


### 2. Domains

This part contains information about our domains.

| Domain Name | Domain Specification |
| ----------- | ------------------------------ |
| today	      | DATE DEFAULT CURRENT_DATE      |
| perms       |ENUM('Authenticated', 'Project_member', 'Project_coordinator', 'Admin') |
|list_priority| ENUM ('High', 'Medium', 'Low')|
|list_category| ENUM('business', 'product development', 'service development', 'research', 'management', 'not defined')|
| list_actions| ENUM('create task', 'assign task','complete task', 'delete task', 'add member', 'remove member', 'promote member', 'demote Project_coordinator', 'change description', 'archive') |
| list_status | ENUM('unfinished' , 'on progress' , 'idle', 'finished')|

<p style="text-align: center"> Table 11: TeamUp Domains

### 3. Schema validation

Here are all functional dependencies separated by each class, identified and normalized.  

| **TABLE R01**   | User               |
| --------------  | ---                |
| **Keys**        | { idUser }             |
| **Functional Dependencies:** |       |
| FD0101          | idUser → {username, name, email, password, description, date_of_entry, date_of_birth, image, gender, private, perms}|
| **NORMAL FORM** | BCNF               |

<p style="text-align: center"> Table 11: User Schema Validation

| **TABLE R02**   | Follows      |
| --------------  | ---                |
| **Keys**        | {idTable_Follows}  |
| **Functional Dependencies:** |       |
| FD0201          | idTable_Follows → {idFollow , idFollowed}|
| **NORMAL FORM** | BCNF               |

<p style="text-align: center"> Table 12: Table_Follows Schema Validation


| **TABLE R03**   | Project            |
| --------------  | ---                |
| **Keys**        | { idProject }      |
| **Functional Dependencies:** |       |
| FD0301          | idProject → {name, archived, category, date_of_creation} |
| **NORMAL FORM** | BCNF               |

<p style="text-align: center"> Table 13: Project Schema Validation


| **TABLE R04**   | Team         |
| --------------  | ---                |
| **Keys**        | {idTable_Team }    |
| **Functional Dependencies:** |       |
| FD0401          | idTable_Team → { idProject ,  idMember }|
| **NORMAL FORM** | BCNF               |

<p style="text-align: center"> Table 14: Table_Team Schema Validation


| **TABLE R05**   | Logbook            |
| --------------  | ---                |
| **Keys**        | { idLogbook } |
| **Functional Dependencies:** |       |
| FD0501          | idLogbook → {date, actions, idProject} |
| **NORMAL FORM** | BCNF               |

<p style="text-align: center"> Table 15: Logbook Schema Validation


| **TABLE R06**   | Post               |
| --------------  | ---                |
| **Keys**        | { idPost }  |
| **Functional Dependencies:** |       |
| FD0601          | idPost → {content, date, media, idAuthor, idProject} |
| **NORMAL FORM** | BCNF               |

<p style="text-align: center"> Table 16: Post Schema Validation


| **TABLE R07**   | Task               |
| --------------  | ---                |
| **Keys**        | { idTask }  |
| **Functional Dependencies:** |       |
| FD0701          | idTask → {name, description, status, date, priority, idProject, idAuthor} |
| **NORMAL FORM** | BCNF               |

<p style="text-align: center"> Table 17: Task Schema Validation


| **TABLE R08**   | Assigned     |
| --------------  | ---                |
| **Keys**        | {idTable_Assigned} |
| **Functional Dependencies:** |       |
| FD0801          | idTable_Assigned → { idTask ,  idUser } |
| **NORMAL FORM** | BCNF               |

<p style="text-align: center"> Table 18: Table_Assigned Schema Validation


| **TABLE R09**   | Comment            |
| --------------  | ---                |
| **Keys**        | { idComment }  |
| **Functional Dependencies:** |       |
| FD0901          | idComment → {content, date, idUser, idTask} |
| **NORMAL FORM** | BCNF               |

<p style="text-align: center"> Table 19: Comment Schema Validation


| **TABLE R10**   | Direct_Message     |
| --------------  | ---                |
| **Keys**        | { idDirect_Message }  |
| **Functional Dependencies:** |       |
| FD1001          | idDirect_Message → {content, date, read, sender, receiver} |
| **NORMAL FORM** | BCNF               |

<p style="text-align: center"> Table 20: Direct_Message Schema Validation


| **TABLE R11**   | Notification       |
| --------------  | ---                |
| **Keys**        | { idNotification }  |
| **Functional Dependencies:** |       |
| FD1101          | idNotification → {date, idNotified, idProject, notification_type} |
| **NORMAL FORM** | BCNF               |

<p style="text-align: center"> Table 21: Notification Schema Validation

| **TABLE R12**   | Report               |
| --------------  | ---                |
| **Keys**        | { idReport }  |
| **Functional Dependencies:** |       |
| FD1201          | idReport → {reason, date, idReporter, idAdmin, report_type} |
| **NORMAL FORM** | BCNF               |

<p style="text-align: center"> Table 22: Report Schema Validation



Because all relationships are in BCNF there is no need to normalize it further.


---


## A6: Indexes, triggers, transactions and database population

This artifact has the database's physical schema, indexes, triggers, and user-defined functions, along with data integrity rules. It also outlines transactions with specified isolation levels to ensure data integrity during concurrent access.


### 1. Database Workload

Understanding the application's workload and performance goals is essential for effective database design, including estimating tuple counts and growth for each relation.

| **Relation reference** | **Relation Name** | **Order of magnitude** | **Estimated growth** |
| ------------------ | ------------- | ------------------------- | -------- |
| R01                | User          | 10k | 100 per day |
| R02                | Follows       | 10k | 100 per day |
| R03                | Project       | 5k | 5 per day |
| R04                | Team          | 5k | 5 per day |
| R05                | Logbook       | 1k | 1k per day |
| R06                | Post          | 20k | 20 per day|
| R07                | Task          | 5k | 10 per day |
| R08                | Assigned      | 5k | 5 per day |
| R09                | Comment       | 1k | 5 per day |
| R10                | Direct_Message| 20k |20 per day |
| R11                | Notification  | 1k | 1k per day |
| R12                | Report        | 500 | 1 per day |


### 2. Proposed Indices

Indexes are tools in a database that help retrieve information faster and improve the efficiency of join operations. However, while they make queries and joins faster, they also introduce additional work for the database when updating or deleting data, which is why it's essential to use them thoughtfully and sparingly.


#### 2.1. Performance Indices
 
This artifact delves into the application of performance indexes, with a focus on optimizing select query speed by proposing up to three impactful indexes for frequently used, data-intensive queries and analyzing their effects on execution plans.


| **Index**           | IDX01                                  |
| ---                 | ---                                    |
| **Relation**        | Notifications    |
| **Attribute**       | idnotified   |
| **Type**            | B-tree             |
| **Cardinality**     | medium     |
| **Clustering**      | yes               |
| **Justification**   | The table 'notification' will be frequently utilized for notifications regarding other users and projects, and since it contains numerous pre-defined types that are unlikely to change, we have opted to apply clustering after ordering it with a B-tree.|
| `CREATE INDEX idx_user_notifications on User_Table USING btree(idNotified); CLUSTER Notification_Table USING idx_user_notifications`||


<!--REVER INDICE 2 E 3????-->

| **Index**           | IDX02                                  |
| ---                 | ---                                    |
| **Relation**        | Task        |
| **Attribute**       | idAuthor    |
| **Type**            | hash        |
| **Cardinality**     | medium      |
| **Clustering**      | no          |
| **Justification**   |In all projects, there are numerous tasks, which will result in a sizable table. Each task is associated with an author, frequently a subject of search. Given the low to nonexistent update frequency and medium cardinality, a hash table is a suitable choice.|
| `CREATE INDEX author_id_task ON Task_Table USING hash(idAuthor);`                                                  ||

| **Index**           | IDX03                                  |
| ---                 | ---                                    |
| **Relation**        | Post        |
| **Attribute**       | idAuthor    |
| **Type**            | hash        |
| **Cardinality**     | medium      |
| **Clustering**      | no          |
| **Justification**   | In each project, there exists a "Post" page where users submit their posts. It's common to search for the user responsible for each post by precisely matching user ids. Given the infrequent updates and medium cardinality of this scenario, a hash table is a suitable choice. |
| `CREATE INDEX user_id_post ON Post_Table USING hash(idAuthor);`                                                  ||


#### 2.2. Full-text Search Indices 

As per the project specifications, we have developed Full-Text Search (FTS) indexes to enhance text search performance. These indexes have been created on tables and attributes that are expected to be frequently queried and can be located in the following tables: 

| **Index**           | IDX04                                  |
| ---                 | ---                                    |
| **Relation**        | User    |
| **Attribute**       | username, name, email   |
| **Type**            | GIN              |
| **Clustering**      | no               |
| **Justification**   | To provide full-text search feautures for locating users based on matching their name, username or email. We utilize a GIN index type, as the indexed fields are not expected to change frequently. |
| `SQL code`                                                  ||


| **Index**           | IDX05                                  |
| ---                 | ---                                    |
| **Relation**        | Project    |
| **Attribute**       | name, description   |
| **Type**            | GIN              |
| **Clustering**      | no    |
| **Justification**   | To provide full-text search feautures for locating projects based on matching their name or description.We utilize a GIN index type, as the indexed fields are not expected to change frequently.   |
| `SQL code`                                                  ||

<!--FTS for tasks ad posts? -->
| **Index**           | IDX06                                  |
| ---                 | ---                                    |
| **Relation**        | Relation where the index is applied    |
| **Attribute**       | Attribute where the index is applied   |
| **Type**            | B-tree, Hash, GiST or GIN              |
| **Clustering**      | Clustering of the index                |
| **Justification**   | Justification for the proposed index   |
| `SQL code`                                                  ||


### 3. Triggers

This part outlines the essential role of triggers and user-defined functions in enforcing integrity rules and automating tasks based on database changes, emphasizing their significance in maintaining data integrity and up-to-date full-text indexes. 

| **Trigger**      | TRIGGER01                              |
| ---              | ---                                    |
| **Description**  | Trigger description, including reference to the business rules involved |
| `SQL code`                                             ||

### 4. Transactions
 
The provided statements all describe the role of transactions in maintaining data integrity when multiple operations are involved.

| SQL Reference   | Transaction Name                    |
| --------------- | ----------------------------------- |
| Justification   | Justification for the transaction.  |
| Isolation level | Isolation level of the transaction. |
| `Complete SQL Code`                                   ||


## Annex A. SQL Code

> The database scripts are included in this annex to the EBD component.
> 
> The database creation script and the population script should be presented as separate elements.
> The creation script includes the code necessary to build (and rebuild) the database.
> The population script includes an amount of tuples suitable for testing and with plausible values for the fields of the database.
>
> The complete code of each script must be included in the group's git repository and links added here.

### A.1. Database schema

> The complete database creation must be included here and also as a script in the repository.

### A.2. Database population

> Only a sample of the database population script may be included here, e.g. the first 10 lines. The full script must be available in the repository.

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