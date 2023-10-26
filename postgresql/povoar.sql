INSERT INTO User_Table (username, name, email, password, description, date_of_entry, date_of_birth, image, sex, private, admin)
VALUES 
    ('user1', 'John Doe', 'user1@example.com', 'password1', 'Description for user1', '2023-10-25', '1990-01-01', 'image1.jpg', 'M', false, false),
    ('user2', 'Jane Doe', 'user2@example.com', 'password2', 'Description for user2', '2023-10-25', '1985-02-15', 'image2.jpg', 'F', true, false),
    ('user3', 'Bob Smith', 'user3@example.com', 'password3', 'Description for user3', '2023-10-25', '1998-07-30', 'image3.jpg', 'M', false, true),
    ('user4', 'Samantha Johnson', 'user4@example.com', 'password4', 'Description for user4', '2023-10-25', '1982-11-10', 'image4.jpg', 'F', true, false),
    ('user5', 'Michael Brown', 'user5@example.com', 'password5', 'Description for user5', '2023-10-25', '1995-04-20', 'image5.jpg', 'M', false, false),
    ('user6', 'Emily Davis', 'user6@example.com', 'password6', 'Description for user6', '2023-10-25', '2000-09-05', 'image6.jpg', 'F', false, false),
    ('user7', 'David Wilson', 'user7@example.com', 'password7', 'Description for user7', '2023-10-25', '1993-03-25', 'image7.jpg', 'M', true, false),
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



INSERT INTO Blocked_Table (idBlocked)
VALUES 
    (1),
    (5);



INSERT INTO Follows_Table (idFollowed, idFollower)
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
    (25, 24),
    (26, 25);



INSERT INTO Project_Table (name, archived, category, description, date_of_creation, idAuthor)
VALUES 
    ('Project 1', false, 'business', 'Description for Project 1', '2023-10-25', 2),
    ('Project 2', false, 'research', 'Description for Project 2', '2023-10-25', 7),
    ('Project 3', false, 'management', 'Description for Project 3', '2023-10-25', 9);



INSERT INTO Project_Membership_Table (idUser, idProject, is_coordinator)
VALUES 
    (1, 19, true),
    (2, 19, false),
    (3, 20, false),
    (4, 20, true),
    (5, 21, false),
    (6, 21, false),
    (7, 19, false),
    (8, 19, true),
    (9, 19, true),
    (10, 21, false),
    (11, 20, false),
    (12, 20, true),
    (13, 20, false),
    (14, 20, false),
    (15, 20, true),
    (16, 21, false),
    (17, 21, true),
    (18, 20, false),
    (19, 20, false),
    (20, 20, true),
    (21, 19, false),
    (22, 19, true),
    (23, 20, true),
    (24, 21, false),
    (25, 20, false);



INSERT INTO Logbook_Table (date, actions, idProject)
VALUES 
    ('2023-10-25', 'create task', 19),
    ('2023-10-26', 'assign task', 20),
	('2023-10-26', 'create task', 20),
	('2023-10-26', 'add member', 21),
	('2023-10-26', 'add member', 21);



INSERT INTO Post_Table (content, date, media, idAuthor, idProject)
VALUES 
    ('Content for post 1', '2023-10-25', 'media1.jpg', 10, 21),
    ('Content for post 2', '2023-10-26', 'media2.jpg', 12, 20),
    ('Content for post 3', '2023-10-27', 'media3.jpg', 13, 20),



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
    ('Comment 2', '2023-10-26', 2, 2),
    ('Comment 3', '2023-10-27', 3, 3),
    ('Comment 4', '2023-10-28', 4, 4),
    ('Comment 5', '2023-10-29', 5, 5);



INSERT INTO DirectMessage_Table (content, date, read, sender, receiver)
VALUES 
    ('Message 1', '2023-10-25', false, 1, 2),
    ('Message 2', '2023-10-26', false, 2, 1),
    ('Message 3', '2023-10-27', false, 3, 4),
    ('Message 4', '2023-10-28', false, 4, 3),
    ('Message 5', '2023-10-29', false, 5, 6),
    ('Message 6', '2023-10-30', false, 6, 5),
    ('Message 7', '2023-10-31', false, 7, 8),
    ('Message 8', '2023-11-01', false, 8, 7),
    ('Message 9', '2023-11-02', false, 9, 10),
    ('Message 10', '2023-11-03', false, 10, 9);



INSERT INTO Notification_Table (date, notification_type, idUser, idNotified, idProject)
VALUES 
    ('2023-10-25', 'follow request', 2, 1, null),
    ('2023-10-26', 'following', 3, 2, null),
    ('2023-10-27', 'unfollow', 4, 3, null),
    ('2023-10-28', 'ban', 5, 4, null),
    ('2023-10-29', 'promoted', 6, 5, null),
    ('2023-10-30', 'task assigned', null, 6, 1),
    ('2023-10-31', 'coordinator change', null, 7, 2),
    ('2023-11-01', 'task completed', null, 8, 3),
    ('2023-11-02', 'accepted into project', null, 9, 4),
    ('2023-11-03', 'follow request', 10, 7, null),
    ('2023-11-04', 'following', 11, 8, null),
    ('2023-11-05', 'unfollow', 12, 9, null),
    ('2023-11-06', 'ban', 13, 10, null),
    ('2023-11-07', 'promoted', 14, 11, null),
    ('2023-11-08', 'task assigned', null, 12, 5),
    ('2023-11-09', 'coordinator change', null, 13, 6),
    ('2023-11-10', 'task completed', null, 14, 7),
    ('2023-11-11', 'accepted into project', null, 15, 8),
    ('2023-11-12', 'follow request', 16, 17, null),
    ('2023-11-13', 'following', 17, 16, null),
    ('2023-11-14', 'unfollow', 18, 19, null);



INSERT INTO Report_Table (reason, date, target, idProject, idUser, idReporter, idAdmin)
VALUES 
    ('Harassment', '2023-10-25', 'user', null, 1, 9, 3),
    ('Spam', '2023-10-27', 'user', null, 5, 14, 3);
