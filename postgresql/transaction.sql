--UPGRADE MEMBER TO COORDINATOR

CREATE OR REPLACE FUNCTION promote_member_to_coordinator_with_transaction(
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


--DEMOTION TRANSACTION
CREATE OR REPLACE FUNCTION demote_coordinator_to_member_with_transaction(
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


--deleted/blocked user
CREATE OR REPLACE FUNCTION delete_user_with_transaction(user_id INT)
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
