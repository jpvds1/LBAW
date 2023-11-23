-- criar

DROP SCHEMA IF EXISTS lbaw23145 CASCADE;
CREATE SCHEMA IF NOT EXISTS lbaw23145;
SET search_path to lbaw23145;

DROP TABLE IF EXISTS Users;
DROP TABLE IF EXISTS Blocked;
DROP TABLE IF EXISTS Follows;
DROP TABLE IF EXISTS Projects;
DROP TABLE IF EXISTS ProjectMemberships;
DROP TABLE IF EXISTS Logbooks;
DROP TABLE IF EXISTS Posts;
DROP TABLE IF EXISTS Tasks;
DROP TABLE IF EXISTS Assigned;
DROP TABLE IF EXISTS Comments;
DROP TABLE IF EXISTS DirectMessages;
DROP TABLE IF EXISTS Notifications;
DROP TABLE IF EXISTS Reports;

-- Create ENUMs
CREATE TYPE category_types AS ENUM('business', 'product development', 'service development', 'research', 'management', 'not defined');
CREATE TYPE action_types AS ENUM('create task', 'assign task', 'complete task', 'delete task', 'add member', 'remove member', 'promote member', 'demote Project_coordinator', 'change description', 'archive');
CREATE TYPE status_types AS ENUM('unfinished', 'finished', 'in progress', 'idle');
CREATE TYPE priority_types AS ENUM('low', 'medium', 'high');


-- Create the Users table
CREATE TABLE Users (
    idUser serial PRIMARY KEY,
    username VARCHAR(30) NOT NULL UNIQUE,
	name VARCHAR(30),
    email VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(200) NOT NULL,
    description VARCHAR(400),
    date_of_entry DATE NOT NULL CHECK (date_of_entry <= CURRENT_DATE),
    date_of_birth DATE NOT NULL CHECK (date_of_birth <= CURRENT_DATE),
    image VARCHAR(100),
    blocked BOOLEAN NOT NULL DEFAULT false,
    sex CHAR(1),
    private BOOLEAN NOT NULL DEFAULT false,
    admin BOOLEAN NOT NULL DEFAULT false
);

/*
-- Create the blocked table
CREATE TABLE Blocked (
   idBlocked INTEGER REFERENCES Users(idUser) ON UPDATE CASCADE,
   PRIMARY KEY (idBlocked)
);
*/


-- Create the Follows table
CREATE TABLE Follows (
    idFollows serial PRIMARY KEY,
    idFollowed INTEGER NOT NULL REFERENCES Users(idUser),
    idFollower INTEGER NOT NULL REFERENCES Users(idUser)
);

-- Create the Projects table
CREATE TABLE Projects (
    idProject serial PRIMARY KEY,
    name VARCHAR(30) NOT NULL,
    archived BOOLEAN NOT NULL DEFAULT false,
    category category_types NOT NULL,
    description VARCHAR(400) NOT NULL,
    date_of_creation DATE NOT NULL CHECK (date_of_creation <= CURRENT_DATE),
    idAuthor INTEGER NOT NULL REFERENCES Users(idUser) ON UPDATE CASCADE
);

--Creates the ProjectMemberships table
CREATE TABLE ProjectMemberships (
    idMembership serial PRIMARY KEY,
    idUser INTEGER NOT NULL REFERENCES Users(idUser) ON UPDATE CASCADE,
    idProject INTEGER NOT NULL REFERENCES Projects(idProject) ON UPDATE CASCADE,
    is_coordinator BOOLEAN DEFAULT false
);

-- Create the Logbooks table
CREATE TABLE Logbooks (
    idLogbook serial PRIMARY KEY,
    date DATE NOT NULL CHECK (date <= CURRENT_DATE),
    actions action_types NOT NULL,
    idProject INTEGER NOT NULL REFERENCES Projects(idProject) ON UPDATE CASCADE
);

-- Create the Posts table
CREATE TABLE Posts (
    idPost serial PRIMARY KEY,
    content VARCHAR(400) NOT NULL,
    date DATE NOT NULL CHECK (date <= CURRENT_DATE),
    media VARCHAR(100),
    idAuthor INTEGER NOT NULL REFERENCES Users(idUser) ON UPDATE CASCADE,
    idProject INTEGER NOT NULL REFERENCES Projects(idProject) ON UPDATE CASCADE
);

-- Create the Tasks table
CREATE TABLE Tasks (
    idTask serial PRIMARY KEY,
    name VARCHAR(30) NOT NULL,
    description VARCHAR(400) NOT NULL,
    status status_types NOT NULL,
    date DATE NOT NULL CHECK (date <= CURRENT_DATE),
    priority priority_types NOT NULL,
    idProject INTEGER NOT NULL REFERENCES Projects(idProject) ON UPDATE CASCADE,
    idAuthor INTEGER NOT NULL REFERENCES Users(idUser) ON UPDATE CASCADE
);

-- Create the Assigned table
CREATE TABLE Assigned (
    idAssignment serial PRIMARY KEY,
    idTask INTEGER NOT NULL REFERENCES Tasks(idTask) ON UPDATE CASCADE,
    idUser INTEGER NOT NULL REFERENCES Users(idUser) ON UPDATE CASCADE
);

-- Create the Comments table
CREATE TABLE Comments (
    idComment serial PRIMARY KEY,
    content VARCHAR(400) NOT NULL,
    date DATE NOT NULL CHECK (date <= CURRENT_DATE),
    idUser INTEGER NOT NULL REFERENCES Users(idUser) ON UPDATE CASCADE,
    idTask INTEGER NOT NULL REFERENCES Tasks(idTask) ON UPDATE CASCADE
);

-- Create the DirectMessages table
CREATE TABLE DirectMessages (
    idDirect_Message serial PRIMARY KEY,
    content VARCHAR(400) NOT NULL,
    date DATE NOT NULL CHECK (date <= CURRENT_DATE),
    read BOOLEAN NOT NULL DEFAULT false,
    sender INTEGER NOT NULL REFERENCES Users(idUser) ON UPDATE CASCADE,
    receiver INTEGER NOT NULL REFERENCES Users(idUser) ON UPDATE CASCADE
);

-- Create the Notifications table
CREATE TABLE Notifications (
    idNotification serial PRIMARY KEY,
    date DATE NOT NULL CHECK (date <= CURRENT_DATE),
    notification_type VARCHAR(100) NOT NULL CHECK (
        (notification_type IN ('follow request', 'following', 'unfollow', 'ban', 'promoted') AND idUser IS NOT NULL) OR
        (notification_type IN ('task assigned', 'coordinator change', 'task completed', 'accepted into project') AND idProject IS NOT NULL)
    ),
    idUser INTEGER REFERENCES Users(idUser) ON UPDATE CASCADE,
    idNotified INTEGER NOT NULL REFERENCES Users(idUser) ON UPDATE CASCADE,
    idProject INTEGER REFERENCES Projects(idProject) ON UPDATE CASCADE
);

CREATE TABLE Reports (
    idReport serial PRIMARY KEY,
    reason VARCHAR(400) NOT NULL,
    date DATE NOT NULL CHECK (date <= CURRENT_DATE),
    target VARCHAR(20) NOT NULL CHECK (
        (target = 'project' AND idProject IS NOT NULL) OR
        (target = 'user' AND idUser IS NOT NULL)
    ),
    idProject INTEGER REFERENCES Projects(idProject) ON UPDATE CASCADE,
    idUser INTEGER REFERENCES Users(idUser) ON UPDATE CASCADE,
    idReporter INTEGER NOT NULL REFERENCES Users(idUser) ON UPDATE CASCADE,
    idAdmin INTEGER NOT NULL REFERENCES Users(idUser) ON UPDATE CASCADE
);

-- INDEXES

--notification user hash table
CREATE INDEX idx_user_notifications on Notifications USING hash(idNotified);

--task author hash table
CREATE INDEX idx_authorID_task ON Tasks USING hash(idAuthor);

-- post author hash table
CREATE INDEX idx_userID_post ON Posts USING hash(idAuthor);


-- USER DEFINED FUNCTIONS

CREATE OR REPLACE FUNCTION fnUserID(username TEXT) RETURNS INTEGER AS $$
BEGIN 
	RETURN (Select idUser FROM Users WHERE username = username);
END $$
LANGUAGE plpgsql;


CREATE OR REPLACE FUNCTION fnProjectID(projectName TEXT) RETURNS INTEGER AS $$
BEGIN 
	RETURN (Select idProject FROM Projects WHERE name = projectName);
END $$
LANGUAGE plpgsql;


CREATE OR REPLACE FUNCTION fnTaskID(taskName TEXT, projectName Text) RETURNS INTEGER AS $$
BEGIN 
	RETURN (Select idTask FROM Tasks WHERE name = taskName AND idProject = fnProjectID(projectName));
END $$
LANGUAGE plpgsql;


-- FULL TEXT SEARCH

-- FTS for Users
-- Add column 'tsvectors' to 'Users' to store computed tsvectors
ALTER TABLE Users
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

-- Create a trigger before insert or update on 'Users'
CREATE TRIGGER user_FTS
BEFORE INSERT OR UPDATE ON Users
FOR EACH ROW
EXECUTE PROCEDURE user_FTS();

-- Create a GIN index for ts_vectors
CREATE INDEX user_FTS ON Users USING GIN(tsvectors);



-- FTS for Projects
-- Add column 'tsvectors' to 'Projects' to store computed tsvectors
ALTER TABLE Projects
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

-- Create a trigger before insert or update on 'Projects'
CREATE TRIGGER project_FTS
BEFORE INSERT OR UPDATE ON Projects
FOR EACH ROW
EXECUTE PROCEDURE project_FTS();

-- Create a GIN index for ts_vectors
CREATE INDEX project_FTS ON Projects USING GIN(tsvectors);


ALTER TABLE Tasks
ADD COLUMN tsvectors TSVECTOR;


-- Create a function to automatically update tsvectors
CREATE FUNCTION task_FTS() RETURNS TRIGGER AS $$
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

-- Create a trigger before insert or update on 'Tasks'
CREATE TRIGGER task_FTS
BEFORE INSERT OR UPDATE ON Tasks
FOR EACH ROW
EXECUTE PROCEDURE task_FTS();

-- Create a GIN index for ts_vectors
CREATE INDEX task_FTS ON Tasks USING GIN(tsvectors);



-- TRIGGERS


-- **BR10**. Each project must have at least one project coordinator
-- divided em 3 triggers
-- When a  user creates a project,  he automatically becomes a coordinator of the project
CREATE OR REPLACE FUNCTION set_project_coordinator()
RETURNS TRIGGER AS $$
BEGIN
  INSERT INTO ProjectMemberships (idUser, idProject, is_coordinator)
  VALUES (NEW.idAuthor, NEW.idProject, TRUE);
  RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER set_project_coordinator_trigger
AFTER INSERT ON Projects
FOR EACH ROW
EXECUTE FUNCTION set_project_coordinator();

-- A coordinator cant leave a project or demote to project member if he is the only coordinator
CREATE OR REPLACE FUNCTION check_coordinator()
RETURNS TRIGGER AS $$
BEGIN
    IF OLD.is_coordinator AND (
        (SELECT COUNT(*) FROM ProjectMemberships WHERE idProject = OLD.idProject AND is_coordinator = TRUE) <= 1
    ) THEN
        RAISE EXCEPTION 'A coordinator can only be demoted or leave if there are other coordinators in the project.';
    END IF;

    RETURN OLD;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER coordinator_demotion_leave_check
BEFORE UPDATE ON ProjectMemberships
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
    FROM ProjectMemberships
    WHERE idUser = OLD.idUser AND is_coordinator = TRUE;

    -- ver se o user banido era o unico coordenador
    IF project_id IS NOT NULL THEN
        SELECT COUNT(*) INTO coordinator_count
        FROM ProjectMemberships
        WHERE idProject = project_id AND is_coordinator = TRUE;

        -- se sim dar promote a outro membro
        IF coordinator_count = 1 THEN
            SELECT idUser INTO new_coordinator_id
            FROM ProjectMemberships
            WHERE idProject = project_id AND is_coordinator = FALSE
            ORDER BY random()
            LIMIT 1;

            IF new_coordinator_id IS NOT NULL THEN
                UPDATE ProjectMemberships
                SET is_coordinator = TRUE
                WHERE idUser = new_coordinator_id AND idProject = project_id;
            END IF;
        END IF;
    END IF;

    RETURN OLD;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER banned_coordinator_trigger
AFTER DELETE ON Users
FOR EACH ROW
EXECUTE FUNCTION banned_coordinator();



-- **BR11** A user can only create tasks in a project if he is a member of that project
CREATE OR REPLACE FUNCTION can_create_tasks()
RETURNS TRIGGER AS $$
BEGIN
  IF NEW.idAuthor IS NOT NULL AND NEW.idProject IS NOT NULL THEN
    IF NOT NEW.idAuthor IN (
      SELECT idUser
      FROM ProjectMemberships
      WHERE idProject = NEW.idProject
    ) THEN
      RAISE EXCEPTION 'You can only create tasks in projects you belong to.';
    END IF;
  END IF;
  RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER can_create_tasks_trigger
BEFORE INSERT ON Tasks
FOR EACH ROW
EXECUTE FUNCTION can_create_tasks();



-- **BR13**. A user can change the status of a task if he is a assigned to it or is the author of the task
CREATE OR REPLACE FUNCTION task_status_change_authorization()
RETURNS TRIGGER AS $$
BEGIN
    IF NOT EXISTS (
        SELECT 1
        FROM Assigned
        WHERE idTask = NEW.idTask AND idUser = NEW.idAuthor
        OR
        EXISTS (
            SELECT 1
            FROM Tasks
            WHERE idTask = NEW.idTask AND idAuthor = NEW.idAuthor
        )
        OR
        EXISTS (
            SELECT 1
            FROM ProjectMemberships
            WHERE idProject = NEW.idProject AND idUser = NEW.idAuthor AND is_coordinator = TRUE
        )
    ) THEN
        RAISE EXCEPTION 'A member can only change the status of a task if they are assigned to it.';
    END IF;
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER task_status_change_authorization_trigger
BEFORE UPDATE ON Tasks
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
BEFORE INSERT ON Follows
FOR EACH ROW
EXECUTE FUNCTION prevent_self_follow();



-- **BR15**. A user cannot follow another user if he is already following that user
CREATE OR REPLACE FUNCTION prevent_duplicate_follow()
RETURNS TRIGGER AS $$
DECLARE
    follow_count INTEGER;
BEGIN
    SELECT COUNT(*) INTO follow_count
    FROM Follows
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
BEFORE INSERT ON Follows
FOR EACH ROW
EXECUTE FUNCTION prevent_duplicate_follow();



-- **BR17**. A user can only promote another user to project coordinator if he is a project coordinator
CREATE OR REPLACE FUNCTION promote_to_coordinator_authorization()
RETURNS TRIGGER AS $$
BEGIN
    SELECT is_coordinator INTO NEW.is_coordinator
    FROM ProjectMemberships
    WHERE idProject = NEW.idProject AND idUser = NEW.idUser;

    IF NEW.is_coordinator <> TRUE THEN
        RAISE EXCEPTION 'A user can only promote another user to coordinator if they are a coordinator.';
    END IF;

    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER promote_to_coordinator_authorization_trigger
BEFORE INSERT ON ProjectMemberships
FOR EACH ROW
WHEN (NEW.is_coordinator = TRUE) -- so ativa o trigger se o user for promovido a coordinator
EXECUTE FUNCTION promote_to_coordinator_authorization();



-- **BR18**. Only a project coordinator can change the project details
CREATE OR REPLACE FUNCTION project_coordinator_only()
RETURNS TRIGGER AS $$
BEGIN
  IF NEW.idAuthor <> OLD.idAuthor AND NEW.idAuthor IS NOT NULL AND NOT EXISTS (
    SELECT 1
    FROM ProjectMemberships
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
BEFORE INSERT OR UPDATE ON Projects
FOR EACH ROW
EXECUTE FUNCTION project_coordinator_only();



-- **BR19**. A member of a project can only comment on a task if he is assigned to it
CREATE OR REPLACE FUNCTION task_comment_authorization()
RETURNS TRIGGER AS $$
DECLARE
    is_member BOOLEAN;
BEGIN
    SELECT TRUE INTO is_member
    FROM Assigned
    WHERE idTask = NEW.idTask AND idUser = NEW.idUser
    LIMIT 1;

    IF NOT is_member THEN
        RAISE EXCEPTION 'Only assigned members can comment on the task.';
    END IF;

    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER task_comment_authorization_trigger
BEFORE INSERT ON Comments
FOR EACH ROW
EXECUTE FUNCTION task_comment_authorization();



-- **BR20**. A user cannot post in a project if he is not a member of that project
CREATE OR REPLACE FUNCTION post_in_own_projects()
RETURNS TRIGGER AS $$
BEGIN
  IF NEW.idAuthor IS NOT NULL AND NEW.idProject IS NOT NULL THEN
    IF NOT NEW.idAuthor IN (
      SELECT idUser
      FROM ProjectMemberships
      WHERE idProject = NEW.idProject
    ) THEN
      RAISE EXCEPTION 'You can only post in projects you belong to.';
    END IF;
  END IF;
  RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER post_in_own_projects_trigger
BEFORE INSERT ON Posts
FOR EACH ROW
EXECUTE FUNCTION post_in_own_projects();



-- **BR21**. A user cannot create a task in a project if he is not a member of that project
CREATE OR REPLACE FUNCTION create_tasks_in_own_projects()
RETURNS TRIGGER AS $$
BEGIN
  IF NEW.idAuthor IS NOT NULL AND NEW.idProject IS NOT NULL THEN
    IF NOT NEW.idAuthor IN (
      SELECT idUser
      FROM ProjectMemberships
      WHERE idProject = NEW.idProject
    ) THEN
      RAISE EXCEPTION 'You can only create tasks in projects you belong to.';
    END IF;
  END IF;
  RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER create_tasks_in_own_projects_trigger
BEFORE INSERT ON Tasks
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
      FROM ProjectMemberships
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
BEFORE DELETE ON Projects
FOR EACH ROW
EXECUTE FUNCTION coordinator_can_delete_project();

-- delete erverything associated with the project
CREATE OR REPLACE FUNCTION delete_project_details()
RETURNS TRIGGER AS $$
BEGIN
    -- apagar equipa
    DELETE FROM ProjectMemberships WHERE idProject = OLD.idProject;
    
    -- apagar logbook
    DELETE FROM Logbooks WHERE idProject = OLD.idProject;
    
    -- apagas posts
    DELETE FROM Posts WHERE idProject = OLD.idProject;
    
    -- apagar tasks
    DELETE FROM Tasks WHERE idProject = OLD.idProject;
    
    -- apagar notificaçoes
    DELETE FROM Notifications WHERE idProject = OLD.idProject;

    RETURN OLD;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER delete_project_details_trigger
BEFORE DELETE ON Projects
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
      FROM ProjectMemberships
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
BEFORE DELETE ON Tasks
FOR EACH ROW
EXECUTE FUNCTION author_or_coordinator_can_delete_task();

-- delete everything associated with the task

CREATE OR REPLACE FUNCTION delete_comments_on_task_delete()
RETURNS TRIGGER AS $$
BEGIN
    DELETE FROM Comments
    WHERE idPost IN (SELECT idPost FROM Posts WHERE idTask = OLD.idTask);

    RETURN OLD;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER delete_task_comments
BEFORE DELETE ON Tasks
FOR EACH ROW
EXECUTE FUNCTION delete_comments_on_task_delete();

-- povoar

INSERT INTO Users (username, name, email, password, description, date_of_entry, date_of_birth, image, sex, private, admin)
VALUES 
    ('user1', 'John Doe', 'user1@example.com', '$2y$10$OQxUmxZ0y8EJEpAi8Btgo.VGTDxL51wYSA35hRK01584eY2Rsxf/K', 'Description for user1', '2023-10-25', '1990-01-01', 'image1.jpg', 'M', false, true),
    ('user2', 'Jane Doe', 'user2@example.com', '$2y$10$OQxUmxZ0y8EJEpAi8Btgo.VGTDxL51wYSA35hRK01584eY2Rsxf/K', 'Description for user2', '2023-10-25', '1985-02-15', 'image2.jpg', 'F', true, false),
    ('user3', 'Bob Smith', 'user3@example.com', 'password3', 'Description for user3', '2023-10-25', '1998-07-30', 'image3.jpg', 'M', false, true),
    ('user4', 'Samantha Johnson', 'user4@example.com', 'password4', 'Description for user4', '2023-10-25', '1982-11-10', 'image4.jpg', 'F', true, false),
    ('user5', 'Michael Brown', 'user5@example.com', 'password5', 'Description for user5', '2023-10-25', '1995-04-20', 'image5.jpg', 'M', false, false),
    ('user6', 'Emily Davis', 'user6@example.com', 'password6', 'Description for user6', '2023-10-25', '2000-09-05', 'image6.jpg', 'F', false, false),
    ('user7', 'David Wilson', 'user7@example.com', '$2y$10$OQxUmxZ0y8EJEpAi8Btgo.VGTDxL51wYSA35hRK01584eY2Rsxf/K', 'Description for user7', '2023-10-25', '1993-03-25', 'image7.jpg', 'M', true, false),
    ('user8', 'Olivia Taylor', 'user8@example.com', 'password8', 'Description for user8', '2023-10-25', '1989-06-15', 'image8.jpg', 'F', true, true),
    ('user9', 'Ethan Anderson', 'user9@example.com', 'password9', 'Description for user9', '2023-10-25', '1996-08-08', 'image9.jpg', 'M', false, false),
    ('user10', 'Ava Martinez', 'user10@example.com', 'password10', 'Description for user10', '2023-10-25', '1987-12-05', 'image10.jpg', 'F', false, false),
    ('user11', 'Liam Thomas', 'user11@example.com', 'password11', 'Description for user11', '2023-10-25', '1994-01-02', 'image11.jpg', 'M', true, false),
    ('user12', 'Emma Hernandez', 'user12@example.com', 'password12', 'Description for user12', '2023-10-25', '1997-02-18', 'image12.jpg', 'F', true, false),
    ('user13', 'Noah Moore', 'user13@example.com', 'password13', 'Description for user13', '2023-10-25', '1986-06-21', 'image13.jpg', 'M', false, false),
    ('user14', 'Sophia Davis', 'user14@example.com', 'password14', 'Description for user14', '2023-10-25', '1983-09-14', 'image14.jpg', 'F', false, true),
    ('user15', 'Mason Johnson', 'user15@example.com', 'password15', 'Description for user15', '2023-10-25', '1991-04-03', 'image15.jpg', 'M', true, false),
    ('user16', 'Isabella Wilson', 'user16@example.com', 'password16', 'Description for user16', '2023-10-25', '1988-10-27', 'image16.jpg', 'F', true, false),
    ('user17', 'Logan Smith', 'user17@example.com', 'password17', 'Description for user17', '2023-10-25', '1999-03-07', 'image17.jpg', 'M', false, false),
    ('user18', 'Avery Taylor', 'user18@example.com', 'password18', 'Description for user18', '2023-10-25', '1984-05-11', 'image18.jpg', 'F', false, false),
    ('user19', 'Elijah Brown', 'user19@example.com', 'password19', 'Description for user19', '2023-10-25', '1992-08-22', 'image19.jpg', 'M', true, true),
    ('user20', 'Charlotte Davis', 'user20@example.com', 'password20', 'Description for user20', '2023-10-25', '1997-12-17', 'image20.jpg', 'F', true, false),
    ('user21', 'Carter Martinez', 'user21@example.com', 'password21', 'Description for user21', '2023-10-25', '1996-01-30', 'image21.jpg', 'M', false, false),
    ('user22', 'Luna Hernandez', 'user22@example.com', 'password22', 'Description for user22', '2023-10-25', '1995-02-14', 'image22.jpg', 'F', false, false),
    ('user23', 'Jackson Moore', 'user23@example.com', 'password23', 'Description for user23', '2023-10-25', '1981-07-26', 'image23.jpg', 'M', true, false),
    ('user24', 'Mia Davis', 'user24@example.com', 'password24', 'Description for user24', '2023-10-25', '1980-11-09', 'image24.jpg', 'F', true, false),
    ('user25', 'Aiden Wilson', 'user25@example.com', 'password25', 'Description for user25', '2023-10-25', '1998-09-03', 'image25.jpg', 'M', false, false);


INSERT INTO Follows (idFollowed, idFollower)
VALUES 
    (2, 1),
    (3, 2),
    (4, 3),
    (5, 4),
    (6, 5),
    (7, 6),
    (8, 7),
    (9, 8),
    (10, 9),
    (11, 10),
    (12, 11),
    (13, 12),
    (14, 13),
    (15, 14),
    (16, 15),
    (17, 16),
    (18, 17),
    (19, 18),
    (20, 19),
    (21, 20),
    (22, 21),
    (23, 22),
    (24, 23),
    (25, 24);



INSERT INTO Projects (name, archived, category, description, date_of_creation, idAuthor)
VALUES 
    ('Project 1', false, 'business', 'Description for Project 1', '2023-10-25', 2),
    ('Project 2', false, 'research', 'Description for Project 2', '2023-10-25', 7),
    ('Project 3', false, 'management', 'Description for Project 3', '2023-10-25', 9);



INSERT INTO ProjectMemberships (idUser, idProject, is_coordinator)
VALUES 
    (2, 2, false),
    (2, 3, false),
    (3, 1, false),
    (4, 1, true),
    (5, 1, false),
    (6, 1, false),
    (7, 1, false),
    (8, 1, true),
    (9, 1, true),
    (10, 2, false),
    (11, 2, false),
    (12, 2, true),
    (13, 2, false),
    (14, 2, false),
    (15, 2, true),
    (16, 2, false),
    (17, 2, true),
    (18, 3, false),
    (19, 3, false),
    (20, 3, true),
    (21, 3, false),
    (22, 3, true),
    (23, 3, true),
    (24, 3, false),
    (25, 3, false);



INSERT INTO Logbooks (date, actions, idProject)
VALUES 
    ('2023-10-25', 'create task', 1),
    ('2023-10-26', 'assign task', 2),
	('2023-10-26', 'create task', 2),
	('2023-10-26', 'add member', 3),
	('2023-10-26', 'add member', 3);



INSERT INTO Posts (content, date, media, idAuthor, idProject)
VALUES 
    ('Content for post 1', '2023-10-25', 'media1.jpg', 10, 2),
    ('Content for post 2', '2023-10-26', 'media2.jpg', 12, 2),
    ('Content for post 3', '2023-10-26', 'media3.jpg', 20, 3);



INSERT INTO Tasks (name, description, status, date, priority, idProject, idAuthor)
VALUES 
    ('Task 1', 'Description for Task 1', 'unfinished', '2023-10-25', 'high', 1, 8),
    ('Task 2', 'Description for Task 2', 'unfinished', '2023-10-26', 'medium', 2, 15),
    ('Implementar Tasks', 'A implementacao das tasks vai ser um processo arduo e doloroso, but we keep movin and shmoovin', 'unfinished', '2023-11-21', 'high', 1, 2);



INSERT INTO Assigned (idTask, idUser)
VALUES 
    (1, 7),
    (1, 8),
    (1, 9),
    (2, 14),
    (2, 15);



INSERT INTO Comments (content, date, idUser, idTask)
VALUES 
    ('Comment 1', '2023-10-25', 7, 1),
    ('Comment 2', '2023-10-25', 8, 1),
    ('Comment 3', '2023-10-25', 9, 1),
    ('Comment 3', '2023-10-25', 9, 1),
    ('Comment 3', '2023-10-25', 9, 1),
    ('Comment 4', '2023-10-26', 14, 2),
    ('Comment 5', '2023-10-26', 15, 2);



INSERT INTO DirectMessages (content, date, read, sender, receiver)
VALUES 
    ('Message 1', '2023-10-25', false, 1, 2),
    ('Message 2', '2023-10-25', false, 2, 1),
    ('Message 3', '2023-10-25', false, 3, 4),
    ('Message 4', '2023-10-25', false, 4, 3),
    ('Message 5', '2023-10-25', false, 5, 6),
    ('Message 6', '2023-10-26', false, 6, 5),
    ('Message 7', '2023-10-26', false, 7, 8),
    ('Message 8', '2023-10-26', false, 8, 7),
    ('Message 9', '2023-10-26', false, 9, 10),
    ('Message 10', '2023-10-26', false, 10, 9);



INSERT INTO Notifications (date, notification_type, idUser, idNotified, idProject)
VALUES 
    ('2023-10-25', 'follow request', 2, 1, null),
    ('2023-10-25', 'following', 3, 2, null),
    ('2023-10-25', 'unfollow', 4, 3, null),
    ('2023-10-25', 'ban', 14, 1, null),
    ('2023-10-25', 'promoted', 17, 15, null),
    ('2023-10-25', 'task assigned', null, 6, 1);



INSERT INTO Reports (reason, date, target, idProject, idUser, idReporter, idAdmin)
VALUES 
    ('Harassment', '2023-10-25', 'user', null, 1, 9, 3),
    ('Spam', '2023-10-25', 'user', null, 5, 14, 3);
