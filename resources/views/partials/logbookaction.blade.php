<div style="margin-right: auto"class="container d-flex border border-2 border-tertiary m-3 mx-auto">
    <div class="col">
        <p class="row mt-2 mb-1">
            {{$action->getAction()}}
</p>
     <p class="row mt-0">
            {{$action->getDescription()}}
</p>
    </div>
    <div class="d-flex flex-row justify-content-end ms-auto">
        {{$action->getDate()}}
    </div>
</div>