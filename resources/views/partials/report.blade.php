<div class="report_info">
    <article class="top_rep">
        @if($report->target == "project")
        <h3 class="title"><a href="/project/{{ $report->idproject }}">
                <p class="text-dark">{{ $report->getProject()->name }}</p>
            </a></h3>
        <p class="text-dark">{{ $report->reason }}</p>
        @else
        <h3 class="title"><a href="/user/{{ $report->iduser }}">
                <p class="text-dark">{{ $report->getUser()->username }}</p>
            </a></h3>
        <p class="text-dark">{{ $report->reason }}</p>
        @endif
        <h4 class="reporter">Reported by:<a href="/user/{{ $report->idreporter }}">
                <p class="text-dark">{{ $report->getReporter()->username }}</p>
            </a></h3>
            <form method="POST" action="{{route('deletereport', ['id' => $report->idreport])}}">
                @method('POST')
                {{ csrf_field() }}
                <button type="submit">Delete Report</button>
            </form>
    </article>
</div>