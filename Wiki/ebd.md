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
- **BR13**. A user can only change the status of a task if he is assigned to it
- **BR14**. A user cannot follow themselves
- **BR15**. A user cannot follow another user if he is already following that user
- **BR16**. A project coordinator is also a project member 
- **BR17**. A user can only promote another user to project coordinator if he is a project coordinator
- **BR18**. Only a project coordinator can change the project details
- **BR19**. A member of a project can only comment on a task if he is assigned to it
- **BR20**. A user cannot post in a project if he is not a member of that project
- **BR21**. A user cannot create a task in a project if he is not a member of that project
- **BR22**. Only a coordinator of a project can delete the project
- **BR23**. A user can only delete a task if he is the author of that task or a coordinator of that project

---


## A5: Relational Schema, validation and schema refinement

This part contains the relational Schema obtained from analyzing the UML, showing all te information related to it.

### 1. Relational Schema
 

| Relation reference | Relation Compact Notation  |
| ------------------ | ------------------------------------------------ |
| R01                | User(idUser **PK**, username **NN UNIQUE**, name, email **NN UNIQUE**, password **NN**, description, date_of_entry **NN CK** date_of_entry <= today, date_of_birth **NN CK** date_of_birth <= today , image, gender , private **NN DF** false, admin **NN DF**  false)|
| R02                | Follows(idTable_Follows, idFollow -> User **NN**, idFollowed -> User **NN**)|
| R03                | Project(idProject **PK**, name **NN**, archived **NN DF** false, category **CK** category IN list_category, description **NN** ,date_of_creation **NN CK** date_of_creation <= today, idAuthor -> User **NN**)|
| R04                | Membership(idMembership **PK**, idProject -> Project **NN**, idMember -> User **NN**, is_coordinator **DF** false)|
| R05                | Logbook(idLogbook **PK**,date **NN CK** date <=today,  actions **NN CK** actions IN list_actions, idProject -> Project **NN**)|
| R06                | Post(idPost **PK**, content **NN**, date **NN CK** date <= today, media, idAuthor -> User **NN**, idProject -> Project **NN**)|
| R07                | Task(idTask **PK**, name **NN**, description **NN**,status **NN CK** status in list_status **DF** unfinished, date **NN CK** date <=today , priority **NN CK** priority IN list_priority, idProject -> Project **NN** , idAuthor -> User **NN**)|
| R08                | Assigned(idTable_Assigned **PK**, idTask-> Task **NN**, idUser -> User **NN**)|
| R09                | Comment(idComment **PK**, content **NN**, date **NN CK** date <= today , idUser -> User **NN**, idTask -> Task **NN**)|
| R10                | Direct_Message(idDirect_Message **PK**, content **NN**, date **NN CK** date <= today, read **NN DF** false, sender -> User **NN** , receiver -> User **NN**)|
| R11                | Notification(idNotification **PK**, date **NN CK** date <=today, idNotified -> User **NN**, idProject -> Project, idUser -> User, notification_type **NN CK** ( notification_type= 'follow request' AND idUser NOT NUll) OR  (notification_type= 'following' AND idUser NOT NUll) OR (notification_type= 'unfollow' AND idUser NOT NUll) OR (notification_type= 'ban' AND idProject NOT NUll) OR (notification_type= 'promoted' AND idProject NOT NUll) OR (notification_type= 'task assigned' AND idProject NOT NUll) OR (notification_type= 'coordinator change' AND idProject NOT NUll) OR (notification_type= 'completed task' AND idProject NOT NUll) OR (notification_type= 'accepted into project' AND idProject NOT NUll) ) |
| R12               | Report(idReport **PK**, reason **NN**, date **NN CK** date <= today, idReporter->User **NN**, idAdmin-> User **NN**,  report_type **NN CK** (report_type = 'user' AND idReported->User NOT NULL ) OR (report_type = 'project' and idProject-> Project NOT NULL ))|
| R13                | Blocked(idBlocked -> User **PK**)|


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
| FD0101          | idUser → {username, name, email, password, description, date_of_entry, date_of_birth, image, gender, private, admin}|
| **NORMAL FORM** | BCNF               |

<p style="text-align: center"> Table 11: User Schema Validation

| **TABLE R02**   | Follows      |
| --------------  | ---                |
| **Keys**        | {idTable_Follows}  |
| **Functional Dependencies:** |       |
| FD0201          | idTable_Follows → {idFollow , idFollowed}|
| **NORMAL FORM** | BCNF               |

<p style="text-align: center"> Table 12: Follows Schema Validation


| **TABLE R03**   | Project            |
| --------------  | ---                |
| **Keys**        | { idProject }      |
| **Functional Dependencies:** |       |
| FD0301          | idProject → {name, archived, category, description, date_of_creation, idAuthor} |
| **NORMAL FORM** | BCNF               |

<p style="text-align: center"> Table 13: Project Schema Validation


| **TABLE R04**   | Membership         |
| --------------  | ---                |
| **Keys**        | {idMembership }    |
| **Functional Dependencies:** |       |
| FD0401          | idMembership → { idProject ,  idMember, is_coordinator }|
| **NORMAL FORM** | BCNF               |

<p style="text-align: center"> Table 14: Membership Schema Validation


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

<p style="text-align: center"> Table 18: Assigned Schema Validation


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
| FD1101          | idNotification → {date, idNotified, idProject, idUser notification_type} |
| **NORMAL FORM** | BCNF               |

<p style="text-align: center"> Table 21: Notification Schema Validation

| **TABLE R12**   | Report               |
| --------------  | ---                |
| **Keys**        | { idReport }  |
| **Functional Dependencies:** |       |
| FD1201          | idReport → {reason, date, report_type, idReporter, idAdmin, idProject, idUser} |
| **NORMAL FORM** | BCNF               |

<p style="text-align: center"> Table 22: Report Schema Validation

| **TABLE R13**   | Blocked               |
| --------------  | ---                |
| **Keys**        | { idBlocked }  |
| **Functional Dependencies:** |    none|
| **NORMAL FORM** | BCNF               |

<p style="text-align: center"> Table 23: Blocked Schema Validation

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
| R10                | Direct_Message| 20k |10 per day |
| R11                | Notification  | 1k | 1k per day |
| R12                | Report        | 500 | 1 per day |
 
<p style="text-align: center"> Table 24: TeamUp Database Workload

### 2. Proposed Indices

Indexes are tools in a database that help retrieve information faster and improve the efficiency of join operations. However, while they make queries and joins faster, they also introduce additional work for the database when updating or deleting data, which is why it's essential to use them thoughtfully and sparingly.


#### 2.1. Performance Indices
 
This artifact delves into the application of performance indexes, with a focus on optimizing select query speed by proposing up to three impactful indexes for frequently used, data-intensive queries and analyzing their effects on execution plans.


| **Index**           | IDX01                                  |
| ---                 | ---                                    |
| **Relation**        | Notifications    |
| **Attribute**       | idnotified   |
| **Type**            | Hash            |
| **Cardinality**     | medium     |
| **Clustering**      | no               |
| **Justification**   | The table 'notification' will be frequently utilized for notifications regarding other users and projects. Because of this it will be updated frquently so we decided not to use a B-tree |
| `SQL code` |`CREATE INDEX idx_user_notifications ON User_Table USING hash(idNotified);`|

<p style="text-allign: center"> Table 25: Notified User Index

| **Index**           | IDX02                                  |
| ---                 | ---                                    |
| **Relation**        | Task        |
| **Attribute**       | idAuthor    |
| **Type**            | hash        |
| **Cardinality**     | medium      |
| **Clustering**      | no          |
| **Justification**   |In all projects, there are numerous tasks, which will result in a sizable table. Each task is associated with an author, frequently a subject of search. Given the low to nonexistent update frequency and medium cardinality, a hash table is a suitable choice.|
|    `SQL code`                                  |`CREATE INDEX idx_authorID_task ON Task_Table USING hash(idAuthor);` |

<p style="text-allign: center"> Table 26: Task Author Index

| **Index**           | IDX03                                  |
| ---                 | ---                                    |
| **Relation**        | Post        |
| **Attribute**       | idAuthor    |
| **Type**            | hash        |
| **Cardinality**     | medium      |
| **Clustering**      | no          |
| **Justification**   | In each project, there exists a "Post" page where users submit their posts. It's common to search for the user responsible for each post by precisely matching user ids. Given the infrequent updates and medium cardinality of this scenario, a hash table is a suitable choice. |
| `SQL code`                                                  |`CREATE INDEX idx_userID_post ON Post_Table USING hash(idAuthor);` |

<p style="text-allign: center"> Table 27: Post Author Index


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
```sql
ALTER TABLE User_Table
ADD COLUMN tsvectors TSVECTOR;

CREATE FUNCTION user_FTS() RETURNS TRIGGER AS $$
BEGIN
   IF TG_OP = 'INSERT' THEN
       NEW.tsvectors = (
           setweight(to_tsvector('simple', NEW.username), 'A') ||
           setweight(to_tsvector('simple', NEW.name), 'B') ||
           setweight(to_tsvector('simple', NEW.email), 'C')
       );
   END IF;
   IF TG_OP = 'UPDATE' THEN
       IF (NEW.username <> OLD.username OR NEW.name <> OLD.name OR NEW.email <> OLD.email) THEN
           NEW.tsvectors = (
               setweight(to_tsvector('simple', NEW.username), 'A') ||
               setweight(to_tsvector('simple', NEW.name), 'B') || 
               setweight(to_tsvector('simple', NEW.email), 'C')
           );
       END IF;
   END IF;
   RETURN NEW;
END $$
LANGUAGE plpgsql;

CREATE TRIGGER user_FTS
BEFORE INSERT OR UPDATE ON User_Table
EXECUTE PROCEDURE user_FTS();

CREATE INDEX user_FTS ON User_Table USING GIN(tsvectors);
```

<p style="text-align: center"> Table 28: User FTS Index with code

| **Index**           | IDX05                                  |
| ---                 | ---                                    |
| **Relation**        | Project    |
| **Attribute**       | name, description   |
| **Type**            | GIN              |
| **Clustering**      | no    |
| **Justification**   | To provide full-text search feautures for locating projects based on matching their name or description.We utilize a GIN index type, as the indexed fields are not expected to change frequently.   |
| `SQL code`                                                  ||
```sql
ALTER TABLE Project_Table
ADD COLUMN tsvectors TSVECTOR;

CREATE FUNCTION project_FTS() RETURNS TRIGGER AS $$
BEGIN
   IF TG_OP = 'INSERT' THEN
       NEW.tsvectors = (
           setweight(to_tsvector('simple', NEW.name), 'A') ||
           setweight(to_tsvector('simple', NEW.description), 'B')
       );
   END IF;
   IF TG_OP = 'UPDATE' THEN
       IF (NEW.name <> OLD.name OR NEW.description <> OLD.description) THEN
           NEW.tsvectors = (
               setweight(to_tsvector('simple', NEW.name), 'A') ||
               setweight(to_tsvector('simple', NEW.description), 'B')
           );
       END IF;
   END IF;
   RETURN NEW;
END $$
LANGUAGE plpgsql;

CREATE TRIGGER project_FTS
BEFORE INSERT OR UPDATE ON Project_Table
EXECUTE PROCEDURE project_FTS();

CREATE INDEX project_FTS ON Project_Table USING GIN(tsvectors);
```

<p style="text-align: center"> Table 29: Project FTS Index with code

| **Index**           | IDX06                                  |
| ---                 | ---                                    |
| **Relation**        | Post    |
| **Attribute**       | content, date   |
| **Type**            | GIN              |
| **Clustering**      | no                |
| **Justification**   | To provide full-text search feautures for locating posts in a project based on matching their content or date.We utilize a GIN index type, as the indexed fields are not expected to change frequently.  |
| `SQL code`                                                  ||
```sql
ALTER TABLE Post_Table
ADD COLUMN tsvectors TSVECTOR;


CREATE FUNCTION post_FTS() RETURNS TRIGGER AS $$
BEGIN
   IF TG_OP = 'INSERT' THEN
       NEW.tsvectors = (
           setweight(to_tsvector('simple', NEW.content), 'A') ||
           setweight(to_tsvector('simple', NEW.date), 'B')
       );
   END IF;
   IF TG_OP = 'UPDATE' THEN
       IF (NEW.content <> OLD.content OR NEW.date <> OLD.date) THEN
           NEW.tsvectors = (
               setweight(to_tsvector('simple', NEW.content), 'A') ||
               setweight(to_tsvector('simple', NEW.date), 'B')
           );
       END IF;
   END IF;
   RETURN NEW;
END $$
LANGUAGE plpgsql;

CREATE TRIGGER post_FTS
BEFORE INSERT OR UPDATE ON Post_Table
EXECUTE PROCEDURE post_FTS();

CREATE INDEX post_FTS ON Post_Table USING GIN(tsvectors);
```

<p style="text-align: center"> Table 30: Post FTS Index with code


| **Index**           | IDX06                                  |
| ---                 | ---                                    |
| **Relation**        | Task    |
| **Attribute**       | name, description, date   |
| **Type**            | GIN              |
| **Clustering**      | no                |
| **Justification**   | To provide full-text search feautures for locating tasks in a project based on matching their name, description or date.We utilize a GIN index type, as the indexed fields are not expected to change frequently.  |
| `SQL code`                                                  ||
```sql
ALTER TABLE Task_Table
ADD COLUMN tsvectors TSVECTOR;

CREATE FUNCTION task_FTS() RETURNS TRIGGER AS $$
BEGIN
   IF TG_OP = 'INSERT' THEN
       NEW.tsvectors = (
           setweight(to_tsvector('simple', NEW.name), 'A') ||
           setweight(to_tsvector('simple', NEW.description), 'B') ||
           setweight(to_tsvector('simple', NEW.date), 'C')
       );
   END IF;
   IF TG_OP = 'UPDATE' THEN
       IF (NEW.name <> OLD.name OR NEW.description <> OLD.description OR NEW.date <> OLD.date) THEN
           NEW.tsvectors = (
               setweight(to_tsvector('simple', NEW.name), 'A') ||
               setweight(to_tsvector('simple', NEW.description), 'B') || 
               setweight(to_tsvector('simple', NEW.date), 'C')
           );
       END IF;
   END IF;
   RETURN NEW;
END $$
LANGUAGE plpgsql;

CREATE TRIGGER task_FTS
BEFORE INSERT OR UPDATE ON Task_Table
EXECUTE PROCEDURE task_FTS();

CREATE INDEX task_FTS ON Task_Table USING GIN(tsvectors);

```

<p style="text-align: center"> Table 31: Task FTS Index with code

### 3. Triggers

This part outlines the essential role of triggers and user-defined functions in enforcing integrity rules and automating tasks based on database changes, emphasizing their significance in maintaining data integrity and up-to-date full-text indexes. 

For the business rule **BR10**(Each project must have at least one project coordinator) we decided to divide in three triggers:

| **Trigger**      | TRIGGER01                              |
| ---              | ---                                    |
| **Description**  | When a  user creates a project,  he automatically becomes a coordinator of the project (**BR10**) |
| `SQL code`:    ||
```sql
CREATE OR REPLACE FUNCTION set_project_coordinator()
RETURNS TRIGGER AS $$
BEGIN
  INSERT INTO Project_Membership_Table (idUser, idProject, is_coordinator)
  VALUES (NEW.idAuthor, NEW.idProject, TRUE);
  RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER set_project_coordinator_trigger
AFTER INSERT ON Project_Table
FOR EACH ROW
EXECUTE FUNCTION set_project_coordinator() 
```

<p style="text-align: center"> Table 32: Set Project Coordinator Trigger


| **Trigger**      | TRIGGER02                              |
| ---              | ---                                    |
| **Description**  | A coordinator cant leave a project or demote to project member if he is the only coordinator (**BR10**) |
| `SQL code`;                                             | |
```sql
CREATE OR REPLACE FUNCTION check_coordinator()
RETURNS TRIGGER AS $$
BEGIN
    IF OLD.is_coordinator AND (
        (SELECT COUNT(*) FROM Project_Membership_Table WHERE idProject = OLD.idProject AND is_coordinator = TRUE) <= 1
    ) THEN
        RAISE EXCEPTION 'A coordinator can only be demoted or leave if there are other coordinators in the project.';
    END IF;

    RETURN OLD;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER coordinator_demotion_leave_check
BEFORE UPDATE ON Project_Membership_Table
FOR EACH ROW
WHEN (NEW.is_coordinator = FALSE AND OLD.is_coordinator = TRUE)
EXECUTE FUNCTION check_coordinator();
```

<p style="text-align: center"> Table 33: Coordinator Demotion and Leave Check Trigger

| **Trigger**      | TRIGGER03                              |
| ---              | ---                                    |
| **Description**  | If a banned user was the only coordinator, another member is promoted to coordinator (**BR10**) |
| `SQL code`;                                             | |
```sql
CREATE OR REPLACE FUNCTION banned_coordinator()
RETURNS TRIGGER AS $$
DECLARE
    project_id INTEGER;
    coordinator_count INTEGER;
    new_coordinator_id INTEGER;
BEGIN
    SELECT idProject INTO project_id
    FROM Project_Membership_Table
    WHERE idUser = OLD.idUser AND is_coordinator = TRUE;

    -- ver se o user banido era o unico coordenador
    IF project_id IS NOT NULL THEN
        SELECT COUNT(*) INTO coordinator_count
        FROM Project_Membership_Table
        WHERE idProject = project_id AND is_coordinator = TRUE;

        -- se sim dar promote a outro membro
        IF coordinator_count = 1 THEN
            SELECT idUser INTO new_coordinator_id
            FROM Project_Membership_Table
            WHERE idProject = project_id AND is_coordinator = FALSE
            ORDER BY random()
            LIMIT 1;

            IF new_coordinator_id IS NOT NULL THEN
                UPDATE Project_Membership_Table
                SET is_coordinator = TRUE
                WHERE idUser = new_coordinator_id AND idProject = project_id;
            END IF;
        END IF;
    END IF;

    RETURN OLD;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER banned_coordinator_trigger
AFTER DELETE ON User_Table
FOR EACH ROW
EXECUTE FUNCTION banned_coordinator();
```

<p style="text-align: center"> Table 34: Banned Coordinator Trigger

| **Trigger**      | TRIGGER04                              |
| ---              | ---                                    |
| **Description**  | A user can only create tasks in a project if he is a member of that project (**BR11**) |
| `SQL code`;                                             | |
```sql
CREATE OR REPLACE FUNCTION can_create_tasks()
RETURNS TRIGGER AS $$
BEGIN
  IF NEW.idAuthor IS NOT NULL AND NEW.idProject IS NOT NULL THEN
    IF NOT NEW.idAuthor IN (
      SELECT idUser
      FROM Project_Membership_Table
      WHERE idProject = NEW.idProject
    ) THEN
      RAISE EXCEPTION 'You can only create tasks in projects you belong to.';
    END IF;
  END IF;
  RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER can_create_tasks_trigger
BEFORE INSERT ON Task_Table
FOR EACH ROW
EXECUTE FUNCTION can_create_tasks();
```

<p style="text-align: center"> Table 35: Can Create Tasks Trigger

| **Trigger**      | TRIGGER05                              |
| ---              | ---                                    |
| **Description**  | A user can only assign tasks to other users if he is the author of that task or a coordinator of that project (**BR12**) |
| `SQL code`;                                             | |
```sql
CREATE OR REPLACE FUNCTION task_assignment_authorization()
RETURNS TRIGGER AS $$
BEGIN
    IF NEW.idAuthor <> NEW.idUser AND NOT (NEW.idAuthor = NEW.idUser AND NOT EXISTS (
        SELECT 1
        FROM Project_Membership_Table
        WHERE idProject = NEW.idProject AND idUser = NEW.idUser AND is_coordinator = TRUE
    )) THEN
        RAISE EXCEPTION 'Only the author of the task or a project coordinator can assign a member to a task.';
    END IF;
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER task_assignment_authorization_trigger
BEFORE INSERT ON Assigned_Table
FOR EACH ROW
EXECUTE FUNCTION task_assignment_authorization();
```

<p style="text-align: center"> Table 36: Task Assignment Authorization Trigger

| **Trigger**      | TRIGGER06                              |
| ---              | ---                                    |
| **Description**  | A user can only change the status of a task if he is assigned to it (**BR13**) |
| `SQL code`;                                             | |
```sql
CREATE OR REPLACE FUNCTION task_status_change_authorization()
RETURNS TRIGGER AS $$
BEGIN
    IF NOT EXISTS (
        SELECT 1
        FROM Assigned_Table
        WHERE idTask = NEW.idTask AND idUser = NEW.idUser
    ) THEN
        RAISE EXCEPTION 'A member can only change the status of a task if they are assigned to it.';
    END IF;
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER task_status_change_authorization_trigger
BEFORE UPDATE ON Task_Table
FOR EACH ROW
WHEN (NEW.status <> OLD.status) -- so ativa o trigger se o status mudar
EXECUTE FUNCTION task_status_change_authorization();
```

<p style="text-align: center"> Table 37: Task Status Change Authorization Trigger

| **Trigger**      | TRIGGER07                              |
| ---              | ---                                    |
| **Description**  | A user cannot follow themselves (**BR14**) |
| `SQL code`;                                             | |
```sql
CREATE OR REPLACE FUNCTION prevent_self_follow()
RETURNS TRIGGER AS $$
BEGIN
    IF NEW.idFollower = NEW.idFollowed THEN
        RAISE EXCEPTION 'A user cannot follow themselves.';
    END IF;
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER prevent_self_follow_trigger
BEFORE INSERT ON Follows_Table
FOR EACH ROW
EXECUTE FUNCTION prevent_self_follow();
```

<p style="text-align: center"> Table 38: Prevent Self Follow Trigger

| **Trigger**      | TRIGGER08                              |
| ---              | ---                                    |
| **Description**  | A user cannot follow another user if he is already following that user (**BR15**) |
| `SQL code`;                                             | |
```sql
CREATE OR REPLACE FUNCTION prevent_duplicate_follow()
RETURNS TRIGGER AS $$
DECLARE
    follow_count INTEGER;
BEGIN
    SELECT COUNT(*) INTO follow_count
    FROM Follows_Table
    WHERE (
        (idFollower = NEW.idFollower AND idFollowed = NEW.idFollowed)
        OR
        (idFollower = NEW.idFollowed AND idFollowed = NEW.idFollower)
    );

    IF follow_count > 0 THEN
        RAISE EXCEPTION 'A user can only follow another user once.';
    END IF;

    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER prevent_self_follow_trigger
BEFORE INSERT ON Follows_Table
FOR EACH ROW
EXECUTE FUNCTION prevent_self_follow();
```

<p style="text-align: center"> Table 39: Prevent Duplicate Follow Trigger

| **Trigger**      | TRIGGER09                              |
| ---              | ---                                    |
| **Description**  | A user can only promote another user to project coordinator if he is a project coordinator (**BR17**) |
| `SQL code`;                                             | |
```sql
CREATE OR REPLACE FUNCTION promote_to_coordinator_authorization()
RETURNS TRIGGER AS $$
BEGIN
    SELECT is_coordinator INTO NEW.is_coordinator
    FROM Project_Membership_Table
    WHERE idProject = NEW.idProject AND idUser = NEW.idUser;

    IF NEW.is_coordinator <> TRUE THEN
        RAISE EXCEPTION 'A user can only promote another user to coordinator if they are a coordinator.';
    END IF;

    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER promote_to_coordinator_authorization_trigger
BEFORE INSERT ON Project_Membership_Table
FOR EACH ROW
WHEN (NEW.is_coordinator = TRUE) -- so ativa o trigger se o user for promovido a coordinator
EXECUTE FUNCTION promote_to_coordinator_authorization();
```

<p style="text-align: center"> Table 40: Promote to Coordinator Authorization Trigger

| **Trigger**      | TRIGGER10                              |
| ---              | ---                                    |
| **Description**  | Only a coordinator of a project can change the project details (**BR18**) |
| `SQL code`;                                             | |
```sql
CREATE OR REPLACE FUNCTION project_coordinator_only()
RETURNS TRIGGER AS $$
BEGIN
  IF NEW.idAuthor <> OLD.idAuthor AND NEW.idAuthor IS NOT NULL AND NOT EXISTS (
    SELECT 1
    FROM Project_Membership_Table
    WHERE idUser = NEW.idAuthor
      AND idProject = NEW.idProject
      AND is_coordinator = TRUE
  ) THEN
    RAISE EXCEPTION 'Only project coordinators can make changes to the project.';
  END IF;
  RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER project_coordinator_trigger
BEFORE INSERT OR UPDATE ON Project_Table
FOR EACH ROW
EXECUTE FUNCTION project_coordinator_only();
```

<p style="text-align: center"> Table 41: Project Change by Coordinator Trigger

| **Trigger**      | TRIGGER11                              |
| ---              | ---                                    |
| **Description**  | A member of a project can only comment on a task if he is assigned to it (**BR19**) |
| `SQL code`;                                             | |
```sql
CREATE OR REPLACE FUNCTION task_comment_authorization()
RETURNS TRIGGER AS $$
DECLARE
    is_member BOOLEAN;
BEGIN
    SELECT TRUE INTO is_member
    FROM Assigned_Table
    WHERE idTask = NEW.idTask AND idUser = NEW.idUser
    LIMIT 1;

    IF NOT is_member THEN
        RAISE EXCEPTION 'Only assigned members can comment on the task.';
    END IF;

    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER task_comment_authorization_trigger
BEFORE INSERT ON Comment_Table
FOR EACH ROW
EXECUTE FUNCTION task_comment_authorization();
```

<p style="text-align: center"> Table 42: Task Comment Authorization Trigger


| **Trigger**      | TRIGGER12                              |
| ---              | ---                                    |
| **Description**  | A user cannot post in a project if he is not a member of that project (**BR20**) |
| `SQL code`;                                             | |
```sql
CREATE OR REPLACE FUNCTION post_in_own_projects()
RETURNS TRIGGER AS $$
BEGIN
  IF NEW.idAuthor IS NOT NULL AND NEW.idProject IS NOT NULL THEN
    IF NOT NEW.idAuthor IN (
      SELECT idUser
      FROM Project_Membership_Table
      WHERE idProject = NEW.idProject
    ) THEN
      RAISE EXCEPTION 'You can only post in projects you belong to.';
    END IF;
  END IF;
  RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER post_in_own_projects_trigger
BEFORE INSERT ON Post_Table
FOR EACH ROW
EXECUTE FUNCTION post_in_own_projects();
```

<p style="text-align: center"> Table 43: Post in Own Projects Trigger

| **Trigger**      | TRIGGER13                              |
| ---              | ---                                    |
| **Description**  | A user cannot create a task in a project if he is not a member of that project (**BR21**) |
| `SQL code`;                                             | |
```sql
CREATE OR REPLACE FUNCTION create_tasks_in_own_projects()
RETURNS TRIGGER AS $$
BEGIN
  IF NEW.idAuthor IS NOT NULL AND NEW.idProject IS NOT NULL THEN
    IF NOT NEW.idAuthor IN (
      SELECT idUser
      FROM Project_Membership_Table
      WHERE idProject = NEW.idProject
    ) THEN
      RAISE EXCEPTION 'You can only create tasks in projects you belong to.';
    END IF;
  END IF;
  RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER create_tasks_in_own_projects_trigger
BEFORE INSERT ON Task_Table
FOR EACH ROW
EXECUTE FUNCTION create_tasks_in_own_projects();
```

<p style="text-align: center"> Table 44: Create Tasks in Own Projects Trigger

For the business rule **BR22**() we decided to divide in two triggers:

| **Trigger**      | TRIGGER14                              |
| ---              | ---                                    |
| **Description**  | Only a coordinator delete the project (**BR22**) |
| `SQL code`;                                             | |
```sql
CREATE OR REPLACE FUNCTION coordinator_can_delete_project()
RETURNS TRIGGER AS $$
BEGIN
  IF OLD.idProject IS NOT NULL AND OLD.idAuthor IS NOT NULL THEN
    IF NOT EXISTS (
      SELECT 1
      FROM Project_Membership_Table
      WHERE idUser = OLD.idAuthor
      AND idProject = OLD.idProject
      AND is_coordinator = TRUE
    ) THEN
      RAISE EXCEPTION 'Only project coordinators can delete a project.';
    END IF;
  END IF;
  RETURN OLD;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER coordinator_delete_project_trigger
BEFORE DELETE ON Project_Table
FOR EACH ROW
EXECUTE FUNCTION coordinator_can_delete_project();
```

<p style="text-align: center"> Table 45: Coordinator Delete Project Trigger

| **Trigger**      | TRIGGER15                              |
| ---              | ---                                    |
| **Description**  | If a project is deleted, all details associated are deleted (**BR22**) |
| `SQL code`;                                             | |
```sql
CREATE OR REPLACE FUNCTION delete_project_details()
RETURNS TRIGGER AS $$
BEGIN
    -- apagar equipa
    DELETE FROM Project_Membership_Table WHERE idProject = OLD.idProject;
    
    -- apagar logbook
    DELETE FROM Logbook_Table WHERE idProject = OLD.idProject;
    
    -- apagas posts
    DELETE FROM Post_Table WHERE idProject = OLD.idProject;
    
    -- apagar tasks
    DELETE FROM Task_Table WHERE idProject = OLD.idProject;
    
    -- apagar notificaçoes
    DELETE FROM Notification_Table WHERE idProject = OLD.idProject;

    RETURN OLD;
END;
$$ LANGUAGE plpgsql;
```

<p style="text-align: center"> Table 46: Delete Project Details Trigger

For the business rule **BR23**(A user can only delete a task if he is the author of that task or a coordinator of that project) we decided to divide in two triggers:

| **Trigger**      | TRIGGER16                              |
| ---              | ---                                    |
| **Description**  | Only a coordinator or author can delete the task (**BR23**) |
| `SQL code`;                                             | |
```sql
CREATE OR REPLACE FUNCTION author_or_coordinator_can_delete_task()
RETURNS TRIGGER AS $$
BEGIN
  IF OLD.idAuthor IS NOT NULL AND OLD.idAuthor = current_setting('jwt.claims.user_id')::INTEGER THEN
    RETURN OLD;  -- deixa o author apagar a task
  END IF;

  IF OLD.idProject IS NOT NULL THEN
    IF current_setting('jwt.claims.user_id')::INTEGER IN (
      SELECT idUser
      FROM Project_Membership_Table
      WHERE idProject = OLD.idProject
      AND is_coordinator = TRUE
    ) THEN
      RETURN OLD;  -- deixa o coordinator apagar a task
    ELSE
      RAISE EXCEPTION 'Only the task author or a project coordinator can delete the task.';
    END IF;
  END IF;

  RETURN NULL;  -- de resto nao deixa apagar
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER author_or_coordinator_delete_task_trigger
BEFORE DELETE ON Task_Table
FOR EACH ROW
EXECUTE FUNCTION author_or_coordinator_can_delete_task();
```

<p style="text-align: center"> Table 47: Author or Coordinator Delete Task Trigger

| **Trigger**      | TRIGGER17                              |
| ---              | ---                                    |
| **Description**  | If a task is deleted, all comments are deleted (**BR23**) |
| `SQL code`;                                             | |
```sql
CREATE OR REPLACE FUNCTION delete_comments_on_task_delete()
RETURNS TRIGGER AS $$
BEGIN
    DELETE FROM Comment_Table
    WHERE idPost IN (SELECT idPost FROM Post_Table WHERE idTask = OLD.idTask);

    RETURN OLD;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER delete_task_comments
BEFORE DELETE ON Task_Table
FOR EACH ROW
EXECUTE FUNCTION delete_comments_on_task_delete();
```

<p style="text-align: center"> Table 48: Delete Comments on Task Delete Trigger

### 4. Transactions
 
The provided statements all describe the role of transactions in maintaining data integrity when multiple operations are involved.

|Transaction|TR01|
| --------------- | ----------------------------------- |
| Name   | Delete User                   |
| Justification   | The "repeatable read" isolation level ensures that the data read within the transaction remains consistent and unchanged, preventing other transactions from inserting or modifying data that could affect the current transaction's results. This level of isolation is appropriate for maintaining data integrity during the transaction to ensure that the information of the deleted user stays the same (such as comments, projets, tasks and others) . |
| Isolation level | Repeatable Read |
| `SQL Code`                                   ||
```sql
CREATE OR REPLACE FUNCTION delete_user(user_id INT)
RETURNS VOID AS $$
BEGIN
    BEGIN;

    -- Update da info do user
    UPDATE User_Table
    SET name = 'deleted',
        username = 'deleted' || user_id,
        password = 'deleted' || user_id,
        email = 'deleted' || user_id,
        description = '',
        private = false
    WHERE idUser = user_id;

    -- mover o  user para os banned
    INSERT INTO Blocked_Table(idBlocked) VALUES (user_id);

    -- apagar followers e following
    DELETE FROM Follows_Table
    WHERE idFollowed = user_id OR idFollower = user_id;

    -- apagar notificaçoes
    DELETE FROM Notification_Table
    WHERE idNotified = user_id;

    COMMIT;

EXCEPTION
    -- tratar erros
    WHEN OTHERS THEN
        ROLLBACK;
        RAISE EXCEPTION 'Error: %', SQLERRM;
END;
$$ LANGUAGE plpgsql;
```

<p style="text-align: center"> Table 49: Delete User Transaction

|Transaction|TR02|
| --------------- | ----------------------------------- |
| Name  | Update Member to Coordinator        |
| Justification   | The "read committed" isolation level is justified as it ensures that transactions interacting with User_Table, Project_Table, and other tables see only committed data. This helps maintain the integrity of user information, project details. |
| Isolation level | Read Commmitted. |
| `Complete SQL Code`                                   ||
```sql
CREATE OR REPLACE FUNCTION promote_member_to_coordinator(
    id_member INTEGER,
    id_project INTEGER
)
RETURNS VOID AS $$
DECLARE
    project_id INTEGER;
BEGIN
    BEGIN;
    
    -- update da table para promover o membro
    UPDATE Project_Membership_Table
    SET is_coordinator = TRUE
    WHERE idUser = id_member AND idProject = id_project;
    
    -- ir buscar id do projecto de onde o membro foi promovido
    SELECT idProject INTO project_id
    FROM Project_Membership_Table
    WHERE idUser = id_member AND idProject = id_project;
    
    -- mandar notificaçao
    INSERT INTO Notification_Table (date, notification_type, idNotified, idProject)
    VALUES (CURRENT_DATE, 'promoted', id_member, project_id);
    
    -- mandar para o logbook
    INSERT INTO Logbook_Table (date, actions, idProject)
    VALUES (CURRENT_DATE, 'promoted', project_id);
    
    COMMIT;
END;
$$ LANGUAGE plpgsql;
```

<p style="text-align: center"> Table 50: Promote Member to Coordinator Transaction

|Transaction|TR03|
| --------------- | ----------------------------------- |
| SQL Reference   | Demote Coordinator                 |
| Justification   | The "read committed" isolation level is justified as it ensures that transactions interacting with User_Table, Project_Table, and other tables see only committed data. This helps maintain the integrity of user information, project details.  |
| Isolation level | Read Committed. |
| `Complete SQL Code`                                   ||
```sql
CREATE OR REPLACE FUNCTION demote_coordinator_to_member(
    id_coordinator INTEGER,
    id_project INTEGER
)
RETURNS VOID AS $$
DECLARE
    project_id INTEGER;
BEGIN
    BEGIN;
    
    -- update da table para dar demote ao membro
    UPDATE Project_Membership_Table
    SET is_coordinator = FALSE
    WHERE idUser = id_coordinator AND idProject = id_project;
    
    -- ir buscar id do projecto de onde o membro foi demoted
    SELECT idProject INTO project_id
    FROM Project_Membership_Table
    WHERE idUser = id_coordinator AND idProject = id_project;
    
    -- mandar notificaçao
    INSERT INTO Notification_Table (date, notification_type, idNotified, idProject)
    VALUES (CURRENT_DATE, 'demoted', id_coordinator, project_id);
    
    -- mandar para o logbook
    INSERT INTO Logbook_Table (date, actions, idProject)
    VALUES (CURRENT_DATE, 'demoted', project_id);
    
    COMMIT;
END;
```

<p style="text-align: center"> Table 51: Demote Coordinator to Member Transaction

## Annex A. SQL Code

In this section there is the Database Schema and part of the Database Population Script. Both are available in the repository.

### A.1. Database schema

Here is the database schema, which is also available in the repository.
```sql
CREATE SCHEMA lbaw23145;
SET search_path to lbaw23145;

DROP TABLE IF EXISTS User_Table;
DROP TABLE IF EXISTS Blocked_Table;
DROP TABLE IF EXISTS Follows_Table;
DROP TABLE IF EXISTS Project_Table;
DROP TABLE IF EXISTS Project_Membership_Table;
DROP TABLE IF EXISTS Logbook_Table;
DROP TABLE IF EXISTS Post_Table;
DROP TABLE IF EXISTS Task_Table;
DROP TABLE IF EXISTS Assigned_Table;
DROP TABLE IF EXISTS Comment_Table;
DROP TABLE IF EXISTS DirectMessage_Table;
DROP TABLE IF EXISTS Notification_Table;
DROP TABLE IF EXISTS Report_Table;

-- Create ENUMs
CREATE TYPE category_types AS ENUM('business', 'product development', 'service development', 'research', 'management', 'not defined');
CREATE TYPE action_types AS ENUM('create task', 'assign task', 'complete task', 'delete task', 'add member', 'remove member', 'promote member', 'demote Project_coordinator', 'change description', 'archive');
CREATE TYPE status_types AS ENUM('unfinished', 'finished', 'in progress', 'idle');
CREATE TYPE priority_types AS ENUM('low', 'medium', 'high');


-- Create the User_Table table
CREATE TABLE User_Table (
    idUser serial PRIMARY KEY,
    username VARCHAR(30) NOT NULL UNIQUE,
	name VARCHAR(30),
    email VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(20) NOT NULL,
    description VARCHAR(400),
    date_of_entry DATE NOT NULL CHECK (date_of_entry <= CURRENT_DATE),
    date_of_birth DATE NOT NULL CHECK (date_of_birth <= CURRENT_DATE),
    image VARCHAR(100),
    sex CHAR(1),
    private BOOLEAN NOT NULL DEFAULT false,
    admin BOOLEAN NOT NULL DEFAULT false
);

-- Create the blocked table
CREATE TABLE Blocked_Table (
   idBlocked INTEGER REFERENCES User_Table(idUser) ON UPDATE CASCADE,
   PRIMARY KEY (idBlocked)
);


-- Create the Follows_Table table
CREATE TABLE Follows_Table (
    idFollows serial PRIMARY KEY,
    idFollowed INTEGER NOT NULL REFERENCES User_Table(idUser),
    idFollower INTEGER NOT NULL REFERENCES User_Table(idUser)
);

-- Create the Project_Table table
CREATE TABLE Project_Table (
    idProject serial PRIMARY KEY,
    name VARCHAR(30) NOT NULL,
    archived BOOLEAN NOT NULL DEFAULT false,
    category category_types NOT NULL,
    description VARCHAR(400) NOT NULL,
    date_of_creation DATE NOT NULL CHECK (date_of_creation <= CURRENT_DATE),
    idAuthor INTEGER NOT NULL REFERENCES User_Table(idUser) ON UPDATE CASCADE
);

--Creates the Project_Membership_Table table
CREATE TABLE Project_Membership_Table (
    idMembership serial PRIMARY KEY,
    idUser INTEGER NOT NULL REFERENCES User_Table(idUser) ON UPDATE CASCADE,
    idProject INTEGER NOT NULL REFERENCES Project_Table(idProject) ON UPDATE CASCADE,
    is_coordinator BOOLEAN DEFAULT false
);

-- Create the Logbook_Table table
CREATE TABLE Logbook_Table (
    idLogbook serial PRIMARY KEY,
    date DATE NOT NULL CHECK (date <= CURRENT_DATE),
    actions action_types NOT NULL,
    idProject INTEGER NOT NULL REFERENCES Project_Table(idProject) ON UPDATE CASCADE
);

-- Create the Post_Table table
CREATE TABLE Post_Table (
    idPost serial PRIMARY KEY,
    content VARCHAR(400) NOT NULL,
    date DATE NOT NULL CHECK (date <= CURRENT_DATE),
    media VARCHAR(100),
    idAuthor INTEGER NOT NULL REFERENCES User_Table(idUser) ON UPDATE CASCADE,
    idProject INTEGER NOT NULL REFERENCES Project_Table(idProject) ON UPDATE CASCADE
);

-- Create the Task_Table table
CREATE TABLE Task_Table (
    idTask serial PRIMARY KEY,
    name VARCHAR(30) NOT NULL,
    description VARCHAR(400) NOT NULL,
    status status_types NOT NULL,
    date DATE NOT NULL CHECK (date <= CURRENT_DATE),
    priority priority_types NOT NULL,
    idProject INTEGER NOT NULL REFERENCES Project_Table(idProject) ON UPDATE CASCADE,
    idAuthor INTEGER NOT NULL REFERENCES User_Table(idUser) ON UPDATE CASCADE
);

-- Create the Assigned_Table table
CREATE TABLE Assigned_Table (
    idAssignment serial PRIMARY KEY,
    idTask INTEGER NOT NULL REFERENCES Task_table(idTask) ON UPDATE CASCADE,
    idUser INTEGER NOT NULL REFERENCES User_Table(idUser) ON UPDATE CASCADE
);

-- Create the Comment_Table table
CREATE TABLE Comment_Table (
    idComment serial PRIMARY KEY,
    content VARCHAR(400) NOT NULL,
    date DATE NOT NULL CHECK (date <= CURRENT_DATE),
    idUser INTEGER NOT NULL REFERENCES User_Table(idUser) ON UPDATE CASCADE,
    idPost INTEGER NOT NULL REFERENCES Task_Table(idTask) ON UPDATE CASCADE
);

-- Create the DirectMessage_Table table
CREATE TABLE DirectMessage_Table (
    idDirect_Message serial PRIMARY KEY,
    content VARCHAR(400) NOT NULL,
    date DATE NOT NULL CHECK (date <= CURRENT_DATE),
    read BOOLEAN NOT NULL DEFAULT false,
    sender INTEGER NOT NULL REFERENCES User_Table(idUser) ON UPDATE CASCADE,
    receiver INTEGER NOT NULL REFERENCES User_Table(idUser) ON UPDATE CASCADE
);

-- Create the Notification_Table table
CREATE TABLE Notification_Table (
    idNotification serial PRIMARY KEY,
    date DATE NOT NULL CHECK (date <= CURRENT_DATE),
    notification_type VARCHAR(100) NOT NULL CHECK (
        (notification_type IN ('follow request', 'following', 'unfollow', 'ban', 'promoted') AND idUser IS NOT NULL) OR
        (notification_type IN ('task assigned', 'coordinator change', 'task completed', 'accepted into project') AND idProject IS NOT NULL)
    ),
    idUser INTEGER REFERENCES User_Table(idUser) ON UPDATE CASCADE,
    idNotified INTEGER NOT NULL REFERENCES User_Table(idUser) ON UPDATE CASCADE,
    idProject INTEGER REFERENCES Project_Table(idProject) ON UPDATE CASCADE
);

CREATE TABLE Report_Table (
    idReport serial PRIMARY KEY,
    reason VARCHAR(400) NOT NULL,
    date DATE NOT NULL CHECK (date <= CURRENT_DATE),
    target VARCHAR(20) NOT NULL CHECK (
        (target = 'project' AND idProject IS NOT NULL) OR
        (target = 'user' AND idUser IS NOT NULL)
    ),
    idProject INTEGER REFERENCES Project_Table(idProject) ON UPDATE CASCADE,
    idUser INTEGER REFERENCES User_Table(idUser) ON UPDATE CASCADE,
    idReporter INTEGER NOT NULL REFERENCES User_Table(idUser) ON UPDATE CASCADE,
    idAdmin INTEGER NOT NULL REFERENCES User_Table(idUser) ON UPDATE CASCADE
);

-- INDEXES

--notification user hash table
CREATE INDEX idx_user_notifications on Notification_Table USING hash(idNotified);

--task author hash table
CREATE INDEX idx_authorID_task ON Task_Table USING hash(idAuthor);

-- post author hash table
CREATE INDEX idx_userID_post ON Post_Table USING hash(idAuthor);


-- USER DEFINED FUNCTIONS

CREATE OR REPLACE FUNCTION fnUserID(username TEXT) RETURNS INTEGER AS $$
BEGIN 
	RETURN (Select idUser FROM User_Table WHERE username = username);
END $$
LANGUAGE plpgsql;


CREATE OR REPLACE FUNCTION fnProjectID(projectName TEXT) RETURNS INTEGER AS $$
BEGIN 
	RETURN (Select idProject FROM Project_Table WHERE name = projectName);
END $$
LANGUAGE plpgsql;


CREATE OR REPLACE FUNCTION fnTaskID(taskName TEXT, projectName Text) RETURNS INTEGER AS $$
BEGIN 
	RETURN (Select idTask FROM Task_Table WHERE name = taskName AND idProject = fnProjectID(projectName));
END $$
LANGUAGE plpgsql;


-- FULL TEXT SEARCH

-- FTS for Users
-- Add column 'tsvectors' to 'User_Table' to store computed tsvectors
ALTER TABLE User_Table
ADD COLUMN tsvectors TSVECTOR;

-- Create a function to automatically update tsvectors
CREATE FUNCTION user_FTS() RETURNS TRIGGER AS $$
BEGIN
   IF TG_OP = 'INSERT' THEN
       NEW.tsvectors = (
           setweight(to_tsvector('simple', NEW.username), 'A') ||
           setweight(to_tsvector('simple', NEW.name), 'B') ||
           setweight(to_tsvector('simple', NEW.email), 'C')
       );
   END IF;
   IF TG_OP = 'UPDATE' THEN
       IF (NEW.username <> OLD.username OR NEW.name <> OLD.name OR NEW.email <> OLD.email) THEN
           NEW.tsvectors = (
               setweight(to_tsvector('simple', NEW.username), 'A') ||
               setweight(to_tsvector('simple', NEW.name), 'B') || 
               setweight(to_tsvector('simple', NEW.email), 'C')
           );
       END IF;
   END IF;
   RETURN NEW;
END $$
LANGUAGE plpgsql;

-- Create a trigger before insert or update on 'User_Table'
CREATE TRIGGER user_FTS
BEFORE INSERT OR UPDATE ON User_Table
EXECUTE PROCEDURE user_FTS();

-- Create a GIN index for ts_vectors
CREATE INDEX user_FTS ON User_Table USING GIN(tsvectors);



-- FTS for Projects
-- Add column 'tsvectors' to 'Project_Table' to store computed tsvectors
ALTER TABLE Project_Table
ADD COLUMN tsvectors TSVECTOR;


-- Create a function to automatically update tsvectors
CREATE FUNCTION project_FTS() RETURNS TRIGGER AS $$
BEGIN
   IF TG_OP = 'INSERT' THEN
       NEW.tsvectors = (
           setweight(to_tsvector('simple', NEW.name), 'A') ||
           setweight(to_tsvector('simple', NEW.description), 'B')
       );
   END IF;
   IF TG_OP = 'UPDATE' THEN
       IF (NEW.name <> OLD.name OR NEW.description <> OLD.description) THEN
           NEW.tsvectors = (
               setweight(to_tsvector('simple', NEW.name), 'A') ||
               setweight(to_tsvector('simple', NEW.description), 'B')
           );
       END IF;
   END IF;
   RETURN NEW;
END $$
LANGUAGE plpgsql;

-- Create a trigger before insert or update on 'Project_Table'
CREATE TRIGGER project_FTS
BEFORE INSERT OR UPDATE ON Project_Table
EXECUTE PROCEDURE project_FTS();

-- Create a GIN index for ts_vectors
CREATE INDEX project_FTS ON Project_Table USING GIN(tsvectors);



-- FTS for Posts
-- Add column 'tsvectors' to 'Post_Table' to store computed tsvectors
ALTER TABLE Post_Table
ADD COLUMN tsvectors TSVECTOR;


-- Create a function to automatically update tsvectors
CREATE FUNCTION post_FTS() RETURNS TRIGGER AS $$
BEGIN
   IF TG_OP = 'INSERT' THEN
       NEW.tsvectors = (
           setweight(to_tsvector('simple', NEW.content), 'A') ||
           setweight(to_tsvector('simple', NEW.date), 'B')
       );
   END IF;
   IF TG_OP = 'UPDATE' THEN
       IF (NEW.content <> OLD.content OR NEW.date <> OLD.date) THEN
           NEW.tsvectors = (
               setweight(to_tsvector('simple', NEW.content), 'A') ||
               setweight(to_tsvector('simple', NEW.date), 'B')
           );
       END IF;
   END IF;
   RETURN NEW;
END $$
LANGUAGE plpgsql;

-- Create a trigger before insert or update on 'Post_Table'
CREATE TRIGGER post_FTS
BEFORE INSERT OR UPDATE ON Post_Table
EXECUTE PROCEDURE post_FTS();

-- Create a GIN index for ts_vectors
CREATE INDEX post_FTS ON Post_Table USING GIN(tsvectors);


-- FTS for Tasks
-- Add column 'tsvectors' to 'Task_Table' to store computed tsvectors
ALTER TABLE Task_Table
ADD COLUMN tsvectors TSVECTOR;

-- Create a function to automatically update tsvectors
CREATE FUNCTION task_FTS() RETURNS TRIGGER AS $$
BEGIN
   IF TG_OP = 'INSERT' THEN
       NEW.tsvectors = (
           setweight(to_tsvector('simple', NEW.name), 'A') ||
           setweight(to_tsvector('simple', NEW.description), 'B') ||
           setweight(to_tsvector('simple', NEW.date), 'C')
       );
   END IF;
   IF TG_OP = 'UPDATE' THEN
       IF (NEW.name <> OLD.name OR NEW.description <> OLD.description OR NEW.date <> OLD.date) THEN
           NEW.tsvectors = (
               setweight(to_tsvector('simple', NEW.name), 'A') ||
               setweight(to_tsvector('simple', NEW.description), 'B') || 
               setweight(to_tsvector('simple', NEW.date), 'C')
           );
       END IF;
   END IF;
   RETURN NEW;
END $$
LANGUAGE plpgsql;

-- Create a trigger before insert or update on 'Task_Table'
CREATE TRIGGER task_FTS
BEFORE INSERT OR UPDATE ON Task_Table
EXECUTE PROCEDURE task_FTS();

-- Create a GIN index for ts_vectors
CREATE INDEX task_FTS ON Task_Table USING GIN(tsvectors);



-- TRIGGERS


-- **BR10**. Each project must have at least one project coordinator
-- divided em 3 triggers
-- When a  user creates a project,  he automatically becomes a coordinator of the project
CREATE OR REPLACE FUNCTION set_project_coordinator()
RETURNS TRIGGER AS $$
BEGIN
  INSERT INTO Project_Membership_Table (idUser, idProject, is_coordinator)
  VALUES (NEW.idAuthor, NEW.idProject, TRUE);
  RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER set_project_coordinator_trigger
AFTER INSERT ON Project_Table
FOR EACH ROW
EXECUTE FUNCTION set_project_coordinator()

-- A coordinator cant leave a project or demote to project member if he is the only coordinator
CREATE OR REPLACE FUNCTION check_coordinator()
RETURNS TRIGGER AS $$
BEGIN
    IF OLD.is_coordinator AND (
        (SELECT COUNT(*) FROM Project_Membership_Table WHERE idProject = OLD.idProject AND is_coordinator = TRUE) <= 1
    ) THEN
        RAISE EXCEPTION 'A coordinator can only be demoted or leave if there are other coordinators in the project.';
    END IF;

    RETURN OLD;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER coordinator_demotion_leave_check
BEFORE UPDATE ON Project_Membership_Table
FOR EACH ROW
WHEN (NEW.is_coordinator = FALSE AND OLD.is_coordinator = TRUE)
EXECUTE FUNCTION check_coordinator();

-- if a banned user was the only coordinator, another member is promoted to coordinator
CREATE OR REPLACE FUNCTION banned_coordinator()
RETURNS TRIGGER AS $$
DECLARE
    project_id INTEGER;
    coordinator_count INTEGER;
    new_coordinator_id INTEGER;
BEGIN
    SELECT idProject INTO project_id
    FROM Project_Membership_Table
    WHERE idUser = OLD.idUser AND is_coordinator = TRUE;

    -- ver se o user banido era o unico coordenador
    IF project_id IS NOT NULL THEN
        SELECT COUNT(*) INTO coordinator_count
        FROM Project_Membership_Table
        WHERE idProject = project_id AND is_coordinator = TRUE;

        -- se sim dar promote a outro membro
        IF coordinator_count = 1 THEN
            SELECT idUser INTO new_coordinator_id
            FROM Project_Membership_Table
            WHERE idProject = project_id AND is_coordinator = FALSE
            ORDER BY random()
            LIMIT 1;

            IF new_coordinator_id IS NOT NULL THEN
                UPDATE Project_Membership_Table
                SET is_coordinator = TRUE
                WHERE idUser = new_coordinator_id AND idProject = project_id;
            END IF;
        END IF;
    END IF;

    RETURN OLD;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER banned_coordinator_trigger
AFTER DELETE ON User_Table
FOR EACH ROW
EXECUTE FUNCTION banned_coordinator();



-- **BR11** A user can only create tasks in a project if he is a member of that project
CREATE OR REPLACE FUNCTION can_create_tasks()
RETURNS TRIGGER AS $$
BEGIN
  IF NEW.idAuthor IS NOT NULL AND NEW.idProject IS NOT NULL THEN
    IF NOT NEW.idAuthor IN (
      SELECT idUser
      FROM Project_Membership_Table
      WHERE idProject = NEW.idProject
    ) THEN
      RAISE EXCEPTION 'You can only create tasks in projects you belong to.';
    END IF;
  END IF;
  RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER can_create_tasks_trigger
BEFORE INSERT ON Task_Table
FOR EACH ROW
EXECUTE FUNCTION can_create_tasks();



-- **BR12**. A user can only assign tasks to other users if he is the author of that task or a coordinator of that project
CREATE OR REPLACE FUNCTION task_assignment_authorization()
RETURNS TRIGGER AS $$
BEGIN
    IF NEW.idAuthor <> NEW.idUser AND NOT (NEW.idAuthor = NEW.idUser AND NOT EXISTS (
        SELECT 1
        FROM Project_Membership_Table
        WHERE idProject = NEW.idProject AND idUser = NEW.idUser AND is_coordinator = TRUE
    )) THEN
        RAISE EXCEPTION 'Only the author of the task or a project coordinator can assign a member to a task.';
    END IF;
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER task_assignment_authorization_trigger
BEFORE INSERT ON Assigned_Table
FOR EACH ROW
EXECUTE FUNCTION task_assignment_authorization();



-- **BR13**. A user can change the status of a task if he is a assigned to it
CREATE OR REPLACE FUNCTION task_status_change_authorization()
RETURNS TRIGGER AS $$
BEGIN
    IF NOT EXISTS (
        SELECT 1
        FROM Assigned_Table
        WHERE idTask = NEW.idTask AND idUser = NEW.idUser
    ) THEN
        RAISE EXCEPTION 'A member can only change the status of a task if they are assigned to it.';
    END IF;
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER task_status_change_authorization_trigger
BEFORE UPDATE ON Task_Table
FOR EACH ROW
WHEN (NEW.status <> OLD.status) -- so ativa o trigger se o status mudar
EXECUTE FUNCTION task_status_change_authorization();



-- **BR14**. A user cannot follow themselves
CREATE OR REPLACE FUNCTION prevent_self_follow()
RETURNS TRIGGER AS $$
BEGIN
    IF NEW.idFollower = NEW.idFollowed THEN
        RAISE EXCEPTION 'A user cannot follow themselves.';
    END IF;
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER prevent_self_follow_trigger
BEFORE INSERT ON Follows_Table
FOR EACH ROW
EXECUTE FUNCTION prevent_self_follow();



-- **BR15**. A user cannot follow another user if he is already following that user
CREATE OR REPLACE FUNCTION prevent_duplicate_follow()
RETURNS TRIGGER AS $$
DECLARE
    follow_count INTEGER;
BEGIN
    SELECT COUNT(*) INTO follow_count
    FROM Follows_Table
    WHERE (
        (idFollower = NEW.idFollower AND idFollowed = NEW.idFollowed)
        OR
        (idFollower = NEW.idFollowed AND idFollowed = NEW.idFollower)
    );

    IF follow_count > 0 THEN
        RAISE EXCEPTION 'A user can only follow another user once.';
    END IF;

    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER prevent_duplicate_follow_trigger
BEFORE INSERT ON Follows_Table
FOR EACH ROW
EXECUTE FUNCTION prevent_duplicate_follow();



-- **BR17**. A user can only promote another user to project coordinator if he is a project coordinator
CREATE OR REPLACE FUNCTION promote_to_coordinator_authorization()
RETURNS TRIGGER AS $$
BEGIN
    SELECT is_coordinator INTO NEW.is_coordinator
    FROM Project_Membership_Table
    WHERE idProject = NEW.idProject AND idUser = NEW.idUser;

    IF NEW.is_coordinator <> TRUE THEN
        RAISE EXCEPTION 'A user can only promote another user to coordinator if they are a coordinator.';
    END IF;

    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER promote_to_coordinator_authorization_trigger
BEFORE INSERT ON Project_Membership_Table
FOR EACH ROW
WHEN (NEW.is_coordinator = TRUE) -- so ativa o trigger se o user for promovido a coordinator
EXECUTE FUNCTION promote_to_coordinator_authorization();



-- **BR18**. Only a project coordinator can change the project details
CREATE OR REPLACE FUNCTION project_coordinator_only()
RETURNS TRIGGER AS $$
BEGIN
  IF NEW.idAuthor <> OLD.idAuthor AND NEW.idAuthor IS NOT NULL AND NOT EXISTS (
    SELECT 1
    FROM Project_Membership_Table
    WHERE idUser = NEW.idAuthor
      AND idProject = NEW.idProject
      AND is_coordinator = TRUE
  ) THEN
    RAISE EXCEPTION 'Only project coordinators can make changes to the project.';
  END IF;
  RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER project_coordinator_trigger
BEFORE INSERT OR UPDATE ON Project_Table
FOR EACH ROW
EXECUTE FUNCTION project_coordinator_only();



-- **BR19**. A member of a project can only comment on a task if he is assigned to it
CREATE OR REPLACE FUNCTION task_comment_authorization()
RETURNS TRIGGER AS $$
DECLARE
    is_member BOOLEAN;
BEGIN
    SELECT TRUE INTO is_member
    FROM Assigned_Table
    WHERE idTask = NEW.idTask AND idUser = NEW.idUser
    LIMIT 1;

    IF NOT is_member THEN
        RAISE EXCEPTION 'Only assigned members can comment on the task.';
    END IF;

    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER task_comment_authorization_trigger
BEFORE INSERT ON Comment_Table
FOR EACH ROW
EXECUTE FUNCTION task_comment_authorization();



-- **BR20**. A user cannot post in a project if he is not a member of that project
CREATE OR REPLACE FUNCTION post_in_own_projects()
RETURNS TRIGGER AS $$
BEGIN
  IF NEW.idAuthor IS NOT NULL AND NEW.idProject IS NOT NULL THEN
    IF NOT NEW.idAuthor IN (
      SELECT idUser
      FROM Project_Membership_Table
      WHERE idProject = NEW.idProject
    ) THEN
      RAISE EXCEPTION 'You can only post in projects you belong to.';
    END IF;
  END IF;
  RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER post_in_own_projects_trigger
BEFORE INSERT ON Post_Table
FOR EACH ROW
EXECUTE FUNCTION post_in_own_projects();



-- **BR21**. A user cannot create a task in a project if he is not a member of that project
CREATE OR REPLACE FUNCTION create_tasks_in_own_projects()
RETURNS TRIGGER AS $$
BEGIN
  IF NEW.idAuthor IS NOT NULL AND NEW.idProject IS NOT NULL THEN
    IF NOT NEW.idAuthor IN (
      SELECT idUser
      FROM Project_Membership_Table
      WHERE idProject = NEW.idProject
    ) THEN
      RAISE EXCEPTION 'You can only create tasks in projects you belong to.';
    END IF;
  END IF;
  RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER create_tasks_in_own_projects_trigger
BEFORE INSERT ON Task_Table
FOR EACH ROW
EXECUTE FUNCTION create_tasks_in_own_projects();



-- **BR22**. Only a coordinator of a project can delete the project
-- in 2 parts
-- only a coordinator can delete the project
CREATE OR REPLACE FUNCTION coordinator_can_delete_project()
RETURNS TRIGGER AS $$
BEGIN
  IF OLD.idProject IS NOT NULL AND OLD.idAuthor IS NOT NULL THEN
    IF NOT EXISTS (
      SELECT 1
      FROM Project_Membership_Table
      WHERE idUser = OLD.idAuthor
      AND idProject = OLD.idProject
      AND is_coordinator = TRUE
    ) THEN
      RAISE EXCEPTION 'Only project coordinators can delete a project.';
    END IF;
  END IF;
  RETURN OLD;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER coordinator_delete_project_trigger
BEFORE DELETE ON Project_Table
FOR EACH ROW
EXECUTE FUNCTION coordinator_can_delete_project();

-- delete erverything associated with the project
CREATE OR REPLACE FUNCTION delete_project_details()
RETURNS TRIGGER AS $$
BEGIN
    -- apagar equipa
    DELETE FROM Project_Membership_Table WHERE idProject = OLD.idProject;
    
    -- apagar logbook
    DELETE FROM Logbook_Table WHERE idProject = OLD.idProject;
    
    -- apagas posts
    DELETE FROM Post_Table WHERE idProject = OLD.idProject;
    
    -- apagar tasks
    DELETE FROM Task_Table WHERE idProject = OLD.idProject;
    
    -- apagar notificaçoes
    DELETE FROM Notification_Table WHERE idProject = OLD.idProject;

    RETURN OLD;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER delete_project_details_trigger
BEFORE DELETE ON Project_Table
FOR EACH ROW
EXECUTE FUNCTION delete_project_details();



--**BR23**. A user can only delete a task if he is the author of that task or a coordinator of that project
-- in 2 parts
-- only a coordinator or author can delete the task
CREATE OR REPLACE FUNCTION author_or_coordinator_can_delete_task()
RETURNS TRIGGER AS $$
BEGIN
  IF OLD.idAuthor IS NOT NULL AND OLD.idAuthor = current_setting('jwt.claims.user_id')::INTEGER THEN
    RETURN OLD;  -- deixa o author apagar a task
  END IF;

  IF OLD.idProject IS NOT NULL THEN
    IF current_setting('jwt.claims.user_id')::INTEGER IN (
      SELECT idUser
      FROM Project_Membership_Table
      WHERE idProject = OLD.idProject
      AND is_coordinator = TRUE
    ) THEN
      RETURN OLD;  -- deixa o coordinator apagar a task
    ELSE
      RAISE EXCEPTION 'Only the task author or a project coordinator can delete the task.';
    END IF;
  END IF;

  RETURN NULL;  -- de resto nao deixa apagar
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER author_or_coordinator_delete_task_trigger
BEFORE DELETE ON Task_Table
FOR EACH ROW
EXECUTE FUNCTION author_or_coordinator_can_delete_task();

-- delete everything associated with the task

CREATE OR REPLACE FUNCTION delete_comments_on_task_delete()
RETURNS TRIGGER AS $$
BEGIN
    DELETE FROM Comment_Table
    WHERE idPost IN (SELECT idPost FROM Post_Table WHERE idTask = OLD.idTask);

    RETURN OLD;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER delete_task_comments
BEFORE DELETE ON Task_Table
FOR EACH ROW
EXECUTE FUNCTION delete_comments_on_task_delete();

```

### A.2. Database population

Here is a small part of the database population script. The full script is available in the repository.

```sql
INSERT INTO User_Table (username, name, email, password, description, date_of_entry, date_of_birth, image, sex, private, admin)
VALUES 
    ('user1', 'John Doe', 'user1@example.com', 'password1', 'Description for user1', '2023-10-25', '1990-01-01', 'image1.jpg', 'M', false, false),
    ('user2', 'Jane Doe', 'user2@example.com', 'password2', 'Description for user2', '2023-10-25', '1985-02-15', 'image2.jpg', 'F', true, false),
    ('user3', 'Bob Smith', 'user3@example.com', 'password3', 'Description for user3', '2023-10-25', '1998-07-30', 'image3.jpg', 'M', false, true);


INSERT INTO Blocked_Table (idBlocked)
VALUES 
    (1),
    (5);

NSERT INTO Follows_Table (idFollowed, idFollower)
VALUES 
    (2, 1),
    (3, 2),
    (4, 3);



INSERT INTO Project_Table (name, archived, category, description, date_of_creation, idAuthor)
VALUES 
    ('Project 1', false, 'business', 'Description for Project 1', '2023-10-25', 2),
    ('Project 2', false, 'research', 'Description for Project 2', '2023-10-25', 7),
    ('Project 3', false, 'management', 'Description for Project 3', '2023-10-25', 9);


INSERT INTO Project_Membership_Table (idUser, idProject, is_coordinator)
VALUES 
    (1, 19, true),
    (2, 19, false),
    (3, 20, false);



INSERT INTO Logbook_Table (date, actions, idProject)
VALUES 
    ('2023-10-25', 'create task', 19),
    ('2023-10-26', 'assign task', 20),
	('2023-10-26', 'create task', 20);

INSERT INTO Post_Table (content, date, media, idAuthor, idProject)
VALUES 
    ('Content for post 1', '2023-10-25', 'media1.jpg', 10, 21),
    ('Content for post 2', '2023-10-26', 'media2.jpg', 12, 20),
    ('Content for post 3', '2023-10-27', 'media3.jpg', 13, 20);


INSERT INTO Task_Table (name, description, status, date, priority, idProject, idAuthor)
VALUES 
    ('Task 1', 'Description for Task 1', 'unfinished', '2023-10-25', 'high', 19, 22),
    ('Task 2', 'Description for Task 2', 'unfinished', '2023-10-26', 'medium', 20, 15);

INSERT INTO Assigned_Table (idTask, idUser)
VALUES 
    (1, 8),
    (1, 9),
    (1, 21),
    (2, 14),
    (2, 15);


INSERT INTO Comment_Table (content, date, idUser, idPost)
VALUES 
    ('Comment 1', '2023-10-25', 1, 1),
    ('Comment 2', '2023-10-26', 2, 2);

INSERT INTO DirectMessage_Table (content, date, read, sender, receiver)
VALUES 
    ('Message 1', '2023-10-25', false, 1, 2),
    ('Message 2', '2023-10-26', false, 2, 1),
    ('Message 3', '2023-10-27', false, 3, 4);

INSERT INTO Notification_Table (date, notification_type, idUser, idNotified, idProject)
VALUES 
    ('2023-10-25', 'follow request', 2, 1, null),
    ('2023-10-26', 'following', 3, 2, null),
    ('2023-10-27', 'unfollow', 4, 3, null);

INSERT INTO Report_Table (reason, date, target, idProject, idUser, idReporter, idAdmin)
VALUES 
    ('Harassment', '2023-10-25', 'user', null, 1, 9, 3),
    ('Spam', '2023-10-27', 'user', null, 5, 14, 3);




```
---


## Revision history

GROUP23145, 25/10/2023
***
* Bruno Pinto da Silva Drumond - up201202666@up.pt
* Gonçalo Pedro Nadais de Pinho - up202108672@up.pt
* João Pacheco Veiga Dias da Silva - up202108713@up.pt
* Maria Sofia Vasconcelos e Sousa Minnemann - up202007342@up.pt (Editor)