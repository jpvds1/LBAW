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
EXECUTE FUNCTION set_project_coordinator();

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