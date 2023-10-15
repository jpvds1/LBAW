# EBD: Database Specification Component

The TeamUP is a project management website that is dedicated to simplify the way teams collaborate, plan and execute projects. Our intuitive design and powerfull features will make team management effortless as team members will be able to share information and communicate with ease while keeping track of their tasks, ensuring the workflow is as straightforward as possible. 

## A4: Conceptual Data Model

A conceptual data model is a 

### 1. Class diagram

The UML diagram represents all TeampUp classes, their attributes and domains, including the multiplicity of the relationship. 

![uml.drawio.svg](../Images/uml.drawio.svg)

### 2. Additional Business Rules
 
Restrictions and constraints:
- **BR01**. Each project must have at least 1 coordinator
- **BR01**. A user can only create tasks in a project if he is a member of that project
- **BR01**. A user can only assign tasks to other users if he is the author of that task or a coordinator of that project
- **BR01**. A user can only complete tasks if he is a member of that project
- **BR01**. A user cannot follow themselves
- **BR01**. A user cannot follow another user if he is already following that user
- **BR01**. A project coordinator is also a project member 
- **BR01**. A user can only promote another user to project coordinator if he is a project coordinator
- **BR01**. Only a project coordinator can demote themselves
- **BR01**. Only a project coordinator can remove a member from a project
- **BR01**. Only a project coordinator can archive a project
- **BR01**. Only a project coordinator can change the description of a project
- **BR01**. Only a project coordinator can add a member to a project

---


## A5: Relational Schema, validation and schema refinement

This part contains the relational Schema obtained from analyzing the UML, showing all te information related to it.

### 1. Relational Schema
 

| Relation reference | Relation Compact Notation  |
| ------------------ | ------------------------------------------------ |
| R01                | User(idUser **PK**, username **NN UNIQUE**, email **NN UNIQUE**, password **NN**, description, date_of_entry **NN CK** date_of_entry <= today, date_of_birth **NN CK** date_of_birth <= today , image, gender , private **NN DF** false, perms **NN CK** perms IN user_perms)|
| R02                | Table_Follows(idFollow -> User **NN**, idFollowed -> User **NN**)|
| R03                | Project(idProject **PK**, name **NN**, archived **NN DF** false, category **CK** category IN list_category, description **NN** ,date_of_creation **NN CK** date_of_creation <= today)|
| R04                | Table_Team(idProject -> Project **NN**, idMember -> Project_member**NN**)|
| R04                | Logbook(idLogbook **PK**,date **NN CK** date <=today,  actions **NN CK** actions IN list_actions, idProject -> Project **NN**)|
| R04                | Post(idPost **PK**, content **NN**, date **NN CK** date <= today, media, idUser -> User **NN**, idProject -> Project **NN**)|
| R04                | Task(idTask **PK**, name **NN**, description **NN**,status **NN CK** status in list_status **DF** unfinished, date **NN CK** date <=today , priority **NN CK** priority IN list_priority, idProject -> Project , idAuthor -> User)|
| R04                | Table_Assigned(idTask-> Task **NN**, idUser -> User **NN**)|
| R04                | Comment(idComment **PK**, content **NN**, date **NN CK** date <= today , idUser -> User **NN**, idTask -> Task **NN**)|
| R04                | Direct_Message(idDirect_Message **PK**, content **NN**, date **NN CK** date <= today, read **NN DF** false, sender -> User **NN** , receiver -> User **NN**)|
| R04                | Notification(idNotification **PK**, date **NN CK** date <=today, idUser -> User **NN**, idProject -> Project **NN**, notification_type **NN CK** notification_type= 'follow request' AND idUser NOT NUll OR  notification_type= 'following' AND idUser NOT NUll OR notification_type= 'unfollow' AND idUser NOT NUll OR notification_type= 'ban' AND idProject NOT NUll OR notification_type= 'promoted' AND idProject NOT NUll OR notification_type= 'task assigned' AND idProject NOT NUll OR notification_type= 'coordinator change' AND idProject NOT NUll OR notification_type= 'completed task' AND idProject NOT NUll OR notification_type= 'accepted into project' AND idProject NOT NUll ) |



### 2. Domains

> The specification of additional domains can also be made in a compact form, using the notation:  

| Domain Name | Domain Specification           |
| ----------- | ------------------------------ |
| today	      | DATE DEFAULT CURRENT_DATE      |
| Priority    | ENUM ('High', 'Medium', 'Low') |

### 3. Schema validation

> To validate the Relational Schema obtained from the Conceptual Model, all functional dependencies are identified and the normalization of all relation schemas is accomplished. Should it be necessary, in case the scheme is not in the Boyce–Codd Normal Form (BCNF), the relational schema is refined using normalization.  

| **TABLE R01**   | User               |
| --------------  | ---                |
| **Keys**        | { id }, { email }  |
| **Functional Dependencies:** |       |
| FD0101          | id → {email, name} |
| FD0102          | email → {id, name} |
| ...             | ...                |
| **NORMAL FORM** | BCNF               |

> If necessary, description of the changes necessary to convert the schema to BCNF.  
> Justification of the BCNF.  


---


## A6: Indexes, triggers, transactions and database population

> Brief presentation of the artifact goals.

### 1. Database Workload
 
> A study of the predicted system load (database load).
> Estimate of tuples at each relation.

| **Relation reference** | **Relation Name** | **Order of magnitude**        | **Estimated growth** |
| ------------------ | ------------- | ------------------------- | -------- |
| R01                | Table1        | units|dozens|hundreds|etc | order per time |
| R02                | Table2        | units|dozens|hundreds|etc | dozens per month |
| R03                | Table3        | units|dozens|hundreds|etc | hundreds per day |
| R04                | Table4        | units|dozens|hundreds|etc | no growth |


### 2. Proposed Indices

#### 2.1. Performance Indices
 
> Indices proposed to improve performance of the identified queries.

| **Index**           | IDX01                                  |
| ---                 | ---                                    |
| **Relation**        | Relation where the index is applied    |
| **Attribute**       | Attribute where the index is applied   |
| **Type**            | B-tree, Hash, GiST or GIN              |
| **Cardinality**     | Attribute cardinality: low/medium/high |
| **Clustering**      | Clustering of the index                |
| **Justification**   | Justification for the proposed index   |
| `SQL code`                                                  ||


#### 2.2. Full-text Search Indices 

> The system being developed must provide full-text search features supported by PostgreSQL. Thus, it is necessary to specify the fields where full-text search will be available and the associated setup, namely all necessary configurations, indexes definitions and other relevant details.  

| **Index**           | IDX01                                  |
| ---                 | ---                                    |
| **Relation**        | Relation where the index is applied    |
| **Attribute**       | Attribute where the index is applied   |
| **Type**            | B-tree, Hash, GiST or GIN              |
| **Clustering**      | Clustering of the index                |
| **Justification**   | Justification for the proposed index   |
| `SQL code`                                                  ||


### 3. Triggers
 
> User-defined functions and trigger procedures that add control structures to the SQL language or perform complex computations, are identified and described to be trusted by the database server. Every kind of function (SQL functions, Stored procedures, Trigger procedures) can take base types, composite types, or combinations of these as arguments (parameters). In addition, every kind of function can return a base type or a composite type. Functions can also be defined to return sets of base or composite values.  

| **Trigger**      | TRIGGER01                              |
| ---              | ---                                    |
| **Description**  | Trigger description, including reference to the business rules involved |
| `SQL code`                                             ||

### 4. Transactions
 
> Transactions needed to assure the integrity of the data.  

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