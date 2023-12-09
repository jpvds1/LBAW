# EAP: Architecture Specification and Prototype

The TeamUP is a project management website that is dedicated to simplify the way teams collaborate, plan and execute projects. Our intuitive design and powerfull features will make team management effortless as team members will be able to share information and communicate with ease while keeping track of their tasks, ensuring the workflow is as straightforward as possible. 

## A7: Web Resources Specification

In this artifact is the overview of the modules, permissions, and OpenAPI specification of the TeamUp web application.

### 1. Overview

 This section provides an overview of the complete web application, identifying and briefly describing modules.

|Module Name|Description|
|-----------|-----------|
|M01: Authentication| Web resources related to the users authentication and registration, including login, logout, and registration.|
|M02: User| Web resources related to viewing the user information, manipulating their own notifications, reporting an user, the projects page and editing the user information.|
|M03: Project| Web resources related to creating a project, adding and removing members, viewing the project information and page, editing the project information, deleting the project, report project and archive the project.|
|M04: Task| Web resources related to creating a task, viewing the task information, managing the task, deleting the task and commenting on the task.|
|M05: Comment| Web resources related to creating a comment, viewing the comment information and deleting the comment.|
|M06: Post| Web resources related to creating a post, viewing the post information and deleting the post.|
|M07: Search| Web resources related to searching for a project, task and user.|
|M08: Administration| Web resources related to the administration of the website, including the user management, project management and report management.|

<p style="text-align: center"> Table X: TeamUp Overview </p>

### 2. Permissions

Permissions used in the TeamUp web application.

|Identification| Permission|Description|
|--------------|-----------|-----------|
|VST| Visitor| Permissions of an unauthenticated user.|
|USR| User| Permissions of an authenticated user.|
|MBR| Member| Permissions of a member of a project.|
|OWN| Owner| Permissions of the owner of a profile, task or post.|
|CRD| Coordinator| Permissions of the coordinator of a project.|
|ADM| Administrator| Permissions of an administrator of the website.|

<p style="text-align: center"> Table X: TeamUp Permissions </p>


### 3. OpenAPI Specification

This section provides the [TeamUp OpenAPI specification](https://git.fe.up.pt/lbaw/lbaw2324/lbaw23145/-/blob/main/a7_openapi.yaml) , including the web resources, their properties, and access permissions.




```yaml
openapi: 3.0.0

info:
 version: '1.0'
 title: 'LBAW TeamUp Web API'
 description: 'Web Resources Specification (A7) for Teamup'

servers:
- url: http://lbaw23145.lbaw.fe.up.pt
 description: Production server

externalDocs:
 description: Find more info here.
 url: https://web.fe.up.pt/~ssn/wiki/teach/lbaw/medialib/a07

tags:
 - name: 'M01: Authentication'
 - name: 'M02: User'
 - name: 'M03: Project'
 - name: 'M04: Task'
 - name: 'M05: Comment'
 - name: 'M06: Post'
 - name: 'M07: Search'
 - name: 'M08: Adminnistration'
 - name: 'M09: API'



paths:

########################## AUTENTICATION ##########################

######## LOGIN ########

 /login:

  get:
    operationId: R101
    summary: 'R101: Login Form'
    description: 'Provide login form. Access: VST'
    tags:
      - 'M01: Authentication'

    responses:
      '200':
        description: 'Ok. Show Log-in UI'
        
  post:
    operationId: R102
    summary: 'R102: Login Action'
    description: 'Processes the login form submission. Access: VST'
    tags:
      - 'M01: Authentication'

    requestBody:
      required: true
      content:
        application/x-www-form-urlencoded:
          schema:
            type: object
            properties:
              email:          # <!--- form field name
                type: string
                format: email
              password:    # <!--- form field name
                type: string
                format: password
            required:
                - email
                - password

    responses:
      '302':
        description: 'Redirect after processing the login credentials.'
        headers:
          Location:
            schema:
              type: string
            examples:
              302Success:
                description: 'Successful authentication. Redirect to home.'
                value: '/home'
              302Error:
                description: 'Failed authentication. Redirect to login form.'
                value: '/login'

######## LOGOUT ########


 /logout:

  post:
    operationId: R103
    summary: 'R103: Logout Action'
    description: 'Logout the current authenticated user. Access: USR, ADM'
    tags:
      - 'M01: Authentication'

    responses:
      '302':
        description: 'Redirect after processing logout.'
        headers:
          Location:
            schema:
              type: string
            examples:
              302Success:
                description: 'Successful logout. Redirect to login form.'
                value: '/login'

######## REGISTER ########

 /register:

  get:
    operationId: R104
    summary: 'R104: Register Form'
    description: 'Provide new user registration form. Access: VST'
    tags:
      - 'M01: Authentication'
    responses:
      '200':
        description: 'Ok. Show Sign-Up UI'

  post:
    operationId: R105
    summary: 'R105: Register Action'
    description: 'Processes the new user registration form submission. Access: VST'
    tags:
      - 'M01: Authentication'

    requestBody:
      required: true
      content:
        application/x-www-form-urlencoded:
          schema:
            type: object
            properties:
              username:
                type: string
              email:
                type: string
                format: email
              date_of_birth:
                type: string
                format: date
              password:
                type: string
                format: password
              password_confirmation:
                type: string
                format: password
            required:
              - username
              - email
              - date_of_birth
              - password
              - password_confirmation

    responses:
      '302':
        description: 'Redirect after processing the new user information.'
        headers:
          Location:
            schema:
              type: string
            examples:
              302Success:
                description: 'Successful authentication. Redirect to user profile.'
                value: '/home'
              302Failure:
                description: 'Failed authentication. Redirect to login form.'
                value: '/register'

######## REGISTER ########

 /sendemail:
  post:
      operationId: R106
      summary: 'R106 : Send Email Action'
      description: 'Sends an email with a validation token. Access: VST'
      tags:
        - 'M01: Authentication'

      requestBody:
        required: true
        content:
          application/x-www-form-urlencoded:
            schema:
              type: object
              properties:
                e-mail:
                  type: string 
              required:
                - email
               
      responses:
        '200':
          description: 'Success, received a token on your email.'
        '404':
          description: 'Error.'

######### RECOVER PASSWORD #########

 /recoverPassword:

  post:
    operationId: R107
    summary: 'R107 : Recover Password Action'
    description: 'Changes the current password after receiving the validation token. Access: VST'
    tags:
      - 'M01: Authentication'

    requestBody:
      required: true
      content:
        application/x-www-form-urlencoded:
          schema:
            type: object
            properties:
              token:
                type: string
              password:
                type: string
                format: password
              password_confirmation:
                type: string
                format: password
            required:
              - token
              - password
              - password_confirmation
    responses:
      '200':
        description: 'Your password has been changed successfully.'
      '404':
        description: 'Error.'

########################## USER ##########################

######## USER PROFILE ########

 /user/{id}:

  get:
    operationId: R201
    summary: 'R201: View user profile'
    description: 'Show the individual user profile. Access: USR, ADM, VST'
    tags:
      - 'M02: User'

    parameters:
      - in: path
        name: id
        schema:
          type: integer
        required: true

    responses:
      '200':
        description: 'Ok. Show User Profile UI'
      '302'
        description: 'Redirect after processing the user profile information.'
        headers:
          Location:
            schema:
              type: string
            examples:
              302Failure:
                description: 'Failure, redirect to login.'
                value: '/login'

######## USER EDIT ########

 /user/{id}/edit:

  get:
    operationId: R202
    summary: 'R202: Edit user profile'
    description: 'Show the individual user profile edit form. Access: OWN'
    tags:
      - 'M02: User'

    responses:
      '200':
        description: 'Ok. Show User Profile Edit UI'
      '302'
        description: 'Unauthorized. Not the owner of the profile.'
        headers:
          Location:
            schema:
              type: string
            examples:
              302Failure:
                description: 'Unauthorized, redirect to user profile.'
                value: '/user/{id}'

  post:
    operationId: R203
    summary: 'R203: Edit user profile action'
    description: 'Processes the user profile edit form submission. Access: OWN'
    tags:
      - 'M02: User'

    requestBody:
      required: true
      content:
        application/x-www-form-urlencoded:
          schema:
            type: object
            properties:
              username:
                type: string
              name:
                type: string
              email:
                type: string
                format: email
              password:
                type: string
                format: password
              password_confirmation:
                type: string
                format: password
              description:
                type: string
              image:
                type: string
                format: binary
              private:
                type: boolean
            required:
              - username
              - name
              - email
              - private

    responses:
      '302'
        description: 'Redirect after processing the user profile information.'
        headers:
          Location:
            schema:
              type: string
            examples:
              302Success:
                description: 'Successful edit. Redirect to user profile.'
                value: '/user/{id}'
              302Failure:
                description: 'Failed edit. Redirect to user profile edit form.'
                value: '/user/edit'

######## USER VIEW HOMEPAGE ########
 
 /home:

  get:
    operationId: R204
    summary: 'R204: View user homepage'
    description: 'Show the individual user homepage. Access: USR, ADM'
    tags:
      - 'M02: User'

    responses:
      '200':
        description: 'Ok. Show User Homepage UI'
      '302'
        description: 'Redirect after processing the user profile information.'
        headers:
          Location:
            schema:
              type: string
            examples:
              302Failure:
                description: 'Failure, redirect to login.'
                value: '/login'

######### DELETE #########

 /user/delete:

  post:
    operationId: R205
    summary: 'R205: Delete an user.'
    description: 'Delete user on admin page. Access: ADM'
    tags:
      - 'M02: User'

    requestBody:
        required: true
        content:
          application/x-www-form-urlencoded:
            schema:
              type: object
              properties:
                id:
                  type: integer
              required:
                - id

    responses:
      '200':
        description: 'Ok. You can delete this user.'
      '403':
        description: 'Forbiden action.'

######### NOTIFICATIONS #########

 /home/notifications:

  get:
    operationId: R206
    summary: 'R206: User notifications page.'
    description: 'Shows user notifications page. Access: USR, ADM'
    tags:
      - 'M02: User'

    responses:
      '200':
        description: 'OK. Show the user notifications page.'
      '302':
        description: 'Redirect if user is not logged in'
        headers:
          Location:
            schema:
              type: string
            example:
              302Failure:
                description: 'Failure. User not logged in.'
          
######### NOTIFICATION DELETE #########

 /notification/delete:

  post:
    operationId: R207
    summary: 'R207: Deletes a notification.'
    description: 'Deletes a notification. Access: USR, ADM'
    tags:
      - 'M02: User'

    requestBody:
      required: true
      content:
        application/x-www-form-urlencoded:
          schema:
            type: object
            properties:
              id:
                type: integer
            required:
              - id

    responses:
      '200':
        description: 'Ok. Notification deleted.'
      '403':
        description: 'Forbiden action.'
 
######### NOTIFICATION UPDATE #########

 /notification/update:

  post:
    operationId: R208
    summary: 'R208: Updates a notification.'
    description: 'Updates the notification info. Access: USR, ADM'
    tags:
      - 'M02: User'

    requestBody:
      required: true
      content:
        application/x-www-form-urlencoded:
          schema:
            type: object
            properties:
              id:
                type: integer
            required:
              - id

    responses:
      '200':
        description: 'Ok. Notification updated.'
      '403':
        description: 'Forbiden action.'
    
######### HELP PAGE #########

 /help:

  get:
    operationId: R209
    summary: 'R209: Help static page'
    description: 'Show Help Page. Access USR, ADM, VST'
    tags:
      - 'M02: User'

    responses:
      '200':
        description: 'OK. Show the about page.'
    
######### FAQ PAGE #########

 /faq:

  get:
    operationId: R210
    summary: 'R210: About FAQ page'
    description: 'Show FAQ Page. Access USR, ADM, VST'
    tags:
      - 'M02: User'

    responses:
      '200':
        description: 'OK. Show the about page.'

########################## PROJECT ##########################

######## PROJECT CREATE ########

 /project/create:

  post:
  opperationId: R301
  summary: 'R301: Create project action'
  description: 'Create Project. Access: USR'
  tags:
    - 'M03: Project'

  requestBody:
    required: true
    content:
      application/x-www-form-urlencoded:
        schema:
          type: object
          properties:
            name:
              type: string
            category:
              type: string
            description:
              type: string              
          required:
            - name
            - description
      
  responses:
    '302':
      description: 'Redirect after processing the project information.'
      headers:
        Location:
          schema:
            type: string
          examples:
            302Success:
              description: 'Successful creation. Redirect to project page.'
              value: '/project/{id}'
            302Failure:
              description: 'Failed creation. Redirect to project creation form.'
              value: '/project/create'
        

######## PROJECT VIEW ########

 /project/{id}:

  get:
    operationId: R302
    summary: 'R302: View project'
    description: 'Show the individual project page. Access: MBR, CRD, ADM, VST'
    tags:
      - 'M03: Project'

    parameters:
      - in: path
        name: id
        schema:
          type: integer
        required: true

    responses:
      '200':
        description: 'Ok. Show Project Page UI'
      '302'
        description: 'Redirect after processing the project information.'
        headers:
          Location:
            schema:
              type: string
            examples:
              302Failure:
                description: 'Failure, redirect to login.'
                value: '/login'

######## PROJECT EDIT########

 /project/{id}/edit:

  get:
    operationId: R303
    summary: 'R303: Edit project'
    description: 'Shows the edit project page. Access: CRD'
    tags:
      - 'M03: Project'

    parameters:
    - in: query
      name: id
      description: 'Project ID'
      schema:
        type: integer
      required: true

    responses:
      '200':
        description: 'Can edit, show edit project UI.'
      '401':
        description: 'Not coordinator, you cannot edit this project.'
        headers:
          Location:
            schema:
              type: string
            examples:
              401Success:
                description: 'Unauthorized. Redirect to project page.'
                value: '/project/{id}'

  post:
    operationId: R304
    summary: 'R304: Edit project action'
    description: 'Processes the edit project form submission. Access: CRD'
    tags:
      - 'M03: Project'

    requestBody:
      required: true
      content:
        application/x-www-form-urlencoded:
          schema:
            type: object
            properties:
              name:
                type: string
              category:
                type: string
              description:
                type: string
            required:
              - name
              - description
        
    responses:
      '302':
        description: 'Redirect after processing the project information.'
        headers:
          Location:
            schema:
              type: string
            examples:
              302Success:
                description: 'Successful edit. Redirect to project page.'
                value: '/project/{id}'
              302Failure:
                description: 'Failed edit. Redirect to project edit form.'
                value: '/project/{id}/edit'

################## PROJECT LEAVE ####################

 /project/leave:

  post:
    operationId: R305
    summary: 'R305: Leave project'
    description: 'Leave project. Access: MBR'
    tags:
      - 'M03: Project'

    requestBody:
      required: true
      content:
        application/x-www-form-urlencoded:
          schema:
            type: object
            properties:
              project_id:
                type: integer
              user_id: 
                type: integer
            required:
              - user_id
              - project_id

    responses:
      '200':
        description: 'Ok. Leave project complete.'
      '401':
        description: 'Unauthorized.'

################## PROJECT DELETE ####################

 /project/delete:

  post:
    operationId: R306
    summary: 'R306: Project delete action'
    description: 'Delete Project. Access: CRD, ADM'
    tags:
      - 'M03: Project'

    requestBody:
      required: true
      content:
        application/x-www-form-urlencoded:
          schema:
            type: object
            properties:
              project_id:
                type: integer
            required:
              - project_id

    responses:
      '200':
        description: 'Ok. Deleted complete.'
      '401':
        description: 'Unauthorized. You cannot delete this project.'

######## PROJECT GIVE COORDINATOR ROLE ########
    
 /project/{id}/giveCoordinator:

  post:
        operationId: R307
        summary: 'R307: Turn member into coordinator'
        description: 'Turn member into coordinator. Access: CRD'
        tags:
          - 'M03: Project'

        requestBody:
          required: true
          content:
            application/x-www-form-urlencoded:
              schema:
                type: object
                properties:
                  ptoject_id:
                    type: integer
                  user_id: 
                    type: integer
                required:
                  - user_id
                  - project_id

        responses:
          '302':
            description: 'Redirect after processing giving the coordinator role.'
            headers:
              Location:
                schema:
                  type: string
                example:
                  302Success:
                    description: 'Successful. Redirect to project page with new coordinator.'
                    value: '/project/{id}'
                  302Failure:
                    description: 'Failed. Redirect again to previous page without changing anything'

################## PROJECT REMOVE MEMBER ####################

 /project/{id}/removeMember:

  post:
    operationId: R308
    summary: 'R308: Remove member action'
    description: 'Remove project member. Access: CRD'
    tags:
      - 'M03: Project'

    requestBody:
      required: true
      content:
        application/x-www-form-urlencoded:
          schema:
            type: object
            properties:
              project_id:
                type: integer
              user_id: 
                type: integer
            required:
              - user_id
              - project_id

    responses:
      '200':
        description: 'Ok. Remove complete.'
      '401':
        description: 'Unauthorized. You cannot remove this member'

######## PROJECT INVITE ########

#### SEND INVITE ####
  
 /project/invite:

  post:
      operationId: R309
      summary: 'R309: Invite to project'
      description: 'Invite to project. Access: CRD'
      tags:
        - 'M03: Project'

      requestBody:
        required: true
        content:
          application/x-www-form-urlencoded:
            schema:
              type: object
              properties:
                project_id:
                  type: integer
                user_id: 
                  type: integer
              required:
                - user_id
                - project_id

      responses:
        '200':
          description: 'Ok. Invitation complete.'
        '401':
          description: 'Unauthorized.'

#### PROJECT CANCEL INVITE ####

 /project/{id}/cancelInvite:

  post:
    operationId: R310
    summary: 'R310: Cancel invitation'
    description: 'Cancel invitation. Access: CRD'
    tags:
      - 'M03: Project'

    requestBody:
      required: true
      content:
        application/x-www-form-urlencoded:
          schema:
            type: object
            properties:
              project_id:
                type: integer
              user_id: 
                type: integer
            required:
              - user_id
              - project_id

    responses:
      '200':
        description: 'Ok. Cancel request complete.'
      '401':
        description: 'Unauthorized. You cannot cancel this join request'


#### PROJECT ACCEPT INVITE ####

 /project/{id}/acceptRequest:

  post:
    operationId: R311
    summary: 'R311: Accept project join request'
    description: 'Accept project join request. Access: USR'
    tags:
      - 'M03: Project'

    requestBody:
      required: true
      content:
        application/x-www-form-urlencoded:
          schema:
            type: object
            properties:
              project_id:
                type: integer
              user_id: 
                type: integer
            required:
              - user_id
              - project_id

    responses:
      '200':
        description: 'Ok. Accepted request complete.'
      '401':
        description: 'Unauthorized. You cannot accept this join request'

################## GROUP REJECT INVITE ####################

 /project/{id}/rejectInvite:

  post:
    operationId: R312
    summary: 'R312: Reject invitation'
    description: 'Reject invitation. Access: USR'
    tags:
      - 'M03: Project'

    requestBody:
      required: true
      content:
        application/x-www-form-urlencoded:
          schema:
            type: object
            properties:
              project_id:
                type: integer
              user_id: 
                type: integer
            required:
              - user_id
              - project_id

    responses:
      '200':
        description: 'Ok. Invitation rejected.'
      '401':
        description: 'Unauthorized. You cannot reject this invitation'


########################## TASK ##########################

######## TASK CREATE ########

 /project/{id}/task/create:

  post:
    operationId: R401
    summary: 'R401: Create task action'
    description: 'Create Task. Access: MBR, CRD'
    tags:
      - 'M04: Task'

    parameters:
      - in: path
        name: id
        schema:
          type: integer
        required: true

    requestBody:
      required: true
      content:
        application/x-www-form-urlencoded:
          schema:
            type: object
            properties:
              name:
                type: string
              description:
                type: string
              status:
                type: string
              priority:
                type: integer
            required:
              - name
              - description
              - status
              - priority

    responses:
      '302':
        description: 'Redirect after processing the task information.'
        headers:
          Location:
            schema:
              type: string
            examples:
              302Success:
                description: 'Successful creation. Redirect to task page.'
                value: '/project/{id}/task'
              302Failure:
                description: 'Failed creation. Redirect to task creation form.'
                value: '/project/{id}/task/create'
  
######## TASK VIEW ########

 /project/{id}/task/{id}:

  get:
    operationId: R402
    summary: 'R402: View task'
    description: 'Show the individual task page. Access: MBR, CRD, ADM, VST'
    tags:
      - 'M04: Task'

    parameters:
      - in: path
        name: id
        schema:
          type: integer
        required: true

    responses:
      '200':
        description: 'Ok. Show Task Page UI'
      '302'
        description: 'Redirect after processing the task information.'
        headers:
          Location:
            schema:
              type: string
            examples:
              302Failure:
                description: 'Failure, redirect to login.'
                value: '/login'


  ######## TASK EDIT ########

   /project/{id}/task/{id}/edit:
    
      get:
        operationId: R403
        summary: 'R403: Edit task'
        description: 'Show the individual task edit form. Access: OWN, CRD'
        tags:
          - 'M04: Task'

        parameters:
          - in: path
            name: id
            schema:
              type: integer
            required: true

        responses:
          '200':
            description: 'Ok. Show Task Edit UI'
          '302'
            description: 'Unauthorized. Not assigned to nor the owner of the task.'
            headers:
              Location:
                schema:
                  type: string
                examples:
                  302Failure:
                    description: 'Unauthorized, redirect to task page.'
                    value: '/project/{id}/task/{id}'

      post:
        operationId: R404
        summary: 'R404: Edit task action'
        description: 'Processes the task edit form submission. Access: USR, OWN, CRD'
        tags:
          - 'M04: Task'

        parameters:
          - in: path
            name: id
            schema:
              type: integer
            required: true

        requestBody:
          required: true
          content:
            application/x-www-form-urlencoded:
              schema:
                type: object
                properties:
                  name:
                    type: string
                  description:
                    type: string
                  status:
                    type: string
                  priority:
                    type: integer
                required:
                  - name
                  - description
                  - status
                  - priority

        responses:
          '302':
            description: 'Redirect after processing the task information.'
            headers:
              Location:
                schema:
                  type: string
                examples:
                  302Success:
                    description: 'Successful edit. Redirect to task page.'
                    value: '/project/{id}/task/{id}'
                  302Failure:
                    description: 'Failed edit. Redirect to task edit form.'
                    value: '/project/{id}/task/{id}/edit'

######## TASK EDIT ONLY STATUS ########

 /project/{id}/task/{id}/editStatus:
  post:
    operationId: R405
    summary: 'R405: Edit task status action'
    description: 'Processes the task edit status form submission. Access: USR, OWN, CRD'
    tags:
      - 'M04: Task'

    requestBody:
      required: true
      content:
        application/x-www-form-urlencoded:
          schema:
            type: object
            properties:
              status:
                type: string
            required:
              - status

    responses:
      '200'
        description: 'Edit Status Successfully'
      '403'
        description: 'Forbiden'

########################## COMMENT ##########################

######## COMMENT ON TASK CREATE ########

 /project/{id}/task/{id}/comment_create:

  post:
    operationId: R501
    summary: 'R501: Create comment on task action'
    description: 'Create Comment on Task. Access: MBR, CRD'
    tags:
      - 'M05: Comment'

    requestBody:
      required: true
      content:
        application/x-www-form-urlencoded:
          schema:
            type: object
            properties:
              content:
                type: string
              task_id:
                type: integer
            required:
              - content

    responses:
      '302':
        description: 'Redirect after processing the comment information.'
        headers:
          Location:
            schema:
              type: string
            examples:
              302Success:
                description: 'Successful creation. Redirect to task page.'
                value: '/project/{id}/task/{id}'
              302Failure:
                description: 'Failed creation. Redirect to task page.'
                value: '/project/{id}/task/{id}'

######### DELETE COMMENT #########

 /project/{id}/task/{id}/comment_delete:

  post:
    operationId: R502
    summary: 'R502: Delete comment on task action'
    description: 'Delete Comment on Task. Access: OWN, CRD'
    tags:
      - 'M05: Comment'

    requestBody:
      required: true
      content:
        application/x-www-form-urlencoded:
          schema:
            type: object
            properties:
              id:
                type: integer
            required:
                - id

    responses:
      '200':
        description: 'Redirect after deleting comment.'
      '403':
        description: 'Forbiden action.'

######### EDIT COMMENT #########

 /project/{id}/task/{id}/comment_edit:

  post:
    operationId: R503
    summary: 'R503: Edit comment on task action'
    description: 'Edit Comment on Task. Access: OWN, CRD'
    tags:
      - 'M05: Comment'

    requestBody:
      required: true
      content:
        application/x-www-form-urlencoded:
          schema:
            type: object
            properties:
              id:
                type: integer
              content:
                type: string

    responses:
      '200':
        description: 'Edited successfully.'
      '403':
        description: 'Forbiden action.'

########################## Post ##########################

######## POST CREATE ########

 /project/{id}/post/create:

  post:
    operationId: R601
    summary: 'R601: Create post action'
    description: 'Create Post. Access: MBR, CRD'
    tags:
      - 'M06: Post'

    requestBody:
      required: true
      content:
        application/x-www-form-urlencoded:
          schema:
            type: object
            properties:
              content:
                type: string
              media:
                type: string
                format: binary
              project_id:
                type: integer

    responses:
      '302':
        description: 'Redirect after processing the post information.'
        headers:
          Location:
            schema:
              type: string
            examples:
              302Success:
                description: 'Successful creation. Redirect to project page.'
                value: '/project/{id}'
              302Failure:
                description: 'Failed creation. Redirect to project page.'
                value: '/project/{id}'


########################## SEARCH ##########################
######## SEARCH PROJECTS########

 /api/project:

  get:
    operationId: R701
    summary: 'R701 : Search projects'
    description: 'Search projects. Access: USR, ADM'
    tags:
      - 'M07: Search'

    parameters:
      - in: query
        name: search
        description: 'Search projects'
        schema:
          type: string
        required: true

    responses:
      '200':
        description: 'Success. Returns some HTML text containing a list of projects information'
      '403':
        description: 'Forbiden action. You need to be logged in first'

######## SEARCH USERS ########

 /api/user:

  get:
    operationId: R702
    summary: 'R702 : Search users'
    description: 'Search users. Access: ADM'
    tags:
      - 'M07: Search'

    parameters:
      - in: query
        name: search
        description: 'Search users'
        schema:
          type: string
        required: true

    responses:
      '200':
        description: 'Success. Returns some HTML text containing a list of users information'
      '403':
        description: 'Forbiden action. You need to be an admin'

######## SEARCH TASKS ########

 /api/tasks

  get:
    operationId: R703
    summary: 'R703 : Search tasks'
    description: 'Search tasks. Access: USR, ADM'
    tags:
      - 'M07: Search'

    parameters:
      - in: query
        name: search
        description: 'Search tasks'
        schema:
          type: string
        required: true

    responses:
      '200':
        description: 'Success. Returns some HTML text containing a list of tasks information'
      '403':
        description: 'Forbiden action. You need to be logged in first'

########################## ADMIN ##########################

######## ADMIN PAGE ########

 /admin:

  get:
    operationId: R801
    summary: 'R801: View admin page'
    description: 'Show admin page UI, Access: ADM'
    tags:
      - 'M08: Administration'

    responses:
      '200':
        description: 'OK. Show the admin page UI'
      '403':
        description: 'This action is unauthorized.'

######## BAN USER ########

######### USER BLOCK #########

 /admin/user/ban:

  post:
    operationId: R802
    summary: 'R802: Ban a user from logging in action'
    description: 'Ban a user. Access: ADM'
    tags:
      - 'M08: Administration'

    requestBody:
      required: true
      content:
        application/x-www-form-urlencoded:
          schema:
            type: object
            properties:
              user_id:
                type: integer
            required:
              - user_id

    responses:
      '200':
        description: 'Ok. User banned.'
      '401':
        description: 'Unauthorized. You cannot ban this user.'

######### USER UNBLOCK #########

 /admin/user/unblock:

  post:
    operationId: R803
    summary: 'R803: Unbanning a user from logging in action'
    description: 'Unbanning a user. Access: ADM'
    tags:
      - 'M08: Administration'

    requestBody:
      required: true
      content:
        application/x-www-form-urlencoded:
          schema:
            type: object
            properties:
              user_id:
                type: integer
            required:
              - user_id

    responses:
      '200':
        description: 'Ok. User unbanned.'
      '401':
        description: 'Unauthorized. You cannot unban this user.'

############################################ API ############################################

################## USER VERIFICATION ####################

 /api/userVerify:

  get:
    operationId: R901
    summary: 'R901 : Verify username'
    description: 'Verify if username exists. Access: USR, ADM'
    tags:
      - 'M09: API'

    parameters:
      - in: query
        name: username
        description: 'Username attempt'
        schema:
          type: string
        required: true

    responses:
      '200':
        description: 'Success. Returns an ID of the account with that username'
      '403':
        description: 'Forbiden action. You need to be logged in first'

################## NOTIFICATIONS ####################

 /api/notifications:

  get:
    operationId: R902
    summary: 'R902 : Notifications'
    description: 'Get user notifications. Access: USR'
    tags:
      - 'M09: API'

    parameters:
      - in: query
        name: id
        description: 'Notification type: project, user, all'
        schema:
          type: string
        required: true

    responses:
      '200':
        description: 'Returns some HTML text with a list of information about the notification'
      '403':
        description: 'Forbiden action. You need to be logged in first'
```

---


## A8: Vertical prototype

The vertical prototype includes the implementation of the high priority user stories in the common and theme requirement documents. 
The prototypes includes the implementation of pages of visualization, insertion, edition and search of information.

### 1. Implemented Features

#### 1.1. Implemented User Stories

This sections identifys the user stories that were implemented in the prototype. 

| User Story reference | Name | Priority | Description |
| -------------------- | ---- | -------- | ----------- |
| US1        | Authentication | High     | As a user, I want to be able to authenticate into the website, so that I can browse the projects I am a part of. |
| US2        | Registration | High     | As a user, I want to be able to register an account into the system, so that I can authenticate myself and access the features of the system. |
| US11        | Create Project | High     | As an authenticated user, I want to be able to create a new project, so that I can organize my work and collaborate with my team. |
| US12       | View Project  | High     | As an authenticated user, I want to view my projects, so that I can keep track of their progress and stay up-to-date with their status.    |
| US13       | Logout | High   | As an authenticated user, I want to log out of my account, so that I can protect my privacy and security. |
| US14       | View Profile Page | High      | As an authenticated user, I want to have access to a profile page, so that I can view my personal information, preferences, and settings.|
| US15       | Edit Profile Page | High      | As an authenticated user, I want to be able to change the details of my profile, so that I can keep it up-to-date with relevant information. |
| US45        | Browse Projects | High   | As an administrator, I want to browse projects, so that I can view all the projects in the system, in order to manage them effectively. |
| US46        | View All Project Details  | High   | As an administrator, I want to view the details of any project, so that I can access all the information related to said project and manage it more effectively. |
| US47        | View all users | High      | As an administrator, I want to view all the users in the system, so that I can manage them effectively. |
| US53       | Create Task   | High     | As a project member, I want to be able to create tasks, so that I can organize the work and keep track of everyone's progress. |
| US54       | Manage Tasks  | High     | As a project member, I want to manage tasks, so that I can update them and keep them up-to-date. |
| US55       | View Task Details  | High     | As a project member, I want to be able to view task details, so that I can get more information about the tasks assigned to me and understand their requirements better. |
| US56       | Complete an Assigned Task | High     | As a project member, I want to be able to complete an assigned task, so that I can keep track of my progress and ensure that the project is moving forward. |
| US57       | Search Tasks | High     | As a project member, I want to be able to search for tasks, so that I can quickly find the tasks I need to work on and stay organized.|
| US84       | Add User to Project            | High  | As a project coordinator, I want to be able to add a user to a project, so that I can delegate work to new team members. |
| US48        | Ban Users | Medium      | As an administrator, I want to be able to ban a user, so that I can keep the behavior on the website appropriate. |
| US49        | Unban Users | Medium      | As an administrator, I want to be able to unban a user, so that I can give them a second chance if they have improved their behavior. |
| US59       | Comment on Task  | Medium   | As a project member, I want to be able to comment on a task, so that I can provide additional information, ask questions, and collaborate with my team more effectively. |
| US61       | View Project Team | Medium   | As a project member, I want to be able to view the project team, so that I can see who is working on the project and their roles. |
| US85       | Assign New Coordinator  | Medium   | As a project coordinator, I want to be able to assign new coordinators, so that other members are also able to delegate tasks and responsibilities to other team members. |
| US88       | Remove Project Member | Medium   | As a project coordinator, I need to be able to remove project members, so that I can manage the project team effectively. |
| US87       | Assign Task to Member  | Medium   | As a project coordinator, I want to be able to assign tasks to members, so that I can delegate work and ensure that the project is moving forward efficiently.  |
| US97       | Step Down | Low      | As a project coordinator, I want to be able to step down as a coordinator, so that I can transfer the responsibility and authority of managing the project to another qualified member. |
| US19       | Home Page | Low      | As an authenticated user, I want to be able to go to a home page, so that I can access different parts of the system more easily.          |
| US22       | Edit Profile Page | Low      | As an authenticated user, I want to be able to change the details of my profile, so that I can keep it up-to-date with relevant information. |
| US44       | Project Categories | Low      | As an authenticated user, I want to view the category of each project I belong to, so that I can easily recognize the projects I intend to work on. |
| US97       | Step Down | Low      | As a project coordinator, I want to be able to step down as a coordinator, so that I can transfer the responsibility and authority of managing the project to another qualified member. |

<p style="text-align: center"> Table X: TeamUP vertical prototype implemented user stories </p>

#### 1.2. Implemented Web Resources

This sections identifys the web resources that were implemented in the prototype.

#### Module M01: Authentication

| Web Resource Reference | URL                            |
| ---------------------- | ------------------------------ |
| R101: Login Form | GET [/login](http://lbaw23145.lbaw.fe.up.pt/login) |
| R102: Login Action | POST /login |
| R103: Logout Action | GET [/logout](http://lbaw23145.lbaw.fe.up.pt/logout) |
| R104: Register Form | GET [/register](http://lbaw23145.lbaw.fe.up.pt/register) |
| R105: Register Action | POST /register |

...

#### Module M02: User

| Web Resource Reference | URL                            |
| ---------------------- | ------------------------------ |
| R201: View User Home Page | GET [/home](http://lbaw23145.lbaw.fe.up.pt/home) |
| R202: View User Profile   | GET [/user/{id}](http://lbaw23145.lbaw.fe.up.pt/user/{id}) |
| R203: Edit User Profile Form | GET [/editprofile](http://lbaw23145.lbaw.fe.up.pt/) |
| R204: Edit User Profile Action | POST /editprofile |

...

#### Module M03: Project

| Web Resource Reference | URL                            |
| ---------------------- | ------------------------------ |
| R301: Create Project Form | GET [/createproject](http://lbaw23145.lbaw.fe.up.pt/createproject) |
| R302: Create Project Action | POST /createproject |
| R303: View Project Details | GET [/project/{id}](http://lbaw23145.lbaw.fe.up.pt/project/{id}) |
| R304: Promote Member Action | POST /project/{idproject}/members/{iduser}/promote |
| R305: Demote Member Action | POST /project/{idproject}/members/{iduser}/demote |
| R306: Remove Member Action | POST /project/{idproject}/members/{iduser}/remove |
| R307: Add Member Action | POST /project/{idproject}/members/{iduser}/add |




...

#### Module M04: Task

| Web Resource Reference | URL                            |
| ---------------------- | ------------------------------ |
| R401: View All Project Tasks | GET [/project/{id}/tasks](http://lbaw23145.lbaw.fe.up.pt/project/{id}/tasks) |
| R402: View Task Details | GET [/project/{idproject}/task/{idtask}](http://lbaw23145.lbaw.fe.up.pt/project/{id}/task/{idtask}) |
| R403: Create Task Form | GET [/project/{id}/createtask](http://lbaw23145.lbaw.fe.up.pt/project/{id}/createtask) |
| R404: Create Task Action | POST /project/{id}/createtask |
| R405: Edit Task Form | GET [/project/{idproject}/task/{idtask}/edit](http://lbaw23145.lbaw.fe.up.pt/project/{idproject}/task/{idtask}/edit) |
| R406: Edit Task Action | POST /project/{idproject}/task/{idtask}/edit |
| R407: Assign Task Action | POST /project/{idproject}/task/{idtask}/assign |
| R408: Unassign Task Action | POST /project/{idproject}/task/{idtask}/assign |

...

#### Module M05: Comment

| Web Resource Reference | URL                            |
| ---------------------- | ------------------------------ |
| R501: Comment On Task Action | POST /project/{idproject}/task/{idtask}/comment |

...

#### Module M07: Search

| Web Resource Reference | URL                            |
| ---------------------- | ------------------------------ |
| R701: Search Users | GET [/searchUser](http://lbaw23145.lbaw.fe.up.pt/searchUser) |
| R702: Search Projects | GET [/searchProject](http://lbaw23145.lbaw.fe.up.pt/searchProject) |
| R703: Search Task | GET [/searchtask/{idproject}](http://lbaw23145.lbaw.fe.up.pt/searchtask/{idproject}) |

...
#### Module M08: Administration

| Web Resource Reference | URL                            |
| ---------------------- | ------------------------------ |
| R801: View admin page | GET [/home](http://lbaw23145.lbaw.fe.up.pt/home)  |
| R802: Block User Action | POST /user/{id}/block |
| R803: Unblock User Action | POST /user/{id}/unblock  |

...

### 2. Prototype

For this prototype we focused on developing the feautures with higher priority and some with medium and lower priority. We also made sure that the visual aspect of the prototype was easy to understand and navigate through.

The prototype is available at: http://lbaw23145.lbaw.fe.up.pt

Credentials for testing:
* Admin: user1@example.com / password: 1234
* User: user2@example.com / password: 1234

The source code is available at: https://git.fe.up.pt/lbaw/lbaw2324/lbaw23145

---


## Revision history


GROUP23145, 23/11/2023
***
* Bruno Pinto da Silva Drumond - up201202666@up.pt
* Gonçalo Pedro Nadais de Pinho - up202108672@up.pt
* João Pacheco Veiga Dias da Silva - up202108713@up.pt
* Maria Sofia Vasconcelos e Sousa Minnemann - up202007342@up.pt (Editor)