-- INDEXES

--notification user hash table
CREATE INDEX idx_user_notifications on Notification_Table USING hash(idNotified);

--task author hash table
CREATE INDEX idx_authorID_task ON Task_Table USING hash(idAuthor);

-- post author hash table
CREATE INDEX idx_userID_post ON Post_Table USING hash(idAuthor);