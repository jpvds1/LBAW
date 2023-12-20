<div class="container">
    <div class="row">
        <div class="col-md-6 border-end border-2 border-tertiary">
            @if($report->target == "project")
            <h3 class="title"><a href="/project/{{ $report->idproject }}">
                    {{ $report->getProject()->name }}
                </a></h3>
            <p class="text-dark">{{ $report->reason }}</p>
            @else
            <h3 class="title"><a href="/user/{{ $report->iduser }}">
                    {{ $report->getUser()->username }}
                </a></h3>
            <p class="text-dark">{{ $report->reason }}</p>
            @endif
        </div>
        <div class="col-md-6">
            <h4 class="reporter">Reported by:<a href="/user/{{ $report->idreporter }}">
                    {{ $report->getReporter()->username }}
                </a></h4>
            <form method="POST" action="{{route('deletereport', ['id' => $report->idreport])}}">
                @method('POST')
                {{ csrf_field() }}
                <button type="submit" class="btn btn-danger">Delete Report</button>
            </form>
        </div>
    </div>
</div>