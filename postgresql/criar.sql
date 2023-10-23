CREATE SCHEMA lbaw23145
SET search_path to lbaw23145

DROP TABLE IF EXISTS User_Table;
DROP TABLE IF EXISTS Follows_Table;
DROP TABLE IF EXISTS Project_Table;
DROP TABLE IF EXISTS Team_Table;
DROP TABLE IF EXISTS Logbook_Table;
DROP TABLE IF EXISTS Post_Table;
DROP TABLE IF EXISTS Task_Table;
DROP TABLE IF EXISTS Assigned_Table;
DROP TABLE IF EXISTS Comment_Table;
DROP TABLE IF EXISTS DirectMessage_Table;
DROP TABLE IF EXISTS Notification_Table;

-- Create ENUMs
CREATE TYPE perms AS ENUM('Authenticated', 'Project_member', 'Project_coordinator', 'Admin');
CREATE TYPE ctg AS ENUM('business', 'product development', 'service development', 'research', 'management', 'not defined');
CREATE TYPE act AS ENUM('create task', 'assign task', 'complete task', 'delete task', 'add member', 'remove member', 'promote member', 'demote Project_coordinator', 'change description', 'archive');
CREATE TYPE stat AS ENUM('unfinished', 'finished', 'in progress', 'idle');
CREATE TYPE prio AS ENUM('low', 'medium', 'high');
CREATE TYPE notif_type AS ENUM('follow request', 'following', 'unfollow', 'ban', 'promoted', 'task assigned', 'coordinator change', 'completed task', 'accepted into project');


-- Create the User_Table table
CREATE TABLE User_Table (
    idUser serial PRIMARY KEY,
    username TEXT NOT NULL UNIQUE,
	name TEXT,
    email TEXT NOT NULL UNIQUE,
    password TEXT NOT NULL,
    description TEXT,
    date_of_entry DATE NOT NULL CHECK (date_of_entry <= CURRENT_DATE),
    date_of_birth DATE NOT NULL CHECK (date_of_birth <= CURRENT_DATE),
    image TEXT,
    gender TEXT,
    private BOOLEAN DEFAULT false,
    permissions perms CHECK ('perms' IN ('Authenticated', 'Project_member', 'Project_coordinator', 'Admin'))
);

-- Create the Follows_Table table
CREATE TABLE Follows_Table (
    --idFollow serial PRIMARY KEY,
    idFollowed INT REFERENCES User_Table(idUser),
    idFollower INT REFERENCES User_Table(idUser)
);

-- Create the Project_Table table
CREATE TABLE Project_Table (
    idProject serial PRIMARY KEY,
    name TEXT NOT NULL,
    archived BOOLEAN DEFAULT false,
    category ctg CHECK ('ctg' IN ('business', 'product development', 'service development', 'research', 'management', 'not defined')),
    description TEXT NOT NULL,
    date_of_creation DATE NOT NULL CHECK (date_of_creation <= CURRENT_DATE)
);

-- Create the Team_Table table
CREATE TABLE Team_Table (
    idTeam serial PRIMARY KEY,
    idProject INT REFERENCES Project_Table(idProject),
    idMember INT REFERENCES User_Table(idUser)
);

-- Create the Logbook_Table table
CREATE TABLE Logbook_Table (
    idLogbook serial PRIMARY KEY,
    date DATE NOT NULL CHECK (date <= CURRENT_DATE),
    actions act CHECK ('act' IN ('create task', 'assign task', 'complete task', 'delete task', 'add member', 'remove member', 'promote member', 'demote Project_coordinator', 'change description', 'archive')),
    idProject INT REFERENCES Project_Table(idProject)
);

-- Create the Post_Table table
CREATE TABLE Post_Table (
    idPost serial PRIMARY KEY,
    content TEXT NOT NULL,
    date DATE NOT NULL CHECK (date <= CURRENT_DATE),
    media TEXT,
    idUser INT REFERENCES User_Table(idUser),
    idProject INT REFERENCES Project_Table(idProject)
);

-- Create the Task_Table table
CREATE TABLE Task_Table (
    idTask serial PRIMARY KEY,
    name TEXT NOT NULL,
    description TEXT NOT NULL,
    status stat DEFAULT 'unfinished',
    date DATE NOT NULL CHECK (date <= CURRENT_DATE),
    priority prio CHECK ('prio' IN ('low', 'medium', 'high')),
    idProject INT REFERENCES Project_Table(idProject),
    idCoordinator INT REFERENCES User_Table(idUser)
);

-- Create the Assigned_Table table
CREATE TABLE Assigned_Table (
    idAssignment serial PRIMARY KEY,
    idTask INT REFERENCES Task_table(idTask),
    idUser INT REFERENCES User_Table(idUser)
);

-- Create the Comment_Table table
CREATE TABLE Comment_Table (
    idComment serial PRIMARY KEY,
    content TEXT NOT NULL,
    date DATE NOT NULL CHECK (date <= CURRENT_DATE),
    idUser INT REFERENCES User_Table(idUser),
    idPost INT REFERENCES Post_Table(idPost)
);

-- Create the DirectMessage_Table table
CREATE TABLE DirectMessage_Table (
    idDirect_Message serial PRIMARY KEY,
    content TEXT NOT NULL,
    date DATE NOT NULL CHECK (date <= CURRENT_DATE),
    read BOOLEAN DEFAULT false,
    sender INT REFERENCES User_Table(idUser),
    receiver INT REFERENCES User_Table(idUser)
);

-- Create the Notification_Table table
CREATE TABLE Notification_Table (
    idNotification serial PRIMARY KEY,
    date DATE NOT NULL CHECK (date <= CURRENT_DATE),
    notification_type notif_type CHECK ('notif_type' IN ('follow request', 'following', 'unfollow', 'ban', 'promoted', 'task assigned', 'coordinator change', 'completed task', 'accepted into project')),
    idUser INT REFERENCES User_Table(idUser),
    idProject INT REFERENCES Project_Table(idProject)
);


-- INDEXES

CREATE INDEX idx_user_id
on User_Table(idUser);


-- USER DEFINED FUNCTIONS

CREATE OR REPLACE FUNCTION fnUserID(username TEXT) RETURNS INTEGER AS $$
BEGIN 
	RETURN (Select idUser FROM User_Table WHERE username = username);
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
           setweight(to_tsvector('simple', NEW.email), 'B')
       );
   END IF;
   IF TG_OP = 'UPDATE' THEN
       IF (NEW.username <> OLD.username OR NEW.email <> OLD.email) THEN
           NEW.tsvectors = (
               setweight(to_tsvector('simple', NEW.username), 'A') ||
               setweight(to_tsvector('simple', NEW.email), 'B')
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

-- Add column 'tsvectors' to 'Project_Table' to store computed tsvectors
ALTER TABLE Project_Table
ADD COLUMN tsvectors TSVECTOR;


-- FTS for Projects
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
       IF (NEW.username <> OLD.username OR NEW.email <> OLD.email) THEN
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