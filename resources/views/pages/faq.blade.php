@extends('layouts.app')

@section('content')

    <div class="container shadow">
        <h1 class="text-center mb-4">FAQ</h1>
        <div class="accordion accordion-flush" id="accordionFlushExample">
        <div class="accordion-item">
            <h2 class="accordion-header" id="flush-headingOne">
            <button class="button_letter accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseOne" aria-expanded="false" aria-controls="flush-collapseOne">
                What is TeamUP?
            </button>
            </h2>
            <div id="flush-collapseOne" class="accordion-collapse collapse" aria-labelledby="flush-headingOne" data-bs-parent="#accordionFlushExample">
            <div class="accordion-body">
                TeamUP is a web-based project management tool designed to simplify collaboration, streamline project processes, and facilitate successful project completion. It offers an intuitive interface for effective team management, task tracking, and communication.            </div>
            </div>
        </div>
        <div class="accordion-item">
            <h2 class="accordion-header" id="flush-headingTwo">
            <button class="button_letter accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseTwo" aria-expanded="false" aria-controls="flush-collapseTwo">
                How can I get started with TeamUP?
            </button>
            </h2>
            <div id="flush-collapseTwo" class="accordion-collapse collapse" aria-labelledby="flush-headingTwo" data-bs-parent="#accordionFlushExample">
            <div class="accordion-body">
                To get started with TeamUP, simply sign up for an account on our website by either using your email. you Google account or your Github. Once registered, you can create projects, invite team members, and start managing tasks seamlessly.
            </div>
            </div>
        </div>
        <div class="accordion-item">
            <h2 class="accordion-header" id="flush-headingThree">
            <button class="button_letter accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseThree" aria-expanded="false" aria-controls="flush-collapseThree">
                What types of roles are there in TeamUP?
            </button>
            </h2>
            <div id="flush-collapseThree" class="accordion-collapse collapse" aria-labelledby="flush-headingThree" data-bs-parent="#accordionFlushExample">
            <div class="accordion-body">
                In the context of a project, there are two main roles: the project coordinator and project member. Coordinators can oversee project management, having access to a logbook. They can also invite members, promote members to coordinators, demote coordinators to member and remove members.
            </div>
            </div>
        </div>
        <div class="accordion-item">
            <h2 class="accordion-header" id="flush-headingFour">
            <button class="button_letter accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseFour" aria-expanded="false" aria-controls="flush-collapseFour">
                How do I contact support for technical assistance?
            </button>
            </h2>
            <div id="flush-collapseFour" class="accordion-collapse collapse" aria-labelledby="flush-headingFour" data-bs-parent="#accordionFlushExample">
            <div class="accordion-body">
                If you need technical support, please reach out to our dedicated team of administrators. You can find their contact information on the "Contact Us" page.
            </div>
            </div>
        </div>
        <div class="accordion-item">
            <h2 class="accordion-header" id="flush-headingFive">
            <button class="button_letter accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseFive" aria-expanded="false" aria-controls="flush-collapseFive">
                How do I create a project?
            </button>
            </h2>
            <div id="flush-collapseFive" class="accordion-collapse collapse" aria-labelledby="flush-headingFive" data-bs-parent="#accordionFlushExample">
            <div class="accordion-body">
                To create a project, simply click on the "Create Project" button on the top right corner of your home page. You will be prompted to fill the project information.
            </div>
            </div>
        </div>
        <div class="accordion-item">
            <h2 class="accordion-header" id="flush-headingSix">
            <button class="button_letter accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseSix" aria-expanded="false" aria-controls="flush-collapseSix">
                How do I add members to my project?
            </button>
            </h2>
            <div id="flush-collapseSix" class="accordion-collapse collapse" aria-labelledby="flush-headingSix" data-bs-parent="#accordionFlushExample">
            <div class="accordion-body">
                To add members to your project you must be a project coordinator. Then, go to the Team page on a Project and there you can add a new member.
            </div>
            </div>
        </div>
        <div class="accordion-item">
            <h2 class="accordion-header" id="flush-headingSeven">
            <button class="button_letter accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseSeven" aria-expanded="false" aria-controls="flush-collapseSeven">
                How do I create a task?
            </button>
            </h2>
            <div id="flush-collapseSeven" class="accordion-collapse collapse" aria-labelledby="flush-headingSeven" data-bs-parent="#accordionFlushExample">
            <div class="accordion-body">
                To create a task, go to the Tasks page on a Project and click on the "Create Task" button. You will be prompted to fill the task information.
            </div>
            </div>
        </div>
        <div class="accordion-item">
            <h2 class="accordion-header" id="flush-headingEight">
            <button class="button_letter accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseEight" aria-expanded="false" aria-controls="flush-collapseEight">
                How do I assign a task to a member?
            </button>
            </h2>
            <div id="flush-collapseEight" class="accordion-collapse collapse" aria-labelledby="flush-headingEight" data-bs-parent="#accordionFlushExample">
            <div class="accordion-body">
                To assign a task to a member, go to the Tasks page on a Project and open the page of the task you want to assign the member to. there, you can manage the task members and information.
            </div>
            </div>
        </div>
        <div class="accordion-item">
            <h2 class="accordion-header" id="flush-headingNine">
            <button class="button_letter accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseNine" aria-expanded="false" aria-controls="flush-collapseNine">
                How do i see the logbook
            </button>
            </h2>
            <div id="flush-collapseNine" class="accordion-collapse collapse" aria-labelledby="flush-headingNine" data-bs-parent="#accordionFlushExample">
            <div class="accordion-body">
                To see the Logbook you must be a project coordinator. Then, go to the Logbook page on a Project and there you can see the logbook of the project.
            </div>
            </div>
        </div>
        <div class="accordion-item">
            <h2 class="accordion-header" id="flush-headingTen">
            <button class="button_letter accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseTen" aria-expanded="false" aria-controls="flush-collapseTen">
                How do I see the forum?
            </button>
            </h2>
            <div id="flush-collapseTen" class="accordion-collapse collapse" aria-labelledby="flush-headingTen" data-bs-parent="#accordionFlushExample">
            <div class="accordion-body">
                To see the forum you must be a project member. Then, go to the Forum page on a Project and there you can see the forum of the project.
            </div>
            </div>
        </div>
        <div class="accordion-item">
            <h2 class="accordion-header" id="flush-headingEleven">
            <button class="button_letter accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseEleven" aria-expanded="false" aria-controls="flush-collapseEleven">
                How do I see the checklist?
            </button>
            </h2>
            <div id="flush-collapseEleven" class="accordion-collapse collapse" aria-labelledby="flush-headingEleven" data-bs-parent="#accordionFlushExample">
            <div class="accordion-body">
                To see the checklist you must be a project member. Then, go to the Checklist page on a Project and there you can see the checklist of the project.
            </div>
            </div>
        </div>
        <div class="accordion-item">
            <h2 class="accordion-header" id="flush-headingTwelve">
            <button class="button_letter accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseTwelve" aria-expanded="false" aria-controls="flush-collapseTwelve">
                How do I see the team?
            </button>
            </h2>
            <div id="flush-collapseTwelve" class="accordion-collapse collapse" aria-labelledby="flush-headingTwelve" data-bs-parent="#accordionFlushExample">
            <div class="accordion-body">
                To see the team you must be a project member. Then, go to the Team page on a Project and there you can see the team of the project.
            </div>
            </div>
        </div>
        <div class="accordion-item">
            <h2 class="accordion-header" id="flush-headingThirteen">
            <button class="button_letter accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseThirteen" aria-expanded="false" aria-controls="flush-collapseThirteen">
                How do I follow a user?
            </button>
            </h2>
            <div id="flush-collapseThirteen" class="accordion-collapse collapse" aria-labelledby="flush-headingThirteen" data-bs-parent="#accordionFlushExample">
            <div class="accordion-body">
                To follow a user you must go to their profile and click on the "Follow" button. You can also unfollow a user by clicking on the "Unfollow" button.
            </div>
            </div>
        </div>
        <div class="accordion-item">
            <h2 class="accordion-header" id="flush-headingFourteen">
            <button class="button_letter accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseFourteen" aria-expanded="false" aria-controls="flush-collapseFourteen">
                How do I see my messages?
            </button>
            </h2>
            <div id="flush-collapseFourteen" class="accordion-collapse collapse" aria-labelledby="flush-headingFourteen" data-bs-parent="#accordionFlushExample">
            <div class="accordion-body">
                To see your messages you must go to the Messages page by clicking on the "Messsages" button on the header. There you can see all your messages.
            </div>
            </div>
        </div>
        <div class="accordion-item">
            <h2 class="accordion-header" id="flush-headingFifteen">
            <button class="button_letter accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseFifteen" aria-expanded="false" aria-controls="flush-collapseFifteen">
                How do I see my notifications?
            </button>
            </h2>
            <div id="flush-collapseFifteen" class="accordion-collapse collapse" aria-labelledby="flush-headingFifteen" data-bs-parent="#accordionFlushExample">
            <div class="accordion-body">
                To see your notifications you must go to the Notifications page by clicking on the "Notifications" button on the header. There you can see all your notifications.
            </div>
            </div>
        </div>
        <div class="accordion-item">
            <h2 class="accordion-header" id="flush-headingsixteen">
            <button class="button_letter accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapsesixteen" aria-expanded="false" aria-controls="flush-collapsesixteen">
                How do I see my profile?
            </button>
            </h2>
            <div id="flush-collapsesixteen" class="accordion-collapse collapse" aria-labelledby="flush-headingsixteen" data-bs-parent="#accordionFlushExample">
            <div class="accordion-body">
                To see your profile you must go to the Profile page by clicking on your name in the header. There you can see your profile information and edit it.
            </div>
            </div>
        </div>
        <div class="accordion-item">
            <h2 class="accordion-header" id="flush-headingseventeen">
            <button class="button_letter accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseseventeen" aria-expanded="false" aria-controls="flush-collapseseventeen">
                How do I edit my profile?
            </button>
            </h2>
            <div id="flush-collapseseventeen" class="accordion-collapse collapse" aria-labelledby="flush-headingseventeen" data-bs-parent="#accordionFlushExample">
            <div class="accordion-body">
                To edit your profile you must go to the Profile page by clicking on your name in the header. There you can edit your profile information by clicking on the edit profile button and save it.
            </div>
            </div>
        </div>
        <div class= "accordion-item">
            <h2 class="accordion-header" id="flush-headingeighteen">
            <button class="button_letter accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseeighteen" aria-expanded="false" aria-controls="flush-collapseeighteen">
                How do I delete my profile?
            </button>
            </h2>
            <div id="flush-collapseeighteen" class="accordion-collapse collapse" aria-labelledby="flush-headingeighteen" data-bs-parent="#accordionFlushExample">
            <div class="accordion-body">
                To delete your profile you must go to the Profile page by clicking on your name in the header. There you can delete your profile by clicking on the delete profile button and confirming it.
            </div>
            </div>
        </div>
    </div>
@endsection