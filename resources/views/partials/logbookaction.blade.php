<div style="margin-right: auto"class="container d-flex">
    <div class="col">
        <div class="row">
            {{$action->getAuthor()->getName()}} 
        </div>
        <div class="row">
            {{$action->getAction()}}
        </div>
    </div>
    <div class="col">
        {{$action->getDate()}}
    </div>
</div>