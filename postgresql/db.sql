-- criar

DROP SCHEMA IF EXISTS lbaw23145 CASCADE;
CREATE SCHEMA IF NOT EXISTS lbaw23145;
SET search_path to lbaw23145;

DROP TABLE IF EXISTS Users;
DROP TABLE IF EXISTS Blocked;
DROP TABLE IF EXISTS Follows;
DROP TABLE IF EXISTS Projects;
DROP TABLE IF EXISTS FavoriteProjects;
DROP TABLE IF EXISTS ProjectMemberships;
DROP TABLE IF EXISTS Logbooks;
DROP TABLE IF EXISTS Posts;
DROP TABLE IF EXISTS Tasks;
DROP TABLE IF EXISTS Assigned;
DROP TABLE IF EXISTS Comments;
DROP TABLE IF EXISTS DirectMessages;
DROP TABLE IF EXISTS Notifications;
DROP TABLE IF EXISTS Reports;
DROP TABLE IF EXISTS Blocks;
DROP TABLE IF EXISTS Appeals;

-- Create ENUMs
CREATE TYPE category_types AS ENUM('business', 'product development', 'service development', 'research', 'management', 'not defined');
CREATE TYPE action_types AS ENUM('create task', 'edit task', 'assign task', 'unassign task', 'complete task', 'revert task status', 'delete task', 'add member', 'remove member', 'promote member', 'demote member', 'change description', 'archive', 'unarchive', 'create project', 'leave project', 'edit project');
CREATE TYPE status_types AS ENUM('unfinished', 'finished', 'in progress', 'idle');
CREATE TYPE priority_types AS ENUM('low', 'medium', 'high');


-- Create the Users table
CREATE TABLE Users (
    idUser serial PRIMARY KEY,
    username VARCHAR(30) NOT NULL UNIQUE,
	name VARCHAR(30),
    email VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(200),
    description VARCHAR(400),
    date_of_entry DATE NOT NULL CHECK (date_of_entry <= CURRENT_DATE),
    date_of_birth DATE NOT NULL CHECK (date_of_birth <= CURRENT_DATE),
    image VARCHAR(100),
    deleted BOOLEAN NOT NULL DEFAULT false,
    private BOOLEAN NOT NULL DEFAULT false,
    admin BOOLEAN NOT NULL DEFAULT false,
    idGoogle VARCHAR,
    idGithub VARCHAR,
    remember_token VARCHAR(100)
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
    idFollow serial PRIMARY KEY,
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


-- Create the FavoriteProjects table
CREATE TABLE FavoriteProjects (
    idFavorite serial PRIMARY KEY,
    idUser INTEGER NOT NULL REFERENCES Users(idUser) ON UPDATE CASCADE,
    idProject INTEGER NOT NULL REFERENCES Projects(idProject) ON UPDATE CASCADE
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
    date TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    action action_types NOT NULL,
    idProject INTEGER NOT NULL REFERENCES Projects(idProject) ON UPDATE CASCADE,
    idAuthor INTEGER NOT NULL REFERENCES Users(idUser) ON UPDATE CASCADE,
    description VARCHAR(400) NOT NULL
);

-- Create the Posts table
CREATE TABLE Posts (
    idPost serial PRIMARY KEY,
    content VARCHAR(400) NOT NULL,
    date TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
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
    date TIMESTAMP NOT NULL CHECK (date <= CURRENT_TIMESTAMP),
    read BOOLEAN NOT NULL DEFAULT false,
    sender INTEGER NOT NULL REFERENCES Users(idUser) ON UPDATE CASCADE,
    receiver INTEGER NOT NULL REFERENCES Users(idUser) ON UPDATE CASCADE
);

-- Create the Notifications table
CREATE TABLE Notifications (
    idNotification serial PRIMARY KEY,
    date TIMESTAMP NOT NULL CHECK (date <= CURRENT_TIMESTAMP),
    notification_type VARCHAR(100) NOT NULL CHECK (
        (notification_type IN ('follow request', 'follow', 'unfollow', 'unban', 'direct message') AND idSender IS NOT NULL) OR
        (notification_type IN ('task assigned', 'task unassigned', 'task completed', 'task uncompleted', 'accepted into project', 'promoted', 'demoted', 'invite', 'coordinator change demoted', 'coordinator change promoted') AND idProject IS NOT NULL)
    ),
    idSender INTEGER REFERENCES Users(idUser) ON UPDATE CASCADE,
    idReceiver INTEGER NOT NULL REFERENCES Users(idUser) ON UPDATE CASCADE,
    idProject INTEGER REFERENCES Projects(idProject) ON UPDATE CASCADE,
    idOther INTEGER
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
    idReporter INTEGER NOT NULL REFERENCES Users(idUser) ON UPDATE CASCADE
);

CREATE TABLE Blocks (
    idBlock serial PRIMARY KEY,
    idUser INTEGER NOT NULL REFERENCES Users(idUser) ON UPDATE CASCADE,
    reason VARCHAR(400) NOT NULL,
    date DATE NOT NULL CHECK (date <= CURRENT_DATE)
);


CREATE TABLE Appeals (
    idUser INTEGER PRIMARY KEY REFERENCES Users(idUser) ON UPDATE CASCADE,
    reason VARCHAR(400) NOT NULL,
    date DATE NOT NULL CHECK (date <= CURRENT_DATE)
);

-- INDEXES

--notification user hash table
CREATE INDEX idx_user_notifications on Notifications USING hash(idReceiver);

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
/*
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
*/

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


-- delete everything associated with the task



-- povoar

INSERT INTO Users (username, name, email, password, description, date_of_entry, date_of_birth, private, admin)
VALUES 
    ('user1', 'John Doe', 'user1@example.com', '$2y$10$OQxUmxZ0y8EJEpAi8Btgo.VGTDxL51wYSA35hRK01584eY2Rsxf/K', 'Description for user1', '2023-10-25', '1990-01-01', false, true);
