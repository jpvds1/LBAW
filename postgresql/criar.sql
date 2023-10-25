CREATE SCHEMA lbaw23145
SET search_path to lbaw23145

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
CREATE TYPE notification_user_types AS ENUM('follow request', 'following', 'unfollow', 'ban', 'promoted');
CREATE TYPE notification_project_types AS ENUM('task assigned', 'coordinator change', 'task completed', 'accepted into project');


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
    admin BOOLEAN NOT NULL DEFAULT false,
);

-- Create the blocked table
CREATE TABLE Blocked_Table (
   idBlocked INTEGER REFERENCES users (userID) ON UPDATE CASCADE,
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
    is_coordinator BOOLEAN NOT NULL DEFAULT false,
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
    status status_types NOT NULL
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
    notification_type VARCHAR(256) NOT NULL CHECK (
        (notification_type in notification_user_types AND idUser IS NOT NULL) OR
        (notification_type in notification_project_types AND idProject IS NOT NULL)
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

CREATE INDEX idx_user_notifications on User_Table USING hash(idNotified);

--task author hash table
CREATE INDEX idx_authorID_task ON Task_Table USING hash(idAuthor);

-- post author hash table
CREATE INDEX idx_userID_post ON Post_Table USING hash(idAuthor);                                                  ||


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
-- Add column 'tsvectors' to 'Project_Table' to store computed tsvectors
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
-- Add column 'tsvectors' to 'User_Table' to store computed tsvectors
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