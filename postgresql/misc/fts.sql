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